<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Hashing\Hasher;

class Md5UserProvider extends EloquentUserProvider
{
    public function validateCredentials(\Illuminate\Contracts\Auth\Authenticatable $user, array $credentials): bool
    {
        $plain = $credentials['password'];
        $stored = $user->getAuthPassword();

        // MD5 legacy (32 chars hex)
        if (strlen($stored) === 32 && ctype_xdigit($stored)) {
            return hash_equals($stored, md5($plain));
        }

        // Bcrypt (usuarios migrados o nuevos)
        try {
            return $this->hasher->check($plain, $stored);
        } catch (\RuntimeException) {
            return false;
        }
    }

    public function retrieveByCredentials(array $credentials): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return User::where('username', $credentials['username'])->first();
    }
}
