<?php

namespace Tests\Unit;

use App\Http\Controllers\Admin\UsuarioController;
use App\Models\Tenant;
use ReflectionMethod;
use Tests\TestCase;

class UsuarioControllerRolesTest extends TestCase
{
    // Mismo patrón que CheckModuleTest: swapea el singleton 'tenancy' por un stub en memoria,
    // sin tocar ninguna conexión de DB real.
    private function fakeTenancyCon(?Tenant $tenant): void
    {
        app()->instance('tenancy', new class($tenant) {
            public function __construct(private ?Tenant $tenant) {}
            public function current(): ?Tenant
            {
                return $this->tenant;
            }
        });
    }

    private function rolesDisponibles(?string $rolActual = null): array
    {
        $metodo = new ReflectionMethod(UsuarioController::class, 'rolesDisponibles');
        $metodo->setAccessible(true);
        return $metodo->invoke(new UsuarioController(), $rolActual);
    }

    public function test_modulo_deshabilitado_excluye_el_rol_correspondiente(): void
    {
        $tenant = new Tenant(['config' => ['modules' => ['saludmental' => false]]]);
        $this->fakeTenancyCon($tenant);

        $roles = $this->rolesDisponibles();

        $this->assertNotContains('saludmental', $roles);
        $this->assertContains('admin', $roles);
        $this->assertContains('autorizaciones', $roles);
    }

    public function test_admin_siempre_esta_disponible_aunque_todo_este_deshabilitado(): void
    {
        $tenant = new Tenant(['config' => ['modules' => [
            'autorizaciones' => false, 'auditoria' => false, 'saludmental' => false,
            'liquidaciones' => false, 'recupero' => false, 'comun' => false,
        ]]]);
        $this->fakeTenancyCon($tenant);

        $roles = $this->rolesDisponibles();

        $this->assertSame(['admin'], $roles);
    }

    public function test_rol_actual_se_conserva_aunque_su_modulo_este_deshabilitado(): void
    {
        $tenant = new Tenant(['config' => ['modules' => ['saludmental' => false]]]);
        $this->fakeTenancyCon($tenant);

        $roles = $this->rolesDisponibles('saludmental');

        $this->assertContains('saludmental', $roles, 'El rol actual del usuario no debería desaparecer del <select> al editar.');
    }

    public function test_sin_tenant_activo_no_restringe_nada(): void
    {
        $this->fakeTenancyCon(null);

        $roles = $this->rolesDisponibles();

        $this->assertSame(UsuarioController::ROLES, $roles);
    }
}
