<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'role',
        'APEYNOM',
        'INICIALES',
        'FIRST',
        'email',
        'PUEDE_EDITAR_AUTORIZACIONES',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'PUEDE_EDITAR_AUTORIZACIONES' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPrimerLogin(): bool
    {
        return $this->FIRST === 'SI';
    }

    public function puedeEditarAutorizaciones(): bool
    {
        return (bool) $this->PUEDE_EDITAR_AUTORIZACIONES;
    }
}
