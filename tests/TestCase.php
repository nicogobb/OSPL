<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function makeUser(array $attrs = []): User
    {
        return new User(array_merge([
            'id'        => 9999,
            'username'  => 'test',
            'APEYNOM'   => 'Test Usuario',
            'INICIALES' => 'TU',
            'role'      => 'admin',
            'FIRST'     => 'NO',
            'email'     => 'test@test.com',
            'password'  => md5('password'),
        ], $attrs));
    }

    protected function loginAs(string $role): static
    {
        return $this->actingAs($this->makeUser(['role' => $role]));
    }
}
