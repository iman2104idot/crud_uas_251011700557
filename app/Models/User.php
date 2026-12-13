<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    // Menyembunyikan password ketika data pengguna ditampilkan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Mengatur tipe data otomatis
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}