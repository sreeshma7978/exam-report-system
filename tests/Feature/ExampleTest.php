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

        $response->assertRedirect('/reports');
    }

    public function test_reports_page_loads(): void
    {
        $response = $this->get('/reports');

        $response->assertStatus(200);
        $response->assertSee('ExamTrack Reports');
    }
}
