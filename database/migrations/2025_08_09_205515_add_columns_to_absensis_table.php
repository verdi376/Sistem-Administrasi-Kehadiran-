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
        Schema::table('absensis', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['user_id']);
            
            // Hapus constraint unik
            $table->dropUnique(['user_id', 'tanggal']);
            
            // Hapus kolom yang tidak digunakan
            $table->dropColumn(['user_id', 'waktu_masuk', 'waktu_keluar', 'status']);
            
            // Tambahkan kolom baru untuk presensi guru
            $table->foreignId('guru_id')->after('id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mapel_id')->after('guru_id')->constrained()->onDelete('cascade');
            $table->foreignId('kelas_id')->after('mapel_id')->constrained()->onDelete('cascade');
            $table->integer('pertemuan_ke')->after('kelas_id');
            $table->string('materi', 255)->after('pertemuan_ke');
            
            // Ubah tipe data tanggal menjadi timestamp
            $table->timestamp('tanggal')->change();
            
            // Tambahkan constraint unik baru
            $table->unique(['guru_id', 'mapel_id', 'kelas_id', 'pertemuan_ke']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Hapus constraint unik baru
            $table->dropUnique(['guru_id', 'mapel_id', 'kelas_id', 'pertemuan_ke']);
            
            // Hapus foreign key constraint
            $table->dropForeign(['guru_id']);
            $table->dropForeign(['mapel_id']);
            $table->dropForeign(['kelas_id']);
            
            // Kembalikan tipe data tanggal ke date
            $table->date('tanggal')->change();
            
            // Hapus kolom yang ditambahkan
            $table->dropColumn([
                'guru_id',
                'mapel_id',
                'kelas_id',
                'pertemuan_ke',
                'materi'
            ]);
            
            // Tambahkan kembali kolom yang dihapus
            $table->unsignedBigInteger('user_id')->after('id');
            $table->time('waktu_masuk')->nullable();
            $table->time('waktu_keluar')->nullable();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
            
            // Tambahkan kembali foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Tambahkan kembali constraint unik lama
            $table->unique(['user_id', 'tanggal']);
        });
    }
};
