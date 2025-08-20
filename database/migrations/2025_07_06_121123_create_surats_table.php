<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            // Menambahkan kolom user_id sebagai foreign key
            // Pastikan tabel 'users' sudah ada sebelum menjalankan migrasi ini
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Surat dimiliki oleh seorang user

            $table->string('jenis_surat'); // Contoh: Surat Keterangan Usaha, Surat Domisili, dll.
            $table->string('nomor_surat')->nullable()->unique(); // Nomor surat, bisa null awalnya, dan harus unik
            $table->text('perihal'); // Perihal/subjek surat
            $table->json('data_tambahan')->nullable(); // Untuk menyimpan data spesifik surat dalam JSON
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending'); // Status surat
            $table->text('catatan_admin')->nullable(); // Catatan dari admin/petugas
            $table->string('file_path')->nullable(); // Path ke file surat yang sudah jadi (misal: PDF)

            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};