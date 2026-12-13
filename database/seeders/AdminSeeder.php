<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun admin pertama.
     */
    public function run(): void
    {
        // Membuat atau memperbarui akun admin
        User::updateOrCreate(
            [
                // Identitas akun admin
                'username' => 'admin',
            ],
            [
                // Informasi akun admin
                'name' => 'Administrator',
                'email' => 'admin@gmail.com',

                // Password akan di-hash oleh Model User
                'password' => 'Admin123',
            ]
        );
    }
}