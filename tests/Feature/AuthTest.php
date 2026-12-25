<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['/'])]
    #[TestWith(['/login'])]
    #[TestWith(['/register'])]
    #[TestWith(['/register-admin'])]
    #[TestWith(['/up'])]
    public function test_public_pages_render(string $url): void
    {
        $this->get($url)->assertOk();
    }

    #[TestWith(['/admin'])]
    #[TestWith(['/member'])]
    #[TestWith(['/profile'])]
    public function test_guests_are_sent_to_login_with_a_message(string $url): void
    {
        $this->get($url)->assertRedirect('/login')->assertSessionHas('error', __('auth.please_login'));
    }

    public function test_users_are_kept_in_their_own_area(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/member')->assertRedirect('/admin');
        $this->get('/login')->assertRedirect('/admin');

        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertRedirect('/member');
        $this->get('/login')->assertRedirect('/member');
    }

    public function test_member_can_register_log_in_and_log_out(): void
    {
        $credentials = ['email' => 'budi@example.com', 'password' => 'rahasia123'];

        $this->post('/register', [...$credentials, 'name' => 'Budi', 'password_confirmation' => 'rahasia123', 'role' => 1])
            ->assertRedirect('/login');
        $this->assertSame(Role::Member, User::sole()->role);

        $this->post('/login', [...$credentials, 'password' => 'salah'])->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();

        $this->post('/login', $credentials)->assertRedirect('/member');
        $this->assertAuthenticated();

        $this->get('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    #[TestWith([null, 'Secret123', false])]
    #[TestWith(['', 'Secret123', false])]
    #[TestWith(['kunci', 'salah', false])]
    #[TestWith(['kunci', 'kunci', true])]
    public function test_admin_registration_needs_the_configured_secret(?string $configured, string $given, bool $allowed): void
    {
        config(['auth.register_admin_secret' => $configured]);

        $this->post('/register-admin', [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'secret' => $given,
        ])->assertRedirect();

        $this->assertSame($allowed, User::where('role', Role::Admin)->exists());
    }

    public function test_locale_can_be_switched(): void
    {
        $this->get('/en')->assertRedirect();
        $this->get('/login')->assertSee('Enter your email');
        $this->get('/fr')->assertNotFound();
    }

    public function test_password_change_requires_the_current_password(): void
    {
        $user = User::factory()->create();
        $new = ['password' => 'barubaru1', 'password_confirmation' => 'barubaru1'];

        $this->actingAs($user)->patch('/profile/password', [...$new, 'current_password' => 'salah'])->assertSessionHas('error');
        // The general profile form must not be a way around that check.
        $this->patch('/profile', [...$new, 'name' => 'A', 'gender' => 'L', 'address' => 'B', 'phone_number' => '1']);
        $this->assertTrue(Hash::check('password', $user->refresh()->password));

        $this->patch('/profile/password', [...$new, 'current_password' => 'password'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('barubaru1', $user->refresh()->password));
    }
}
