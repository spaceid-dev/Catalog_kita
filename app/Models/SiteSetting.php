<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasUuids;

    protected $table = 'pengaturan_situs';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    public static function allCached(): array
    {
        return Cache::remember('site_settings_map', now()->addMinutes(30), function () {
            return static::pluck('nilai', 'kunci')->toArray();
        });
    }

    public static function assetUrl(?string $path, string $fallback): string
    {
        if (! $path) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }
}
