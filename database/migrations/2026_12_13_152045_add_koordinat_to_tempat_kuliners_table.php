<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom koordinat ke tabel tempat_kuliners
    public function up(): void
    {
        Schema::table('tempat_kuliners', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    // Menghapus kolom koordinat jika migration dibatalkan
    public function down(): void
    {
        Schema::table('tempat_kuliners', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};