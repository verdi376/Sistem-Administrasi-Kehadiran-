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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->string('tingkat'); // X, XI, XII, dll
            $table->string('jurusan'); // IPA, IPS, TKJ, dll
            $table->string('kode_kelas')->unique(); // Contoh: X-IPA-1
            $table->unsignedBigInteger('guru_id')->nullable(); // Wali kelas
            $table->integer('kapasitas')->default(36);
            $table->text('keterangan')->nullable();
            $table->timestamps();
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
        
        Schema::dropIfExists('kelas');
    }
};
