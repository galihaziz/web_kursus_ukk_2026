<?php

namespace Tests\Feature;

use App\Models\JadwalKursus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserCrudTest extends TestCase
{
    use RefreshDatabase;

    // Uji pembatasan akses
    public function test_only_admin_roles_can_open_user_management(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $participant = User::factory()->create(['role' => 'user']);
        $this->actingAs($participant)->get(route('admin.users.index'))->assertForbidden();
    }

    // Uji kelola pengguna
    public function test_admin_can_create_update_search_and_delete_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'nama' => 'Siti Aminah',
                'username' => 'siti_aminah',
                'gmail' => 'siti@kursus.test',
                'no_wa' => '081234567899',
                'role' => 'peserta',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('username', 'siti_aminah')->firstOrFail();
        $this->assertSame('peserta', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'siti', 'role' => 'peserta']))
            ->assertOk()
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'nama' => 'Siti Aminah Revisi',
                'username' => 'siti_aminah',
                'gmail' => 'siti@kursus.test',
                'no_wa' => '081234567800',
                'role' => 'user',
                'password' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Siti Aminah Revisi', $user->nama);
        $this->assertSame('081234567800', $user->no_wa);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->getKey()]);
    }

    // Uji perlindungan akun
    public function test_admin_cannot_delete_self_or_change_own_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'nama' => $admin->nama,
                'username' => $admin->username,
                'gmail' => $admin->gmail,
                'no_wa' => $admin->no_wa,
                'role' => 'user',
                'password' => '',
            ])
            ->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $admin->getKey(), 'role' => 'admin']);
    }

    // Uji perlindungan transaksi
    public function test_user_with_transaction_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $product = Product::create([
            'id_user' => $admin->getKey(),
            'nama' => 'Kursus Dibeli',
            'kategori' => 'Programming',
            'harga' => 500000,
            'durasi' => '8 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);
        $batch = JadwalKursus::create([
            'id_produk' => $product->getKey(),
            'nama_batch' => 'Batch Pembeli',
            'tanggal_mulai' => '2027-01-10',
            'tanggal_selesai' => '2027-02-10',
            'hari_kursus' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'lokasi_kelas' => 'Online',
            'kuota_maksimal' => 10,
            'kuota_terisi' => 1,
            'status_jadwal' => 'BUKA',
        ]);
        DB::table('transaksi')->insert([
            'id_user' => $user->getKey(),
            'id_produk' => $product->getKey(),
            'id_jadwal' => $batch->getKey(),
            'no_wa' => $user->no_wa,
            'no_unik' => 'ORDER-KEEP-USER',
            'harga_saat_transaksi' => 500000,
            'metode_bayar' => 'midtrans',
            'status' => 'Lunas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $user->getKey()]);
    }
}
