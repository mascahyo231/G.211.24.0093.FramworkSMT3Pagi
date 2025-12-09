<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User_m extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password'
    ];

    protected $hidden = [
        'password'
    ];
}
