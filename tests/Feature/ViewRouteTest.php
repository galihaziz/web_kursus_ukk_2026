<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewRouteTest extends TestCase
{
    use RefreshDatabase;

    // Uji halaman peserta
    public function test_named_routes_render_moved_views(): void
    {
        $participant = User::factory()->create(['role' => 'peserta']);

        $routes = [
            route('catalog'),
            route('courses.show', 1),
            route('dashboard'),
            route('courses.index'),
            route('orders.index'),
            route('notifications.index'),
            route('profile'),
            route('checkout', 101),
        ];

        foreach ($routes as $url) {
            $this->actingAs($participant)->get($url)->assertOk();
        }
    }

    // Uji halaman autentikasi
    public function test_guest_auth_routes_render_moved_view(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
