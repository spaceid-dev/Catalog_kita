<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class SiteSettingService
{
    public function __construct(
        private readonly LandingService $landingService,
        private readonly ImageUploadService $imageUploadService,
    ) {}

    public function updateBatch(array $settings, ?UploadedFile $logo = null, ?UploadedFile $bentoImage = null): void
    {
        unset($settings['site_logo'], $settings['bento_gambar']);

        if ($logo) {
            $oldLogo = SiteSetting::where('kunci', 'site_logo')->value('nilai');
            if ($oldLogo && ! str_starts_with($oldLogo, 'images/')) {
                $this->imageUploadService->deleteIfLocal($oldLogo);
            }
            $settings['site_logo'] = $this->imageUploadService->upload($logo, 'settings');
        }

        if ($bentoImage) {
            $oldBento = SiteSetting::where('kunci', 'bento_gambar')->value('nilai');
            $this->imageUploadService->deleteIfLocal($oldBento);
            $settings['bento_gambar'] = $this->imageUploadService->upload($bentoImage, 'settings');
        } elseif (! empty($settings['bento_gambar_url'])) {
            $settings['bento_gambar'] = $settings['bento_gambar_url'];
        }
        unset($settings['bento_gambar_url']);

        foreach ($settings as $kunci => $nilai) {
            SiteSetting::updateOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai]
            );
        }

        Cache::forget('site_settings_map');
        $this->landingService->clearCache();
    }
}
