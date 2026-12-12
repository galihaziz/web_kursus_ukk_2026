<?php

namespace Tests\Feature;

// Import model User, trait RefreshDatabase, dan TestCase
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserMiddlewareTest extends TestCase
{
    // Reset database in-memory setiap test dijalankan
    use RefreshDatabase;

    // Pastikan katalog publik tetap bisa diakses tanpa login
    public function test_tamu_bisa_mengakses_katalog_publik(): void
    {
        $this->get(route('catalog'))->assertOk();
    }

    // Pastikan tamu yang belum login diarahkan ke halaman masuk saat buka dashboard
    public function test_tamu_diarahkan_ke_login_saat_buka_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    // Pastikan user dengan role peserta dan user bisa mengakses dashboard
    public function test_role_user_dan_peserta_bisa_mengakses_dashboard(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($peserta)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    // Pastikan role selain user/peserta ditolak dengan status 403
    public function test_role_non_peserta_ditolak_mengakses_dashboard_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard'))->assertForbidden();
    }

    // Pastikan user yang sudah login diarahkan ke dashboard jika membuka halaman masuk
    public function test_user_login_diarahkan_ke_dashboard_dari_halaman_guest(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)->get(route('login'))->assertRedirect(route('dashboard'));
    }
}
