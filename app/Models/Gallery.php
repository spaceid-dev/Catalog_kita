<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasUuids;

    protected $table = 'galeri';

    protected $fillable = [
        'kategori',
        'judul',
        'lokasi',
        'info_peserta',
        'catatan_teknis',
        'gambar_path',
        'is_unggulan',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'is_unggulan' => 'boolean',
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
            return 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80';
        }

        return str_starts_with($this->gambar_path, 'http')
            ? $this->gambar_path
            : asset('storage/' . $this->gambar_path);
    }
}
