<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\JadwalKursus;
use App\Models\Log;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBatchAndAuditLogTest extends TestCase
{
    use RefreshDatabase;

    // Uji akses halaman
    public function test_guest_and_participant_cannot_access_batch_and_audit_pages(): void
    {
        $this->get(route('admin.batches.index'))->assertRedirect(route('login'));
        $this->get(route('admin.audit-logs.index'))->assertRedirect(route('login'));

        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)->get(route('admin.batches.index'))->assertForbidden();
        $this->actingAs($peserta)->get(route('admin.audit-logs.index'))->assertForbidden();
    }

    // Uji CRUD batch
    public function test_admin_can_manage_batches_and_records_audit_logs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $instrukturUser = User::factory()->create(['role' => 'instruktur']);
        $instruktur = Instruktur::create([
            'id_user' => $instrukturUser->id,
            'nama' => 'Budi Pengajar',
            'keahlian' => 'Laravel',
            'no_wa' => '081234567890',
            'gmail' => 'pengajar@kursus.test',
            'status' => 'aktif',
        ]);
        $product = Product::create([
            'id_user' => $admin->id,
            'nama' => 'Fullstack Laravel 12',
            'kategori' => 'Programming',
            'harga' => 1250000,
            'durasi' => '12 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 12,
            'status' => 'aktif',
        ]);

        // Tambah batch baru
        $this->actingAs($admin)
            ->post(route('admin.batches.store'), [
                'id_produk' => $product->id,
                'id_instruktur' => $instruktur->id,
                'nama_batch' => 'Batch 01 Pagi',
                'tanggal_mulai' => '2026-12-25',
                'tanggal_selesai' => '2027-01-25',
                'hari_kursus' => 'Senin, Rabu, Jumat',
                'jam_mulai' => '09:00',
                'jam_selesai' => '11:30',
                'lokasi_kelas' => 'Zoom Meeting Pro',
                'kuota_maksimal' => 20,
                'kuota_terisi' => 5,
                'status_jadwal' => 'BUKA',
            ])
            ->assertRedirect(route('admin.batches.index'));

        $batch = JadwalKursus::where('nama_batch', 'Batch 01 Pagi')->firstOrFail();
        $this->assertSame('BUKA', $batch->status_jadwal);

        // Filter daftar batch
        $this->actingAs($admin)
            ->get(route('admin.batches.index', ['q' => 'Batch 01', 'produk' => $product->id, 'status' => 'BUKA']))
            ->assertOk()
            ->assertSee('Batch 01 Pagi')
            ->assertSee('Fullstack Laravel 12')
            ->assertSee('Budi Pengajar');

        // Mode edit URL
        $this->actingAs($admin)
            ->get(route('admin.batches.index', ['edit' => $batch->id]))
            ->assertOk()
            ->assertSee('Mode Edit: Batch 01 Pagi');

        // Ubah kuota penuh
        $this->actingAs($admin)
            ->put(route('admin.batches.update', $batch), [
                'id_produk' => $product->id,
                'id_instruktur' => $instruktur->id,
                'nama_batch' => 'Batch 01 Pagi Revisi',
                'tanggal_mulai' => '2026-12-25',
                'tanggal_selesai' => '2027-01-30',
                'hari_kursus' => 'Senin, Rabu',
                'jam_mulai' => '10:00',
                'jam_selesai' => '12:00',
                'lokasi_kelas' => 'Lab Komputer',
                'kuota_maksimal' => 20,
                'kuota_terisi' => 20,
                'status_jadwal' => 'BUKA',
            ])
            ->assertRedirect(route('admin.batches.index'));

        $batch->refresh();
        $this->assertSame('Batch 01 Pagi Revisi', $batch->nama_batch);
        $this->assertSame('PENUH', $batch->status_jadwal);

        // Hapus batch
        $this->actingAs($admin)
            ->delete(route('admin.batches.destroy', $batch))
            ->assertRedirect(route('admin.batches.index'));

        $this->assertDatabaseMissing('jadwal_kursus', ['id' => $batch->id]);

        // Cek log audit
        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['q' => 'Batch 01', 'role' => 'admin']))
            ->assertOk()
            ->assertSee('Menambah jadwal batch: Batch 01 Pagi')
            ->assertSee('Memperbarui jadwal batch: Batch 01 Pagi Revisi')
            ->assertSee('Menghapus jadwal batch: Batch 01 Pagi Revisi');
    }

    // Uji validasi batch
    public function test_batch_validation_rejects_invalid_schedule_and_quota(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'id_user' => $admin->id,
            'nama' => 'UI/UX Design',
            'kategori' => 'Design',
            'harga' => 950000,
            'durasi' => '8 pertemuan',
            'level' => 'Menengah',
            'metode_kelas' => 'Offline',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.batches.index'))
            ->post(route('admin.batches.store'), [
                'id_produk' => $product->id,
                'nama_batch' => 'Batch Salah',
                'tanggal_mulai' => '2026-12-30',
                'tanggal_selesai' => '2026-12-20',
                'hari_kursus' => 'Sabtu',
                'jam_mulai' => '15:00',
                'jam_selesai' => '13:00',
                'lokasi_kelas' => 'Lab 1',
                'kuota_maksimal' => 10,
                'kuota_terisi' => 15,
                'status_jadwal' => 'BUKA',
            ])
            ->assertRedirect(route('admin.batches.index'))
            ->assertSessionHasErrors(['tanggal_selesai', 'jam_selesai', 'kuota_terisi']);
    }

    // Uji filter audit
    public function test_audit_log_filters_by_role_and_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'nama' => 'Admin Satu']);
        $user = User::factory()->create(['role' => 'user', 'nama' => 'Peserta Biasa']);

        Log::record($admin->id, 'Aksi khusus admin');
        Log::record($user->id, 'Aksi khusus user');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', [
                'role' => 'admin',
                'dari' => today()->toDateString(),
                'sampai' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Aksi khusus admin')
            ->assertDontSee('Aksi khusus user');
    }
}
