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
        Schema::create('alat_kebersihan', function (Blueprint $table) {
            $table->id('id_alat');
            $table->string('nama_alat', 120);
            $table->string('gambar');
            $table->string('jenis', 100);
            $table->string('kondisi', 80);
            $table->string('lokasi_penyimpanan', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alat_kebersihan');
    }
};
