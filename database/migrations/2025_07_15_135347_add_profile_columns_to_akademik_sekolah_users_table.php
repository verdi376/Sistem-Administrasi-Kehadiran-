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
        // Gunakan koneksi ke database akademik_sekolah
        Schema::connection('akademik_sekolah')->table('users', function (Blueprint $table) {
            // Hanya tambahkan kolom jika belum ada
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable()->after('email');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('tanggal_lahir');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'agama')) {
                $table->string('agama', 20)->nullable()->after('jenis_kelamin');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'telepon')) {
                $table->string('telepon', 20)->nullable()->after('agama');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('telepon');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'hobi')) {
                $table->string('hobi', 100)->nullable()->after('alamat');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'pengalaman_organisasi')) {
                $table->text('pengalaman_organisasi')->nullable()->after('hobi');
            }
            if (!Schema::connection('akademik_sekolah')->hasColumn('users', 'foto_profil')) {
                $table->string('foto_profil')->nullable()->after('pengalaman_organisasi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Gunakan koneksi ke database akademik_sekolah
        Schema::connection('akademik_sekolah')->table('users', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'telepon',
                'alamat',
                'hobi',
                'pengalaman_organisasi',
                'foto_profil'
            ]);
        });
    }
};
