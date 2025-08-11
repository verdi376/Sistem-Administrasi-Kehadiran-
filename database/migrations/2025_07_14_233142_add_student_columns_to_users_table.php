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
            // Data Pribadi
            $table->string('nisn', 20)->nullable()->after('email');
            $table->string('tempat_lahir', 100)->nullable()->after('nisn');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('tanggal_lahir');
            $table->string('agama', 20)->nullable()->after('jenis_kelamin');
            $table->string('alamat')->nullable()->after('agama');
            $table->string('telepon', 20)->nullable()->after('alamat');
            $table->string('hobi')->nullable()->after('telepon');
            
            // Data Asal Sekolah
            $table->string('asal_sekolah', 100)->nullable()->after('hobi');
            $table->text('pengalaman_organisasi')->nullable()->after('asal_sekolah');
            
            // Data Orang Tua
            $table->string('nama_ayah', 100)->nullable()->after('pengalaman_organisasi');
            $table->string('pekerjaan_ayah', 50)->nullable()->after('nama_ayah');
            $table->string('nama_ibu', 100)->nullable()->after('pekerjaan_ayah');
            $table->string('pekerjaan_ibu', 50)->nullable()->after('nama_ibu');
            $table->string('alamat_ortu')->nullable()->after('pekerjaan_ibu');
            $table->string('telepon_ortu', 20)->nullable()->after('alamat_ortu');
            
            // Status
            $table->enum('status', ['AKTIF', 'TIDAK AKTIF', 'LULUS', 'DROPOUT'])->default('AKTIF')->after('telepon_ortu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 
                'agama', 'alamat', 'telepon', 'hobi', 'asal_sekolah', 
                'pengalaman_organisasi', 'nama_ayah', 'pekerjaan_ayah', 
                'nama_ibu', 'pekerjaan_ibu', 'alamat_ortu', 'telepon_ortu', 'status'
            ]);
        });
    }
};
