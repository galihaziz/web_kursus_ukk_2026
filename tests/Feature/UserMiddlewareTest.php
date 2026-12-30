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

    // Uji katalog publik
    public function test_tamu_bisa_mengakses_katalog_publik(): void
    {
        $this->get(route('catalog'))->assertOk();
    }

    // Uji redirect tamu
    public function test_tamu_diarahkan_ke_login_saat_buka_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    // Uji akses peserta
    public function test_role_user_dan_peserta_bisa_mengakses_dashboard(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($peserta)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    // Uji tolak non-peserta
    public function test_role_non_peserta_ditolak_mengakses_dashboard_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard'))->assertForbidden();
    }

    // Uji redirect login
    public function test_user_login_diarahkan_ke_dashboard_dari_halaman_guest(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)->get(route('login'))->assertRedirect(route('dashboard'));
    }

    // Uji akses owner
    public function test_owner_can_access_admin_panel_and_kasir_cannot(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($owner)->get(route('login'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($owner)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('admin.courses.index'))->assertOk();
        $this->actingAs($owner)->get(route('admin.batches.index'))->assertOk();
        $this->actingAs($owner)->get(route('admin.audit-logs.index'))->assertOk();
        $this->actingAs($owner)->get(route('dashboard'))->assertForbidden();

        $this->actingAs($kasir)->get(route('login'))->assertRedirect(route('catalog'));
        $this->actingAs($kasir)->get(route('admin.courses.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('dashboard'))->assertForbidden();
    }
}
