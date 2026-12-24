<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Uji redirect utama
    public function test_root_redirects_to_catalog(): void
    {
        $this->get('/')->assertRedirect(route('catalog'));
    }
}
