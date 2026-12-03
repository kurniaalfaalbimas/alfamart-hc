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
        Schema::create('layanan_human_capitals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('kategori');
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->string('gambar');
            $table->string('target_pengguna');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_human_capitals');
    }
};
