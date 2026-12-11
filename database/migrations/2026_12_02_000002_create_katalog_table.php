<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalog', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_sku', 30)->unique();
            $table->string('kategori', 30); // paket, av, stage, booth
            $table->string('nama_kategori', 60);
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('spesifikasi')->nullable();
            $table->unsignedBigInteger('harga');
            $table->string('satuan_harga', 30)->nullable();
            $table->string('gambar_path')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['kategori', 'is_aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog');
    }
};
