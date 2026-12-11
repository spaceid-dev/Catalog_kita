<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('judul');
            $table->string('gambar_path')->nullable()->after('label_tautan');
            $table->text('deskripsi_lengkap')->nullable()->after('deskripsi');
            $table->json('cakupan_teknis')->nullable()->after('deskripsi_lengkap');
            $table->json('tim_terlibat')->nullable()->after('cakupan_teknis');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn(['slug', 'gambar_path', 'deskripsi_lengkap', 'cakupan_teknis', 'tim_terlibat']);
        });
    }
};
