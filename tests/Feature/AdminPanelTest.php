<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Pages\EditProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@portfolio.local',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_can_access_projects_resource(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/projects');
        $response->assertStatus(200);
    }

    public function test_admin_can_access_social_links_resource(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/social-links');
        $response->assertStatus(200);
    }

    public function test_social_links_render_on_portfolio_homepage(): void
    {
        \App\Models\SocialLink::create([
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/myhandle',
            'icon' => 'instagram',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('https://instagram.com/myhandle');
        $response->assertSee('Instagram');
    }

    public function test_admin_can_access_profile_page(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/profile');
        $response->assertStatus(200);
        $response->assertSee($admin->name);
        $response->assertSee($admin->email);
    }

    public function test_admin_can_update_name_email_and_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Initial Name',
            'email' => 'initial@portfolio.local',
            'password' => Hash::make('oldpassword123'),
        ]);

        Livewire::actingAs($admin)
            ->test(EditProfile::class)
            ->fillForm([
                'name' => 'Updated Name',
                'email' => 'updated@portfolio.local',
                'password' => 'newpassword456',
                'passwordConfirmation' => 'newpassword456',
                'currentPassword' => 'oldpassword123',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $admin->refresh();

        $this->assertEquals('Updated Name', $admin->name);
        $this->assertEquals('updated@portfolio.local', $admin->email);
        $this->assertTrue(Hash::check('newpassword456', $admin->password));
    }
}
