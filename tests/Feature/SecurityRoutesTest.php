<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_returns_200()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_dashboard_redirects_for_guest()
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(302);
    }
}
