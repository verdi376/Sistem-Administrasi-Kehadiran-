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
        Schema::table('siswas', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('siswas', 'kelas')) {
                $table->dropColumn('kelas');
            }
            
            // Tambah kolom baru jika belum ada
            if (!Schema::hasColumn('siswas', 'kelas_id')) {
                $table->foreignId('kelas_id')->after('nis')->nullable()->constrained('kelas');
            }
            
            if (!Schema::hasColumn('siswas', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['L', 'P'])->after('kelas_id');
            }
            
            if (!Schema::hasColumn('siswas', 'tempat_lahir')) {
                $table->string('tempat_lahir')->after('jenis_kelamin');
            }
            
            if (Schema::hasColumn('siswas', 'tanggal_lahir')) {
                // Ubah tipe data kolom yang sudah ada
                $table->date('tanggal_lahir')->change();
            } else {
                // Tambah kolom baru jika belum ada
                $table->date('tanggal_lahir')->after('tempat_lahir');
            }
            
            if (!Schema::hasColumn('siswas', 'alamat')) {
                $table->text('alamat')->after('tanggal_lahir');
            }
            
            if (!Schema::hasColumn('siswas', 'email')) {
                $table->string('email')->after('alamat')->nullable();
            }
            
            if (!Schema::hasColumn('siswas', 'no_telepon')) {
                $table->string('no_telepon', 20)->after('email')->nullable();
            }
            
            if (!Schema::hasColumn('siswas', 'user_id')) {
                $table->foreignId('user_id')->after('no_telepon')->nullable()->constrained('users');
            }
            
            // Tambah index jika belum ada
            if (!Schema::hasIndex('siswas', 'siswas_nis_index')) {
                $table->index('nis', 'siswas_nis_index');
            }
            
            if (!Schema::hasIndex('siswas', 'siswas_kelas_id_index')) {
                $table->index('kelas_id', 'siswas_kelas_id_index');
            }
            
            if (!Schema::hasIndex('siswas', 'siswas_user_id_index')) {
                $table->index('user_id', 'siswas_user_id_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Hapus foreign key dan index jika ada
            if (Schema::hasColumn('siswas', 'kelas_id')) {
                $table->dropForeign(['kelas_id']);
            }
            
            if (Schema::hasColumn('siswas', 'user_id')) {
                $table->dropForeign(['user_id']);
            }
            
            if (Schema::hasIndex('siswas', 'siswas_nis_index')) {
                $table->dropIndex('siswas_nis_index');
            }
            
            if (Schema::hasIndex('siswas', 'siswas_kelas_id_index')) {
                $table->dropIndex('siswas_kelas_id_index');
            }
            
            if (Schema::hasIndex('siswas', 'siswas_user_id_index')) {
                $table->dropIndex('siswas_user_id_index');
            }
            
            // Kembalikan kolom lama jika belum ada
            if (!Schema::hasColumn('siswas', 'kelas')) {
                $table->string('kelas')->after('nis')->nullable();
            }
            
            // Hapus kolom baru jika ada
            $columnsToDrop = [
                'kelas_id',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'alamat',
                'email',
                'no_telepon',
                'user_id'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('siswas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
