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
        'gambar_tambahan',
        'is_unggulan',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'gambar_tambahan' => 'array',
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
        if ($this->gambar_path) {
            return self::resolveUrl($this->gambar_path);
        }

        $extras = array_values(array_filter((array) ($this->gambar_tambahan ?? [])));
        if (! empty($extras)) {
            return self::resolveUrl($extras[0]);
        }

        return self::resolveUrl(null);
    }

    /**
     * All gallery photo URLs for this event theme (max 4: main photo + up to 3 additional photos).
     *
     * @return array<int, string>
     */
    public function getSemuaGambarUrlsAttribute(): array
    {
        $urls = [];

        if ($this->gambar_path) {
            $urls[] = self::resolveUrl($this->gambar_path);
        }

        foreach ((array) ($this->gambar_tambahan ?? []) as $extraPath) {
            if (is_string($extraPath) && trim($extraPath) !== '') {
                $urls[] = self::resolveUrl($extraPath);
            }
        }

        if (empty($urls)) {
            return [self::resolveUrl(null)];
        }

        return array_slice(array_values(array_unique($urls)), 0, 4);
    }

    public static function resolveUrl(?string $path): string
    {
        if (! $path) {
            return 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80';
        }

        return str_starts_with($path, 'http')
            ? $path
            : asset('storage/' . $path);
    }
}
