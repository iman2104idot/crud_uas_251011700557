<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Membuat tabel contact_messages
return new class extends Migration
{
    // Menjalankan migration
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {

            // ID pesan sebagai primary key
            $table->id();

            // Nama pengirim pesan
            $table->string('nama');

            // Nomor telepon pengirim
            $table->string('no_telepon', 20);

            // Email pengirim
            $table->string('email');

            // Kategori pesan
            $table->string('kategori');

            // Isi pesan pengunjung
            $table->text('pesan');

            // Waktu dibuat dan diperbarui
            $table->timestamps();
        });
    }

    // Membatalkan migration
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};