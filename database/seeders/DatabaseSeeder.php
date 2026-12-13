<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder aplikasi.
     */
    public function run(): void
    {
        // Menjalankan seeder akun admin
        $this->call([
            AdminSeeder::class,
        ]);
    }
}