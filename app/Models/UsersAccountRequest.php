<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersAccountRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'req_id';
    protected $table = 'users_account_requests';

    protected $fillable = ['email','username', 'password', 'role', 'nama_depan', 'nama_belakang'];
    protected $hidden = ['password'];
}