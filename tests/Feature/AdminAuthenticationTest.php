<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSeeText('Masuk');
    }

    public function test_active_admin_can_log_in(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_admin_cannot_log_in(): void
    {
        $admin = User::factory()->inactive()->create([
            'email' => 'nonaktif@warkopkali.test',
            'password' => 'password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password',
        ]);

        foreach (range(1, 5) as $attempt) {
            $this->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', (string) session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_authenticated_admin_is_redirected_away_from_login(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_forgot_password_returns_a_generic_message_for_unknown_email(): void
    {
        Notification::fake();

        $this->from(route('admin.password.request'))
            ->post(route('admin.password.email'), ['email' => 'tidak-ada@warkopkali.test'])
            ->assertRedirect(route('admin.password.request'))
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_forgot_password_sends_a_reset_link_to_an_active_admin(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['email' => 'admin@warkopkali.test']);

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($admin, ResetPasswordNotification::class);
    }

    public function test_forgot_password_does_not_send_to_an_inactive_admin(): void
    {
        Notification::fake();

        $admin = User::factory()->inactive()->create(['email' => 'nonaktif@warkopkali.test']);

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_forgot_password_requests_are_throttled_to_one_per_minute(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['email' => 'admin@warkopkali.test']);

        $this->post(route('admin.password.email'), ['email' => $admin->email]);
        $this->post(route('admin.password.email'), ['email' => $admin->email]);

        Notification::assertSentToTimes($admin, ResetPasswordNotification::class, 1);
    }

    public function test_reset_password_page_renders_with_token(): void
    {
        $this->get(route('admin.password.reset', ['token' => 'token-contoh', 'email' => 'admin@warkopkali.test']))
            ->assertOk()
            ->assertSee('token-contoh', false)
            ->assertSeeText('Atur ulang password');
    }

    public function test_admin_can_reset_password_with_a_valid_token(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password-lama',
        ]);

        $token = Password::broker()->createToken($admin);

        $this->post(route('admin.password.store'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('password-baru', $admin->refresh()->password));
    }

    public function test_reset_token_can_only_be_used_once(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password-lama',
        ]);

        $token = Password::broker()->createToken($admin);

        $payload = [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ];

        $this->post(route('admin.password.store'), $payload)->assertRedirect(route('admin.login'));

        $this->from(route('admin.password.reset', ['token' => $token, 'email' => $admin->email]))
            ->post(route('admin.password.store'), $payload)
            ->assertSessionHasErrors('email');
    }

    public function test_reset_password_rejects_an_invalid_token(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password-lama',
        ]);

        $this->from(route('admin.password.reset', ['token' => 'token-palsu', 'email' => $admin->email]))
            ->post(route('admin.password.store'), [
                'token' => 'token-palsu',
                'email' => $admin->email,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password-lama', $admin->refresh()->password));
    }

    public function test_inactive_admin_cannot_reset_password_even_with_a_valid_token(): void
    {
        $admin = User::factory()->inactive()->create([
            'email' => 'nonaktif@warkopkali.test',
            'password' => 'password-lama',
        ]);

        $token = Password::broker()->createToken($admin);

        $this->from(route('admin.password.reset', ['token' => $token, 'email' => $admin->email]))
            ->post(route('admin.password.store'), [
                'token' => $token,
                'email' => $admin->email,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password-lama', $admin->refresh()->password));
    }

    public function test_reset_email_is_rendered_and_sent(): void
    {
        $admin = User::factory()->create(['email' => 'admin@warkopkali.test']);

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('password_reset_tokens', ['email' => $admin->email]);
    }

    public function test_reset_password_requires_a_minimum_length(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@warkopkali.test',
            'password' => 'password-lama',
        ]);

        $token = Password::broker()->createToken($admin);

        $this->post(route('admin.password.store'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }

    public function test_admin_can_open_the_dashboard(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard')
            ->assertSeeText('Status kedai')
            ->assertSeeText('Admin aktif');
    }

    public function test_non_admin_user_cannot_open_the_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_deactivated_during_a_session_is_logged_out(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);

        $admin->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
