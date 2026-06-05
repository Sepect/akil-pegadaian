<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id('id_kendaraan');
            $table->string('nomor_sbg')->unique();
            $table->string('nik_nasabah');
            $table->string('nama_nasabah');
            $table->string('nomor_polisi');
            $table->string('merk_tipe');
            $table->string('status');
            $table->unsignedBigInteger('lokasi_id')->nullable();
            $table->string('foto_kendaraan')->nullable();
            $table->timestamps();

            $table->foreign('lokasi_id')->references('id_lokasi')->on('master_lokasi')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
