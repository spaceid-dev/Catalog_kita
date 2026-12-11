<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kategori', 80);
            $table->string('judul');
            $table->string('lokasi');
            $table->string('info_peserta', 80);
            $table->string('catatan_teknis')->nullable();
            $table->string('gambar_path')->nullable();
            $table->boolean('is_unggulan')->default(false);
            $table->boolean('is_aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
