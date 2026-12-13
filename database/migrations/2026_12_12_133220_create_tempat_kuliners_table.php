<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel tempat_kuliners
return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('tempat_kuliners', function (Blueprint $table) {

            // Primary key sebagai ID Tempat
            $table->id('id_tempat');

            // Menyimpan nama file gambar tempat kuliner
            $table->string('gambar');

            // Menyimpan nama tempat kuliner
            $table->string('nama_tempat');

            // Menyimpan alamat lengkap tempat kuliner
            $table->text('alamat');

            // Menyimpan jenis makanan yang dijual
            $table->string('jenis_makanan');

            // Menyimpan informasi jam operasional
            $table->string('jam_operasional');

            // Kolom waktu pembuatan dan perubahan data
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration jika diperlukan.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempat_kuliners');
    }
};