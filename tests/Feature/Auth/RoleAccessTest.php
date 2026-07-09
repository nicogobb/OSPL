<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('accesoRolCorrecto')]
    public function test_rol_correcto_puede_acceder(string $role, string $url): void
    {
        $this->loginAs($role)->get($url)->assertStatus(200);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('accesoRolIncorrecto')]
    public function test_rol_incorrecto_recibe_403(string $role, string $url): void
    {
        $this->loginAs($role)->get($url)->assertStatus(403);
    }

    public static function accesoRolCorrecto(): array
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

    public static function accesoRolIncorrecto(): array
    {
        return [
            ['autorizaciones', '/admin/home'],
            ['admin',          '/autorizaciones/home'],
            ['admin',          '/auditoria/home'],
            ['autorizaciones', '/liquidaciones/home'],
            ['liquidaciones',  '/recupero/home'],
            ['recupero',       '/liquidaciones/home'],
            ['comun',          '/admin/home'],
        ];
    }
}
