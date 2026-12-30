<?php

namespace Tests\Feature;

use App\Models\JadwalKursus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortalUserDataTest extends TestCase
{
    use RefreshDatabase;

    // Uji akun baru
    public function test_new_registration_has_no_fake_courses_orders_or_notifications(): void
    {
        $this->post(route('register.store'), [
            'nama' => 'Siti Aminah',
            'username' => 'siti_baru',
            'no_wa' => '081234567899',
            'gmail' => 'siti_baru@kursus.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('0')
            ->assertSee('Kamu belum memiliki kursus yang sudah dibayar.')
            ->assertDontSee('Fullstack Laravel 12');

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Belum ada kursus yang sudah dibayar.')
            ->assertDontSee('Fullstack Laravel 12');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Belum ada pesanan untuk akun ini.')
            ->assertDontSee('CH-2026-0182');

        $this->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Belum ada notifikasi untuk akun ini.')
            ->assertDontSee('Pembayaran berhasil');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('siti_baru@kursus.test')
            ->assertDontSee('Budi Pratama');
    }

    // Uji privasi pesanan
    public function test_portal_shows_only_transactions_owned_by_signed_in_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $product = Product::create([
            'id_user' => $admin->getKey(),
            'nama' => 'Kursus Privat',
            'kategori' => 'Programming',
            'harga' => 750000,
            'durasi' => '8 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);
        $batch = JadwalKursus::create([
            'id_produk' => $product->getKey(),
            'nama_batch' => 'Batch Khusus',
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

        $this->insertOrder($otherUser, $product, $batch);

        $this->actingAs($owner)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Belum ada pesanan untuk akun ini.')
            ->assertDontSee('ORDER-OTHER-USER')
            ->assertDontSee('Kursus Privat');

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Belum ada kursus yang sudah dibayar.')
            ->assertDontSee('Kursus Privat');
    }

    // Simpan transaksi uji
    private function insertOrder(User $user, Product $product, JadwalKursus $batch): void
    {
        DB::table('transaksi')->insert([
            'id_user' => $user->getKey(),
            'id_produk' => $product->getKey(),
            'id_jadwal' => $batch->getKey(),
            'no_wa' => $user->no_wa,
            'no_unik' => 'ORDER-OTHER-USER',
            'harga_saat_transaksi' => 750000,
            'metode_bayar' => 'midtrans',
            'status' => 'Lunas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
