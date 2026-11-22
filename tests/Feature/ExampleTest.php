<?php

namespace Tests\Feature;

use App\Mail\NewContactInquiry;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Projects');
        $response->assertSee('Experience');
    }

    public function test_the_project_case_study_page_returns_successful_response(): void
    {
        $category = Category::create([
            'name' => 'Web App',
            'slug' => 'web-app',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Sample Test Project',
            'slug' => 'sample-test-project',
            'summary' => 'This is a sample test project summary.',
            'case_study' => '### Case Study Content',
            'is_published' => true,
        ]);

        $response = $this->get('/projects/' . $project->slug);
        $response->assertStatus(200);
        $response->assertSee('Sample Test Project');
        $response->assertSee('Case Study Content');
    }

    public function test_contact_form_submission_creates_inquiry(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Hiring Inquiry',
            'message' => 'Hello, I would like to discuss a software project with you.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('inquiries', [
            'email' => 'john@example.com',
            'subject' => 'Hiring Inquiry',
        ]);

        Mail::assertSent(NewContactInquiry::class, function ($mail) {
            return $mail->inquiry->email === 'john@example.com';
        });
    }

    public function test_footer_bio_renders_dynamically_from_settings(): void
    {
        \App\Models\Setting::set('site_footer_bio', 'Custom dynamic footer philosophy text.');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Custom dynamic footer philosophy text.');
    }
}
