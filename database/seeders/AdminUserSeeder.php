<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // <<< Import model User
use Illuminate\Support\Facades\Hash; // <<< Import Hash Facade untuk hashing password

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin jika belum ada
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin Desa',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // Password di-hash
                'role' => 'admin', // Set role sebagai admin
            ]);
            // Menampilkan pesan di konsol saat seeding
            $this->command->info('Admin user created successfully!');
        } else {
            $this->command->info('Admin user already exists!');
        }

        // Buat user biasa default jika belum ada
        if (!User::where('email', 'user@example.com')->exists()) {
             User::create([
                'name' => 'User Biasa',
                'email' => 'user@example.com',
                'password' => Hash::make('password'), // Password di-hash
                'role' => 'user', // Set role sebagai user biasa
            ]);
            $this->command->info('Standard user created successfully!');
        } else {
            $this->command->info('Standard user already exists!');
        }
    }
}