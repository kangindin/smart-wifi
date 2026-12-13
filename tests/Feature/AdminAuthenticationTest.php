<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_available_without_public_registration(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Masuk ke Admin')
            ->assertSeeText('KANG IDIN')
            ->assertDontSee('WESTERINDO', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('id="loginModal"', false);

        $this->get('/register')->assertNotFound();
    }

    public function test_login_form_displays_errors_after_invalid_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@example.com',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Email atau kata sandi tidak sesuai.')
            ->assertSee('name="email"', false);
    }

    public function test_admin_dashboard_requires_an_admin_session(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_log_in_view_dashboard_and_log_out(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Smart WiFi')
            ->assertSeeText($admin->name)
            ->assertSeeText('Belum dikonfigurasi');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_non_admin_users_cannot_log_in_to_the_admin_area(): void
    {
        $user = User::factory()->create();

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
