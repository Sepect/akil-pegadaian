<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_lokasi', function (Blueprint $table) {
            $table->id('id_lokasi');
            $table->string('kode_lokasi')->unique();
            $table->string('nama_blok');
            $table->integer('kapasitas');
            $table->integer('terisi')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_lokasi');
    }
};
