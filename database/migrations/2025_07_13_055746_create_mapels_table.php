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
        Schema::create('mapels', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mapel')->unique();
            $table->string('nama_mapel');
            $table->string('singkatan')->nullable(); // Singkatan mapel, misal: MTK, BIN, dll
            $table->enum('jenis', ['Umum', 'Kejuruan', 'Muatan Lokal']);
            $table->integer('kkm')->default(75); // Kriteria Ketuntasan Minimal
            $table->integer('durasi_jam')->default(2); // Durasi per pertemuan (dalam jam)
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
