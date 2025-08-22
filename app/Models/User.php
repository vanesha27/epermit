<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\HasLocalCreatedAt;

class User extends Authenticatable
{
    use Notifiable , HasLocalCreatedAt;

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}