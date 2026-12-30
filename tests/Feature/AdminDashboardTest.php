<?php

namespace Tests\Feature;

use App\Models\Log;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    // Uji pembatasan akses
    public function test_dashboard_requires_admin_role(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $participant = User::factory()->create(['role' => 'user']);
        $this->actingAs($participant)->get(route('admin.dashboard'))->assertForbidden();
    }

    // Uji ringkasan dashboard
    public function test_admin_dashboard_shows_database_metrics_and_recent_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'peserta']);
        Product::create([
            'id_user' => $admin->getKey(),
            'nama' => 'Kursus Dashboard',
            'kategori' => 'Programming',
            'harga' => 500000,
            'durasi' => '8 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);
        Log::record($admin->getKey(), 'Aktivitas dashboard uji');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Total Pengguna')
            ->assertSee('2')
            ->assertSee('1')
            ->assertSee('Aktivitas dashboard uji');
    }
}
