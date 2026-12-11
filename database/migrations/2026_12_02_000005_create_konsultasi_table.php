<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->string('whatsapp', 30);
            $table->string('jenis_acara', 100);
            $table->unsignedInteger('estimasi_peserta')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status', 30)->default('baru'); // baru, diproses, selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
