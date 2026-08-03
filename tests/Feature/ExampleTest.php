<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_old_lembaga_route_redirects_to_home_page(): void
    {
        $response = $this->get('/lembaga/bumdes');

        $response->assertRedirect('/');
    }

    public function test_galeri_video_route_returns_successful_response(): void
    {
        $response = $this->get('/galeri/video');

        $response->assertStatus(200);
    }

    public function test_kkn_inovasi_route_returns_successful_response(): void
    {
        $response = $this->get('/kkn-inovasi');

        $response->assertStatus(200);
    }
}
