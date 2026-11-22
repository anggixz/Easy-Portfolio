<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_markdown_strips_unsafe_javascript_links_and_scripts(): void
    {
        $markdownInput = "Check this [malicious link](javascript:alert('XSS')) and <script>alert(1)</script>";
        $rendered = Str::markdown($markdownInput, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        $this->assertStringNotContainsString('javascript:alert', $rendered);
        $this->assertStringNotContainsString('<script>', $rendered);
    }

    public function test_contact_form_sanitizes_crlf_characters(): void
    {
        $response = $this->post('/contact', [
            'name' => "Alex Mercer\r\nBcc: evil@attacker.com",
            'email' => 'alex@example.com',
            'subject' => "Subject Line\r\nInject-Header: evil",
            'message' => 'This is a test message that exceeds 10 characters length.',
        ]);

        $response->assertSessionHas('success');

        $inquiry = Inquiry::latest()->first();
        $this->assertNotNull($inquiry);
        $this->assertStringNotContainsString("\r", $inquiry->name);
        $this->assertStringNotContainsString("\n", $inquiry->name);
        $this->assertStringNotContainsString("\r", $inquiry->subject);
        $this->assertStringNotContainsString("\n", $inquiry->subject);
    }

    public function test_contact_form_rate_limiting_enforced(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Inquiry subject',
            'message' => 'Valid message body exceeding minimum length requirement.',
        ];

        // Send 5 valid requests (allowed by throttle:5,1)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/contact', $payload);
            $response->assertSessionHas('success');
        }

        // 6th request must trigger HTTP 429 Too Many Requests
        $response = $this->post('/contact', $payload);
        $response->assertStatus(429);
    }
}
