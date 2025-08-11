<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Cek apakah kolom kelas_id sudah ada di tabel users, jika belum tambahkan
        if (!Schema::hasColumn('users', 'kelas_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('kelas_id')->nullable()->after('id');
            });
        }

        // Hapus foreign key lama jika ada
        try {
            Schema::table('kelas', function (Blueprint $table) {
                // Coba hapus foreign key guru_id jika ada
                $table->dropForeign(['guru_id']);
            });
        } catch (\Exception $e) {
            // Tidak ada foreign key atau error lain, lanjutkan
        }

        // Tambahkan foreign key untuk kelas -> users (wali kelas)
        Schema::table('kelas', function (Blueprint $table) {
            $table->foreign('guru_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });

        // Hapus foreign key lama jika ada
        try {
            Schema::table('users', function (Blueprint $table) {
                // Coba hapus foreign key kelas_id jika ada
                $table->dropForeign(['kelas_id']);
            });
        } catch (\Exception $e) {
            // Tidak ada foreign key atau error lain, lanjutkan
        }

        // Tambahkan foreign key untuk users -> kelas
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('kelas_id')
                  ->references('id')
                  ->on('kelas')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign(['guru_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
        });
    }
};
