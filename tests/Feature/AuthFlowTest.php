<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    // Uji login peserta
    public function test_participant_can_login_and_logout(): void
    {
        $peserta = User::factory()->create([
            'gmail' => 'budi@kursus.test',
            'password' => 'password123',
            'role' => 'peserta',
        ]);

        $this->post(route('login.attempt'), [
            'gmail' => 'budi@kursus.test',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($peserta);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // Uji login admin
    public function test_admin_login_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'gmail' => 'admin@kursus.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post(route('login.attempt'), [
            'gmail' => 'admin@kursus.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    // Uji gagal login
    public function test_invalid_credentials_return_error(): void
    {
        User::factory()->create([
            'gmail' => 'budi@kursus.test',
            'password' => 'password123',
            'role' => 'peserta',
        ]);

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'gmail' => 'budi@kursus.test',
                'password' => 'salah123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('gmail');

        $this->assertGuest();
    }

    // Uji daftar akun
    public function test_user_can_register_new_account(): void
    {
        $this->post(route('register.store'), [
            'nama' => 'Siti Aminah',
            'username' => 'siti_aminah',
            'no_wa' => '081234567899',
            'gmail' => 'siti@kursus.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'username' => 'siti_aminah',
            'gmail' => 'siti@kursus.test',
            'nama' => 'Siti Aminah',
            'no_wa' => '081234567899',
            'role' => 'user',
        ]);

        $this->assertAuthenticated();
    }

    // Uji duplikat username
    public function test_register_rejects_duplicate_username(): void
    {
        User::factory()->create(['username' => 'siti_aminah']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'nama' => 'Siti Lain',
                'username' => 'siti_aminah',
                'no_wa' => '081234567800',
                'gmail' => 'siti2@kursus.test',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('username');
    }

    // Uji redirect login
    public function test_guest_clicking_checkout_then_login_returns_to_checkout(): void
    {
        $user = User::factory()->create([
            'gmail' => 'pembeli@kursus.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $this->get(route('checkout', 101))
            ->assertRedirect(route('login'));

        $this->post(route('login.attempt'), [
            'gmail' => 'pembeli@kursus.test',
            'password' => 'password123',
        ])->assertRedirect(route('checkout', 101));

        $this->assertAuthenticatedAs($user);

        $this->get(route('checkout', 101))
            ->assertOk()
            ->assertSee($user->username)
            ->assertSee($user->gmail);
    }

    // Uji redirect daftar
    public function test_guest_clicking_checkout_then_register_returns_to_checkout(): void
    {
        $this->get(route('checkout', 101))
            ->assertRedirect(route('login'));

        $this->get(route('register'))->assertOk();

        $this->post(route('register.store'), [
            'nama' => 'Andi Pratama',
            'username' => 'andi_pratama',
            'no_wa' => '081299998888',
            'gmail' => 'andi@kursus.test',
            'password' => 'password123',
        ])->assertRedirect(route('checkout', 101));

        $this->assertDatabaseHas('users', [
            'username' => 'andi_pratama',
            'gmail' => 'andi@kursus.test',
            'no_wa' => '081299998888',
            'nama' => 'Andi Pratama',
            'role' => 'user',
        ]);

        $this->get(route('checkout', 101))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertSee('andi_pratama');
    }
}
