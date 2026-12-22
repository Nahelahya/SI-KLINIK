<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/master/obat')->assertRedirect(route('login'));
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('SI KLINIK')
            ->assertSee('Silakan Masuk');
    }

    public function test_user_can_login_and_logout(): void
    {
        $this->userWithRole('Admin', 'admin_test');

        $this->post(route('login'), ['username' => 'admin_test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertOk()->assertSee('Halo,');
        $this->assertDatabaseHas('users', ['username' => 'admin_test']);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->userWithRole('Admin', 'admin_test');

        $this->from(route('login'))
            ->post(route('login'), ['username' => 'admin_test', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->userWithRole('Admin', 'nonaktif_user', User::STATUS_NONAKTIF);

        $this->from(route('login'))
            ->post(route('login'), ['username' => 'nonaktif_user', 'password' => 'password'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_requires_username_and_password(): void
    {
        $this->post(route('login'), [])
            ->assertSessionHasErrors(['username', 'password']);
    }
}
