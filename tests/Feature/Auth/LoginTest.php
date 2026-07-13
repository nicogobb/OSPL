<?php

namespace Tests\Feature\Auth;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use DatabaseTransactions;

    // Mismo patrón que CheckModuleTest/PadronTest: stub en memoria del singleton 'tenancy'
    // para poder renderizar auth.login (que solo se muestra con un tenant activo) sin
    // depender de un subdominio real ni de la conexión landlord.
    private function fakeTenancyCon(?Tenant $tenant): void
    {
        app()->instance('tenancy', new class($tenant) {
            public function __construct(private ?Tenant $tenant) {}
            public function current(): ?Tenant { return $this->tenant; }
            public function initialized(): bool { return $this->tenant !== null; }
            public function initialize(Tenant $tenant): void {}
            public function end(): void {}
        });
    }

    private function createUser(array $attrs = []): User
    {
        return User::create(array_merge([
            'username'  => 'test_' . uniqid(),
            'password'  => md5('TestPass123'),
            'role'      => 'admin',
            'APEYNOM'   => 'Usuario Test',
            'INICIALES' => 'UT',
            'FIRST'     => 'NO',
            'email'     => 'test@test.com',
        ], $attrs));
    }

    public function test_pagina_login_es_accesible(): void
    {
        // Sin tenant activo (tests vacían TENANCY_FALLBACK), / muestra la landing page
        $this->get('/')->assertStatus(200)->assertSee('SaludAR');
    }

    public function test_pagina_login_con_tenant_activo_muestra_el_formulario(): void
    {
        $this->fakeTenancyCon(new Tenant(['name' => 'Obra Social del Personal Ladrillero', 'slug' => 'ospl', 'config' => []]));

        $this->get('/')
             ->assertStatus(200)
             ->assertSee('login-card', false)
             ->assertSee('field-input', false)
             ->assertSee('Obra Social del Personal Ladrillero');
    }

    public function test_login_exitoso_redirige_a_home_segun_rol(): void
    {
        $user = $this->createUser(['role' => 'autorizaciones']);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'TestPass123',
        ])->assertRedirect('/autorizaciones/home');
    }

    public function test_login_con_recordarme_no_revienta_y_setea_cookie(): void
    {
        $user = $this->createUser(['role' => 'autorizaciones']);

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'TestPass123',
            'remember' => '1',
        ]);

        $response->assertRedirect('/autorizaciones/home');
        $response->assertCookie(Auth::getRecallerName());
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_login_con_credenciales_incorrectas_vuelve_al_login(): void
    {
        $user = $this->createUser();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'MalPassword',
        ])->assertRedirect('/')->assertSessionHasErrors();
    }

    public function test_login_con_usuario_inexistente_vuelve_al_login(): void
    {
        $this->post('/login', [
            'username' => 'no_existe_' . uniqid(),
            'password' => 'cualquiera',
        ])->assertRedirect('/')->assertSessionHasErrors();
    }

    public function test_primer_login_redirige_a_cambio_de_contrasena(): void
    {
        $user = $this->createUser(['FIRST' => 'SI']);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'TestPass123',
        ])->assertRedirect('/cambiar-contrasena');
    }

    public function test_logout_destruye_sesion_y_redirige(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
             ->post('/logout')
             ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_sin_sesion_redirige_al_login(): void
    {
        $this->get('/admin/home')->assertRedirect('/');
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('rolesProvider')]
    public function test_login_cada_rol_redirige_a_su_home(string $role, string $expectedPath): void
    {
        $user = $this->createUser(['role' => $role]);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'TestPass123',
        ])->assertRedirect($expectedPath);
    }

    public static function rolesProvider(): array
    {
        return [
            ['admin',          '/admin/home'],
            ['autorizaciones', '/autorizaciones/home'],
            ['auditoria',      '/auditoria/home'],
            ['saludmental',    '/saludmental/home'],
            ['liquidaciones',  '/liquidaciones/home'],
            ['recupero',       '/recupero/home'],
            ['comun',          '/comun/home'],
        ];
    }
}
