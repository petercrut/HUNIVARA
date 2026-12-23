<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_landing_page_matches_the_legacy_page_structure(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('HUNIVARA')
            ->assertSee('Mulai Gratis Sekarang')
            ->assertSee('Pilih paket yang sesuai kebutuhan')
            ->assertDontSee('Kamar Tersedia')
            ->assertSee('Sistem Manajemen Co-Living', false);
    }

    public function test_docs_page_loads_swagger_ui(): void
    {
        $this->get('/docs')
            ->assertOk()
            ->assertSee('swagger-ui', false)
            ->assertSee('Dokumentasi API HUNIVARA');
    }

    public function test_login_and_registration_pages_follow_the_legacy_auth_layout(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Akun Anda')
            ->assertSee('email@domain.com')
            ->assertSee('class="auth-back"', false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat Akun Gratis')
            ->assertSee('Daftar Sebagai')
            ->assertSee('Masuk di sini');
    }

    public function test_landing_page_renders_both_theme_specific_brand_logos(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('assets/images/logo-light.png')
            ->assertSee('assets/images/logo-dark.png');
    }

    public function test_openapi_spec_is_served(): void
    {
        $this->get('/openapi.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json');

        $spec = json_decode(file_get_contents(public_path('openapi/openapi.json')), true);

        $this->assertSame('3.0.3', $spec['openapi']);
        $this->assertSame('Kostantinopel API', $spec['info']['title']);
    }
}
