<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk menambahkan username pada tabel users
return new class extends Migration
{
    /**
     * Menambahkan kolom username.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Username wajib diisi dan tidak boleh sama
            $table->string('username')->unique()->after('name');

        });
    }

    /**
     * Menghapus kolom username jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['username']);
            $table->dropColumn('username');

        });
    }
};