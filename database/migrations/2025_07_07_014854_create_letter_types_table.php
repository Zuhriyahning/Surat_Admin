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
        Schema::create('letter_types', function (Blueprint $table) {
            $table->id(); // Primary key auto-increment
            $table->string('name'); // Nama jenis surat (e.g., "Surat Keterangan Usaha")
            $table->text('description')->nullable(); // Deskripsi singkat tentang jenis surat
            $table->string('code')->unique(); // Kode unik untuk jenis surat (e.g., "SKU", "SKD")
            $table->string('icon')->nullable(); // Nama ikon untuk digunakan di frontend (e.g., "business", "home")
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_types');
    }
};