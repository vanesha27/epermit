<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasLocalCreatedAt;

class ActionHistory extends Model
{
    use HasLocalCreatedAt;

    protected $fillable = [
        'user_name',
        'action',
        'description',
        'module',
        'created_at'
    ];

    public $timestamps = false; // Karena hanya mau created_at

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now()->timezone('Asia/Jakarta'); // Isi otomatis
        });
    }
}
