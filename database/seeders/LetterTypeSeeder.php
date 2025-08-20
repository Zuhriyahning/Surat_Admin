<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LetterType; // Jangan lupa import model LetterType

class LetterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan tabel dikosongkan terlebih dahulu jika Anda ingin menjalankannya berkali-kali
        // tanpa duplikasi data. Gunakan ini dengan hati-hati di lingkungan produksi.
        // LetterType::truncate(); // Opsional: mengosongkan tabel sebelum mengisi

        LetterType::create([
            'name' => 'Surat Keterangan Usaha',
            'description' => 'Diperlukan untuk pendirian atau legalitas usaha.',
            'code' => 'SKU',
            'icon' => 'business', // Nama ikon Material Icons dari Flutter
        ]);

        LetterType::create([
            'name' => 'Surat Keterangan Domisili',
            'description' => 'Bukti resmi tempat tinggal seseorang di desa.',
            'code' => 'SKD',
            'icon' => 'home', // Nama ikon Material Icons dari Flutter
        ]);

        LetterType::create([
            'name' => 'Surat Pengantar Nikah',
            'description' => 'Surat pengantar untuk keperluan pernikahan di KUA.',
            'code' => 'SPN',
            'icon' => 'favorite', // Nama ikon Material Icons dari Flutter (atau 'marriage', 'person_add_alt_1')
        ]);

        LetterType::create([
            'name' => 'Surat Keterangan Kematian',
            'description' => 'Melaporkan dan mendapatkan keterangan kematian warga.',
            'code' => 'SKK',
            'icon' => 'heart_broken', // Nama ikon Material Icons dari Flutter
        ]);

        LetterType::create([
            'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'description' => 'Diperlukan untuk bantuan sosial atau keringanan biaya.',
            'code' => 'SKTM',
            'icon' => 'money_off', // Nama ikon Material Icons dari Flutter
        ]);

        LetterType::create([
            'name' => 'Surat Izin Keramaian',
            'description' => 'Diperlukan untuk mengadakan acara yang melibatkan banyak orang.',
            'code' => 'SIK',
            'icon' => 'groups', // Nama ikon Material Icons dari Flutter
        ]);

        // Tambahkan jenis surat lain jika diperlukan
        // LetterType::create([
        //     'name' => 'Surat Keterangan Lahir',
        //     'description' => 'Digunakan untuk mengurus akta kelahiran.',
        //     'code' => 'SKL',
        //     'icon' => 'child_care',
        // ]);
    }
}