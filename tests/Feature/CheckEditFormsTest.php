<?php

namespace Tests\Feature;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Experiences\Pages\EditExperience;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Filament\Resources\Skills\Pages\ManageSkills;
use App\Filament\Resources\SocialLinks\Pages\ManageSocialLinks;
use App\Models\Category;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CheckEditFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_settings_edit_form(): void
    {
        $admin = User::factory()->create();
        $setting = Setting::create([
            'key' => 'site_tagline',
            'value' => 'Software Engineer in Bandung',
            'type' => 'text',
            'group' => 'general',
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->mountTableAction('edit', $setting)
            ->assertTableActionDataSet([
                'key' => 'site_tagline',
                'value' => 'Software Engineer in Bandung',
                'type' => 'text',
                'group' => 'general',
            ]);

        $mailHost = Setting::create([
            'key' => 'mail_host',
            'value' => 'smtp.gmail.com',
            'type' => 'text',
            'group' => 'mail',
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->mountTableAction('edit', $mailHost)
            ->assertTableActionDataSet([
                'key' => 'mail_host',
                'value' => 'smtp.gmail.com',
            ]);

        \Illuminate\Support\Facades\Storage::disk('public')->put('settings/avatar.png', 'content');

        $profilePhoto = Setting::create([
            'key' => 'profile_photo',
            'value' => 'settings/avatar.png',
            'type' => 'image',
            'group' => 'general',
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->mountTableAction('edit', $profilePhoto)
            ->assertTableActionDataSet([
                'key' => 'profile_photo',
                'value' => 'settings/avatar.png',
            ]);

        $accentColor = Setting::create([
            'key' => 'accent_color',
            'value' => '#3b82f6',
            'type' => 'color',
            'group' => 'general',
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->mountTableAction('edit', $accentColor)
            ->assertTableActionDataSet([
                'key' => 'accent_color',
                'value' => '#3b82f6',
                'type' => 'color',
                'group' => 'general',
            ]);

        $navbarIcon = Setting::create([
            'key' => 'navbar_icon',
            'value' => 'rocket',
            'type' => 'icon',
            'group' => 'general',
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSettings::class)
            ->mountTableAction('edit', $navbarIcon)
            ->assertTableActionDataSet([
                'key' => 'navbar_icon',
                'value' => 'rocket',
                'type' => 'icon',
                'group' => 'general',
            ]);
    }

    public function test_check_skills_and_categories_edit_form(): void
    {
        $admin = User::factory()->create();
        $skillCat = SkillCategory::create([
            'name' => 'Core Languages',
            'slug' => 'core-languages',
            'sort_order' => 1,
        ]);

        Livewire::actingAs($admin)
            ->test(\App\Filament\Resources\SkillCategories\Pages\ManageSkillCategories::class)
            ->mountTableAction('edit', $skillCat)
            ->assertTableActionDataSet([
                'name' => 'Core Languages',
                'slug' => 'core-languages',
                'sort_order' => 1,
            ]);

        $skill = Skill::create([
            'skill_category_id' => $skillCat->id,
            'name' => 'PHP',
            'icon_name' => 'code',
            'sort_order' => 1,
        ]);

        Livewire::actingAs($admin)
            ->test(\App\Filament\Resources\Skills\Pages\ManageSkills::class)
            ->mountTableAction('edit', $skill)
            ->assertTableActionDataSet([
                'skill_category_id' => $skillCat->id,
                'name' => 'PHP',
                'icon_name' => 'code',
                'sort_order' => 1,
            ]);
    }

    public function test_check_categories_edit_form(): void
    {
        $admin = User::factory()->create();
        $category = Category::create([
            'name' => 'Backend Development',
            'slug' => 'backend-development',
            'description' => 'Server-side engineering',
            'sort_order' => 1,
        ]);

        Livewire::actingAs($admin)
            ->test(ManageCategories::class)
            ->mountTableAction('edit', $category)
            ->assertTableActionDataSet([
                'name' => 'Backend Development',
                'slug' => 'backend-development',
                'description' => 'Server-side engineering',
                'sort_order' => 1,
            ]);
    }

    public function test_check_social_links_edit_form(): void
    {
        $admin = User::factory()->create();
        $social = SocialLink::create([
            'platform' => 'GitHub',
            'url' => 'https://github.com/myname',
            'icon' => 'github',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($admin)
            ->test(ManageSocialLinks::class)
            ->mountTableAction('edit', $social)
            ->assertTableActionDataSet([
                'platform' => 'GitHub',
                'url' => 'https://github.com/myname',
                'icon' => 'github',
                'is_active' => true,
            ]);
    }

    public function test_check_project_edit_form(): void
    {
        $admin = User::factory()->create();
        $category = Category::create([
            'name' => 'Web App',
            'slug' => 'web-app',
        ]);
        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Sample Project',
            'slug' => 'sample-project',
            'summary' => 'Quick summary of the project',
            'case_study' => '# Deep Dive',
            'live_url' => 'https://live.example.com',
            'repository_url' => 'https://github.com/repo',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 2,
        ]);

        Livewire::actingAs($admin)
            ->test(EditProject::class, ['record' => $project->id])
            ->assertFormSet([
                'title' => 'Sample Project',
                'slug' => 'sample-project',
                'summary' => 'Quick summary of the project',
                'case_study' => '# Deep Dive',
                'live_url' => 'https://live.example.com',
                'repository_url' => 'https://github.com/repo',
            ]);
    }

    public function test_check_experience_edit_form(): void
    {
        $admin = User::factory()->create();
        $exp = Experience::create([
            'company' => 'Acme Corp',
            'role' => 'Tech Lead',
            'location' => 'Remote',
            'employment_type' => 'Full-time',
            'description' => 'Architecting scalable services',
            'start_date' => '2023-01-01',
            'is_current' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($admin)
            ->test(EditExperience::class, ['record' => $exp->id])
            ->assertFormSet([
                'company' => 'Acme Corp',
                'role' => 'Tech Lead',
                'location' => 'Remote',
                'employment_type' => 'Full-time',
                'description' => 'Architecting scalable services',
            ]);
    }

    public function test_check_image_fileupload_handling(): void
    {
        $admin = User::factory()->create();
        $category = Category::create([
            'name' => 'Design',
            'slug' => 'design',
        ]);

        \Illuminate\Support\Facades\Storage::disk('public')->put('projects/thumb.png', 'test image content');

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Design System Project',
            'slug' => 'design-system-project',
            'summary' => 'Design System',
            'thumbnail' => 'projects/thumb.png',
            'is_published' => true,
        ]);

        Livewire::actingAs($admin)
            ->test(EditProject::class, ['record' => $project->id])
            ->assertFormSet([
                'title' => 'Design System Project',
                'thumbnail' => 'projects/thumb.png',
            ]);
    }
}
