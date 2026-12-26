<?php

namespace Tests\Site;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/* The website and the dashboard at one address */
class OneDomainTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER = 'https://dashboard.site.test';

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake(['*' => Http::response('', 503)]);
        config(['app.url' => 'https://site.test', 'website.url' => 'https://site.test']);
    }

    public function test_a_page_that_comes_through_the_website_has_its_address(): void
    {
        $page = $this->withHeader('X-Forwarded-Host', 'site.test')->get(self::SERVER.'/ppi-admin')->assertOk();
        $page->assertSee('action="https://site.test/login"', false)->assertDontSee('dashboard.site.test');
        $this->withHeader('X-Forwarded-Host', 'site.test')->get(self::SERVER.'/admin/dashboard')
            ->assertRedirect('https://site.test/ppi-admin');
    }

    public function test_the_address_of_the_server_goes_to_the_website(): void
    {
        $this->get(self::SERVER.'/admin/courses?page=2')->assertRedirect('https://site.test/admin/courses?page=2');
        $this->withHeader('X-Forwarded-Host', 'evil.test')->get(self::SERVER.'/forgot-password')
            ->assertRedirect('https://site.test/forgot-password');
        $this->get(self::SERVER.'/api/site-content')->assertOk();
        $this->postJson(self::SERVER.'/api/site/accounts/'.str_repeat('a', 24))->assertUnauthorized();
    }

    public function test_the_website_button_opens_the_website(): void
    {
        $student = \App\Models\User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->withHeader('X-Forwarded-Host', 'site.test')->get(self::SERVER.'/student/dashboard')
            ->assertOk()->assertSee('href="https://site.test" class="eduex-circle-btn"', false)->assertDontSee('127.0.0.1:8000');
    }

    public function test_with_two_addresses_nothing_changes(): void
    {
        config(['app.url' => self::SERVER]);
        $this->withHeader('X-Forwarded-Host', 'site.test')->get(self::SERVER.'/ppi-admin')->assertOk()
            ->assertSee('action="'.self::SERVER.'/login"', false);
    }
}
