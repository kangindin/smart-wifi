<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_portal_welcome_page_explains_that_access_is_not_active_yet(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('WiFi Pengunjung')
            ->assertSeeText('Selamat datang di Kang Idin.')
            ->assertDontSee('WESTERINDO', false)
            ->assertSeeText('Akses internet akan tersedia setelah integrasi captive portal UniFi diaktifkan.');
    }
}
