<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kereta_api', function (Blueprint $table) {
            $table->id();
            $table->string('gambar_kereta')->nullable();
            $table->string('nama_kereta');
            $table->string('stasiun_asal');
            $table->string('stasiun_tujuan');
            $table->time('jam_keberangkatan');
            $table->time('jam_kedatangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kereta_api');
    }
};