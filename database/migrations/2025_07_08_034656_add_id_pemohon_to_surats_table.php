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
        Schema::table('surats', function (Blueprint $table) {
            // Tambahkan kolom id_pemohon setelah kolom 'user_id'
            // unsignedBigInteger agar bisa menjadi foreign key yang merujuk ke primary key (id)
            // di tabel 'penduduks'.
            // nullable() memungkinkan surat tanpa pemohon terkait pada awalnya,
            // atau jika data pemohon dihapus (onDelete('set null')).
            $table->unsignedBigInteger('id_pemohon')->nullable()->after('user_id');

            // Tambahkan foreign key constraint
            // Ini akan memastikan bahwa setiap nilai di id_pemohon merujuk ke id yang ada di tabel 'penduduks'.
            // onDelete('set null') berarti jika data penduduk yang terkait dihapus,
            // id_pemohon di tabel surats akan diatur menjadi NULL.
            $table->foreign('id_pemohon')->references('id')->on('penduduks')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            // Drop foreign key constraint terlebih dahulu sebelum menghapus kolom.
            // Nama foreign key biasanya 'nama_tabel_foreignkey_nama_kolom_foreign'
            // Laravel secara otomatis memberi nama foreign key berdasarkan konvensi ini.
            // Atau Anda bisa menentukannya secara eksplisit saat membuat foreign key.
            $table->dropForeign(['id_pemohon']);
            // Kemudian, drop kolom id_pemohon.
            $table->dropColumn('id_pemohon');
        });
    }
};