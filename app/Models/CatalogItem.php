<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CatalogItem extends Model
{
    use HasUuids;

    protected $table = 'katalog';

    protected $fillable = [
        'kode_sku',
        'kategori',
        'nama_kategori',
        'judul',
        'deskripsi',
        'spesifikasi',
        'harga',
        'satuan_harga',
        'gambar_path',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan');
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar_path) {
            return 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80';
        }

        return str_starts_with($this->gambar_path, 'http')
            ? $this->gambar_path
            : asset('storage/' . $this->gambar_path);
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
