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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('email');
            $table->string('nik', 20)->nullable()->after('nama');
            $table->string('alamat')->nullable()->after('nik');
            $table->string('ttl')->nullable()->after('alamat'); // TTL = Tempat, Tanggal Lahir
            $table->string('status')->nullable()->after('ttl'); // Status Perkawinan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama', 'nik', 'alamat', 'ttl', 'status']);
        });
    }
};
