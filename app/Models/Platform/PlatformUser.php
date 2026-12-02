<?php

namespace App\Models\Platform;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Super admin of the whole platform (not an institute admin). */
class PlatformUser extends Authenticatable
{
    protected $connection = 'landlord';
    protected $table = 'platform_users';
    protected $fillable = ['name', 'email', 'password', 'last_login_at'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'last_login_at' => 'datetime'];
    }
}
