<?php

namespace Tests\Feature;

use App\Models\CourseCategory;
use App\Models\CourseLevel;
use App\Models\CourseMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseMasterCrudTest extends TestCase
{
    use RefreshDatabase;

    // Uji larangan master tamu
    public function test_guest_is_redirected_from_course_master_pages(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
        $this->get(route('admin.levels.index'))->assertRedirect(route('login'));
        $this->get(route('admin.methods.index'))->assertRedirect(route('login'));
    }

    // Uji CRUD kategori kursus
    public function test_admin_can_manage_course_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['nama' => 'Akuntansi', 'status' => 'aktif'])
            ->assertRedirect(route('admin.categories.index'));

        $category = CourseCategory::where('nama', 'Akuntansi')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['q' => 'Akuntansi']))
            ->assertOk()
            ->assertSee('Akuntansi');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), ['nama' => 'Keuangan', 'status' => 'aktif'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertSame('Keuangan', $category->refresh()->nama);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('course_categories', ['id' => $category->id]);
    }

    // Uji CRUD tingkat metode
    public function test_admin_can_manage_levels_and_methods(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.levels.store'), ['nama' => 'Profesional', 'status' => 'aktif'])
            ->assertRedirect(route('admin.levels.index'));
        $level = CourseLevel::where('nama', 'Profesional')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.levels.update', $level), ['nama' => 'Eksper', 'status' => 'aktif'])
            ->assertRedirect(route('admin.levels.index'));
        $this->assertSame('Eksper', $level->refresh()->nama);

        $this->actingAs($admin)
            ->post(route('admin.methods.store'), ['nama' => 'Blended', 'status' => 'aktif'])
            ->assertRedirect(route('admin.methods.index'));
        $method = CourseMethod::where('nama', 'Blended')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.methods.update', $method), ['nama' => 'Tatap Maya', 'status' => 'nonaktif'])
            ->assertRedirect(route('admin.methods.index'));
        $this->assertSame('nonaktif', $method->refresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.levels.destroy', $level))
            ->assertRedirect(route('admin.levels.index'));
        $this->actingAs($admin)
            ->delete(route('admin.methods.destroy', $method))
            ->assertRedirect(route('admin.methods.index'));
        $this->assertDatabaseMissing('course_levels', ['id' => $level->id]);
        $this->assertDatabaseMissing('course_methods', ['id' => $method->id]);
    }
}
