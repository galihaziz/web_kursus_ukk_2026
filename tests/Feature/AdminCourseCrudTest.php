<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    // Uji redirect tamu
    public function test_guest_is_redirected_to_login_from_admin_courses(): void
    {
        $this->get(route('admin.courses.index'))
            ->assertRedirect(route('login'));
    }

    // Uji larangan peserta
    public function test_participant_is_forbidden_from_admin_courses(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('admin.courses.index'))
            ->assertForbidden();
    }

    // Uji CRUD admin
    public function test_admin_can_view_create_search_update_and_delete_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Create
        $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'nama' => 'Fullstack Laravel 12',
                'kategori' => 'Programming',
                'harga' => 1250000,
                'durasi' => '12 pertemuan',
                'level' => 'Dasar',
                'metode_kelas' => 'Online',
                'deskripsi' => 'Kelas intensif Laravel 12.',
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.courses.index'));

        $course = Product::where('nama', 'Fullstack Laravel 12')->firstOrFail();
        $this->assertSame('Programming', $course->kategori);
        $this->assertSame('Dasar', $course->level);
        $this->assertSame('Online', $course->metode_kelas);
        $this->assertSame('aktif', $course->status);
        $this->assertSame(12, $course->total_pertemuan);

        // Index + search
        $this->actingAs($admin)
            ->get(route('admin.courses.index', ['q' => 'Laravel', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Fullstack Laravel 12')
            ->assertSee('1.250.000');

        // Edit mode fallback via query param
        $this->actingAs($admin)
            ->get(route('admin.courses.index', ['edit' => $course->id]))
            ->assertOk()
            ->assertSee('Mode Edit: Fullstack Laravel 12');

        // Update
        $this->actingAs($admin)
            ->put(route('admin.courses.update', $course), [
                'nama' => 'Fullstack Laravel 12 Pro',
                'kategori' => 'Data',
                'harga' => 1500000,
                'durasi' => '16 pertemuan',
                'level' => 'Menengah',
                'metode_kelas' => 'Hybrid',
                'deskripsi' => 'Edisi lanjutan.',
                'status' => 'nonaktif',
            ])
            ->assertRedirect(route('admin.courses.index'));

        $course->refresh();
        $this->assertSame('Fullstack Laravel 12 Pro', $course->nama);
        $this->assertSame('Data', $course->kategori);
        $this->assertSame('Menengah', $course->level);
        $this->assertSame('Hybrid', $course->metode_kelas);
        $this->assertSame('nonaktif', $course->status);
        $this->assertSame(16, $course->total_pertemuan);

        // Delete (soft delete)
        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertSoftDeleted('products', ['id' => $course->id]);
    }

    // Uji validasi kursus
    public function test_admin_course_validation_rejects_invalid_input(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.courses.index'))
            ->post(route('admin.courses.store'), [
                'nama' => '',
                'kategori' => 'InvalidCategory',
                'harga' => '',
                'durasi' => '',
                'level' => 'Pemula',
                'metode_kelas' => 'Virtual',
                'status' => 'unknown',
            ])
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHasErrors(['nama', 'kategori', 'harga', 'durasi', 'level', 'metode_kelas', 'status']);
    }

    // Uji filter kursus
    public function test_admin_can_filter_courses_by_level_and_class_format(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::create([
            'id_user' => $admin->id,
            'nama' => 'Kursus Dasar Online',
            'kategori' => 'Programming',
            'harga' => 500000,
            'durasi' => '8 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);
        Product::create([
            'id_user' => $admin->id,
            'nama' => 'Kursus Pemula Hybrid',
            'kategori' => 'Programming',
            'harga' => 600000,
            'durasi' => '8 pertemuan',
            'level' => 'Pemula',
            'metode_kelas' => 'Hybrid',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);
        Product::create([
            'id_user' => $admin->id,
            'nama' => 'Kursus Lanjutan Hybrid',
            'kategori' => 'Programming',
            'harga' => 700000,
            'durasi' => '8 pertemuan',
            'level' => 'Lanjutan',
            'metode_kelas' => 'Hybrid',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.courses.index', ['level' => 'dasar']))
            ->assertOk()
            ->assertSee('Kursus Dasar Online')
            ->assertSee('Kursus Pemula Hybrid')
            ->assertDontSee('Kursus Lanjutan Hybrid');

        $this->actingAs($admin)
            ->get(route('admin.courses.index', ['level' => 'lanjutan', 'format' => 'hybrid']))
            ->assertOk()
            ->assertSee('Kursus Lanjutan Hybrid')
            ->assertDontSee('Kursus Dasar Online')
            ->assertDontSee('Kursus Pemula Hybrid');
    }

    // Uji sembunyi nonaktif
    public function test_nonaktif_course_is_hidden_from_public_catalog(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Product::create([
            'id_user' => $admin->id,
            'nama' => 'Kursus Aktif Publik',
            'kategori' => 'Programming',
            'harga' => 500000,
            'durasi' => '8 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 8,
            'status' => 'aktif',
        ]);

        Product::create([
            'id_user' => $admin->id,
            'nama' => 'Kursus Draft Tersembunyi',
            'kategori' => 'Design',
            'harga' => 400000,
            'durasi' => '6 pertemuan',
            'level' => 'Dasar',
            'metode_kelas' => 'Online',
            'total_pertemuan' => 6,
            'status' => 'nonaktif',
        ]);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Kursus Aktif Publik')
            ->assertDontSee('Kursus Draft Tersembunyi');
    }
}
