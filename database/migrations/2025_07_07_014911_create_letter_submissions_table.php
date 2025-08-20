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
        Schema::create('letter_submissions', function (Blueprint $table) {
            $table->id(); // Primary key auto-increment

            // Foreign key ke tabel users
            $table->foreignId('user_id')
                  ->constrained() // Mengacu pada tabel 'users' secara default
                  ->onDelete('cascade'); // Jika user dihapus, pengajuan juga dihapus

            // Foreign key ke tabel letter_types
            $table->foreignId('letter_type_id')
                  ->constrained('letter_types') // Secara eksplisit mengacu pada tabel 'letter_types'
                  ->onDelete('cascade'); // Jika jenis surat dihapus, pengajuan juga dihapus

            $table->string('submission_code')->unique(); // Kode unik untuk setiap pengajuan (e.g., S-20240707-001)

            // Kolom untuk menyimpan data formulir spesifik dalam format JSON
            // Contoh: {'nama_usaha': 'Warung ABC', 'jenis_usaha': 'Kuliner'}
            $table->json('submission_data');

            // Status pengajuan (e.g., 'Menunggu Verifikasi', 'Diproses', 'Selesai', 'Ditolak')
            $table->string('status')->default('Menunggu Verifikasi');

            $table->text('admin_notes')->nullable(); // Catatan dari admin, bisa kosong

            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_submissions');
    }
};