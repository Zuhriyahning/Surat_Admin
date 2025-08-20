<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder-seeder yang ingin Anda jalankan di sini.
        // Ini akan menjalankan semua seeder yang ada di dalam array.
        $this->call([
            // Tambahkan baris ini untuk memanggil AdminUserSeeder Anda
            AdminUserSeeder::class, // <<< PASTIKAN INI TIDAK DIKOMENTARI DAN ADA
            LetterTypeSeeder::class,

            // Tambahkan seeder lain di sini jika Anda membuatnya di masa mendatang
        ]);

        // Baris-baris factory default Laravel bisa dihapus atau dikomentari
        // jika Anda tidak ingin membuat 10 user dummy atau user 'Test User'
        // Jika Anda punya AdminUserSeeder atau UserSeeder sendiri, sebaiknya
        // komentari atau hapus baris ini agar tidak ada duplikasi user.
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}