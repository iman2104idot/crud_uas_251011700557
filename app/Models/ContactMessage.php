<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    // Nama tabel di database
    protected $table = 'contact_messages';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'no_telepon',
        'email',
        'kategori',
        'pesan',
    ];
}