<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $attributes = ['role' => 'passenger','status' => 'active'];
    protected $fillable = ['name','email','contact_number','password'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
