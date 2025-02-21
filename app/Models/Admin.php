<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;
    public $table = 'admins_credentials';
    public $timestamps = false;

    protected $fillable = [
        'adminemail',
        'adminpassword',
    ];

    protected $hidden = [
        'adminpassword',
    ];

    protected function casts(): array
    {
        return [
            'adminpassword' => 'hashed',
        ];
    }

    public function getAuthPassword()
    {
        return $this->adminpassword;
    }
}
