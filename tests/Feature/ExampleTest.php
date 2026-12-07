<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_about_page_works_without_catalog_settings(): void
    {
        $this->assertDatabaseCount('catalog_settings', 0);

        $this->get('/about')->assertOk()->assertSee('PusatKamera.id');
    }
}
