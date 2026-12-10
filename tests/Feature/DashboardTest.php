<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_is_rendered(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Service desk overview');
    }
}
