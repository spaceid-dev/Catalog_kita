<?php

namespace App\Services;

use App\Models\CatalogItem;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class LandingService
{
    private const CACHE_KEY = 'landing_page_data';

    public function getLandingData(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function () {
            $partners = Partner::aktif()->get();

            $featuredGalleries = Gallery::aktif()->where('is_unggulan', true)->take(5)->get();
            if ($featuredGalleries->isEmpty()) {
                $featuredGalleries = Gallery::aktif()->take(5)->get();
            }

            return [
                'services' => Service::aktif()->get(),
                'catalogs' => CatalogItem::aktif()->get(),
                'galleries' => $featuredGalleries,
                'totalGalleries' => Gallery::aktif()->count(),
                'partnersLeft' => $partners->where('arah_gerak', 'kiri')->values(),
                'partnersRight' => $partners->where('arah_gerak', 'kanan')->values(),
                'settings' => SiteSetting::pluck('nilai', 'kunci')->toArray(),
            ];
        });
    }

    public function getGalleryPageData(?string $category = null): array
    {
        $categories = Gallery::where('is_aktif', true)
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $query = Gallery::aktif();
        if ($category) {
            $query->where('kategori', $category);
        }

        return [
            'galleries' => $query->paginate(12)->withQueryString(),
            'categories' => $categories,
            'activeCategory' => $category,
            'settings' => SiteSetting::allCached(),
        ];
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
