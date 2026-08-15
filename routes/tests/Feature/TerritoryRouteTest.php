<?php

namespace Tests\Feature;

use Tests\TestCase;

class TerritoryRouteTest extends TestCase
{
    public function test_login_page_loads_without_route_errors(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
