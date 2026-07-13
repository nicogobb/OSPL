<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutMobileTest extends TestCase
{
    public function test_layout_autenticado_incluye_los_elementos_de_sidebar_mobile(): void
    {
        $response = $this->loginAs('admin')->get('/admin/home');

        $response->assertStatus(200);
        $response->assertSee('id="sidebarBackdrop"', false);
        $response->assertSee('class="topbar-username"', false);
        $response->assertSee('responsive.bootstrap4.min.css', false);
        $response->assertSee('dataTables.responsive.min.js', false);
        $response->assertSee('responsive: true', false);
    }
}
