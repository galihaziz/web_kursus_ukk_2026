<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCourseDetailTest extends TestCase
{
    use RefreshDatabase;

    // Uji akses detail
    public function test_guest_can_open_course_detail_without_logging_in(): void
    {
        $this->get(route('courses.show', 1))
            ->assertOk()
            ->assertSee('02 / DETAIL KURSUS')
            ->assertSee('Silabus Ringkas')
            ->assertSee('Pilih Jadwal Batch Tersedia')
            ->assertSee('Pesan Batch')
            ->assertSee('Fullstack Laravel 12');
    }

    // Uji login checkout
    public function test_guest_is_sent_to_login_when_opening_checkout(): void
    {
        $this->get(route('checkout', 101))
            ->assertRedirect(route('login'));
    }

    // Uji checkout peserta
    public function test_logged_in_participant_can_open_checkout(): void
    {
        $participant = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($participant)
            ->get(route('checkout', 101))
            ->assertOk()
            ->assertSee('Ringkasan pilihan Anda')
            ->assertSee('Fullstack Laravel 12');
    }
}
