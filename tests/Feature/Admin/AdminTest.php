<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use DatabaseTransactions;

    private function auth(): static
    {
        return $this->loginAs('admin');
    }

    public function test_home_muestra_stats(): void
    {
        $this->auth()->get('/admin/home')
             ->assertStatus(200)
             ->assertSee('Administración');
    }

    public function test_listado_afiliados(): void
    {
        $this->auth()->get('/admin/afiliados')
             ->assertStatus(200)
             ->assertSee('Afiliados');
    }

    public function test_show_afiliado_existente(): void
    {
        $id = \App\Models\Afiliado::value('id');

        if (!$id) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/admin/afiliados/{$id}")
             ->assertStatus(200);
    }

    public function test_listado_autorizaciones(): void
    {
        $this->auth()->get('/admin/autorizaciones')
             ->assertStatus(200);
    }

    public function test_listado_autorizaciones_ajax_devuelve_json_paginado(): void
    {
        $this->auth()->get('/admin/autorizaciones/data?draw=1&start=0&length=10')
             ->assertStatus(200)
             ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_listado_usuarios(): void
    {
        $this->auth()->get('/admin/usuarios')
             ->assertStatus(200)
             ->assertSee('Usuarios');
    }

    public function test_formulario_crear_usuario(): void
    {
        $this->auth()->get('/admin/usuarios/crear')
             ->assertStatus(200);
    }

    public function test_crear_usuario_nuevo(): void
    {
        $username = 'test_' . uniqid();

        $this->auth()->post('/admin/usuarios', [
            'username'              => $username,
            'password'              => 'Pass1234!',
            'password_confirmation' => 'Pass1234!',
            'role'                  => 'auditoria',
            'APEYNOM'               => 'Test Crear',
            'INICIALES'             => 'TC',
            'email'                 => 'tc@test.com',
        ])->assertRedirect('/admin/usuarios');

        $this->assertDatabaseHas('users', ['username' => $username]);
    }

    public function test_no_puede_eliminar_usuario_inexistente(): void
    {
        $this->auth()->delete('/admin/usuarios/99999')->assertStatus(404);
    }
}
