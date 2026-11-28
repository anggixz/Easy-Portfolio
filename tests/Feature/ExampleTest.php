<?php

namespace Tests\Feature;

use App\Mail\NewContactInquiry;
use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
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

    public function test_skills_render_configured_lucide_icons_with_fallback(): void
    {
        $skillCategory = SkillCategory::create([
            'name' => 'Backend',
            'slug' => 'backend',
            'sort_order' => 1,
        ]);

        $databaseSkill = Skill::create([
            'skill_category_id' => $skillCategory->id,
            'name' => 'PostgreSQL',
            'icon_name' => 'database',
            'sort_order' => 1,
        ]);

        $invalidIconSkill = Skill::create([
            'skill_category_id' => $skillCategory->id,
            'name' => 'Custom Tool',
            'icon_name' => 'non-existent-icon-xyz',
            'sort_order' => 2,
        ]);

        $expectedDatabaseSvg = svg('lucide-database', ['class' => 'w-3.5 h-3.5 text-emerald-400'])->toHtml();
        $expectedFallbackSvg = svg('lucide-check', ['class' => 'w-3.5 h-3.5 text-emerald-400'])->toHtml();

        $this->assertSame($expectedDatabaseSvg, $databaseSkill->getIconHtml('w-3.5 h-3.5 text-emerald-400'));
        $this->assertSame($expectedFallbackSvg, $invalidIconSkill->getIconHtml('w-3.5 h-3.5 text-emerald-400'));

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('PostgreSQL');
        $response->assertSee($expectedDatabaseSvg, false);
        $response->assertSee('Custom Tool');
        $response->assertSee($expectedFallbackSvg, false);
    }

    public function test_site_name_renders_purely_without_extra_suffix_or_truncation(): void
    {
        \App\Models\Setting::set('site_name', 'My Custom Brand | Studio');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>My Custom Brand | Studio</title>', false);
        $response->assertSee('My Custom Brand | Studio');
        $response->assertDontSee('My Custom Brand | Studio - Full Stack Engineer');
    }

    public function test_accent_color_setting_applies_custom_css_variables(): void
    {
        \App\Models\Setting::set('accent_color', '#3b82f6', 'general', 'color');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('--accent-color: #3b82f6;', false);
        $response->assertSee('--accent-rgb: 59, 130, 246;', false);
        $response->assertSee('--color-emerald-500: #3b82f6;', false);
    }

    public function test_navbar_title_renders_independently_from_site_name(): void
    {
        \App\Models\Setting::set('site_name', 'Full Page Title | Studio');
        \App\Models\Setting::set('navbar_title', 'ShortNav');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>Full Page Title | Studio</title>', false);
        $response->assertSee('ShortNav');
    }

    public function test_navbar_icon_renders_from_settings(): void
    {
        \App\Models\Setting::set('navbar_icon', 'rocket', 'general', 'icon');
        $expectedSvg = \App\Support\LucideIconHelper::renderSvg('rocket', 'w-4 h-4 text-emerald-400 group-hover:scale-110 transition-transform duration-300');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee($expectedSvg, false);
    }

    public function test_theme_toggle_and_icons_render_on_public_pages(): void
    {
        $sunSvg = svg('lucide-sun', ['class' => 'w-4 h-4 text-amber-400 hidden dark:block'])->toHtml();
        $moonSvg = svg('lucide-moon', ['class' => 'w-4 h-4 text-zinc-700 block dark:hidden'])->toHtml();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('id="theme-toggle"', false);
        $response->assertSee($sunSvg, false);
        $response->assertSee($moonSvg, false);
        $response->assertSee("localStorage.getItem('theme')", false);
    }
}
