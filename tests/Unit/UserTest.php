<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_has_role_returns_true_for_matching_role(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('autorizaciones'));
    }

    public function test_is_admin_returns_true_only_for_admin(): void
    {
        $this->assertTrue((new User(['role' => 'admin']))->isAdmin());
        $this->assertFalse((new User(['role' => 'auditoria']))->isAdmin());
    }

    public function test_es_primer_login_cuando_first_es_si(): void
    {
        $this->assertTrue((new User(['FIRST' => 'SI']))->isPrimerLogin());
        $this->assertFalse((new User(['FIRST' => 'NO']))->isPrimerLogin());
    }
}
