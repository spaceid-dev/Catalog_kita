<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasUuids;

    protected $table = 'layanan';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'deskripsi_lengkap',
        'cakupan_teknis',
        'tim_terlibat',
        'ikon',
        'label_tautan',
        'gambar_path',
        'is_unggulan',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'cakupan_teknis' => 'array',
            'tim_terlibat' => 'array',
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
            return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80';
        }

        return str_starts_with($this->gambar_path, 'http')
            ? $this->gambar_path
            : asset('storage/' . $this->gambar_path);
    }
}
