<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatKuliner extends Model
{
    // Menentukan primary key tabel
    protected $primaryKey = 'id_tempat';

    // Menentukan nama tabel
    protected $table = 'tempat_kuliners';

    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'gambar',
        'nama_tempat',
        'alamat',
        'jenis_makanan',
        'jam_operasional',
        'latitude',
        'longitude',
    ];
}