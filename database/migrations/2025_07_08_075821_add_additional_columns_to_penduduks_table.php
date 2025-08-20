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
        Schema::table('penduduks', function (Blueprint $table) {
            if (!Schema::hasColumn('penduduks', 'no_kk')) {
                $table->string('no_kk', 16)->nullable()->after('nik');
            }

            if (!Schema::hasColumn('penduduks', 'rt')) {
                $table->string('rt', 10)->nullable()->after('alamat');
            }

            if (!Schema::hasColumn('penduduks', 'rw')) {
                $table->string('rw', 10)->nullable()->after('rt');
            }

            if (!Schema::hasColumn('penduduks', 'pendidikan_terakhir')) {
                $table->string('pendidikan_terakhir', 100)->nullable()->after('rw');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penduduks', function (Blueprint $table) {
            if (Schema::hasColumn('penduduks', 'no_kk')) {
                $table->dropColumn('no_kk');
            }

            if (Schema::hasColumn('penduduks', 'rt')) {
                $table->dropColumn('rt');
            }

            if (Schema::hasColumn('penduduks', 'rw')) {
                $table->dropColumn('rw');
            }

            if (Schema::hasColumn('penduduks', 'pendidikan_terakhir')) {
                $table->dropColumn('pendidikan_terakhir');
            }
        });
    }
};
