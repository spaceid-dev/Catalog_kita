<?php

namespace App\Services;

use App\Models\Partner;
use Illuminate\Http\UploadedFile;

class PartnerService
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService,
        private readonly LandingService $landingService,
    ) {}

    public function create(array $data, ?UploadedFile $logo = null): Partner
    {
        $logoPath = $logo ? $this->imageUploadService->upload($logo, 'mitra') : null;

        $partner = Partner::create([
            'nama' => $data['nama'],
            'arah_gerak' => $data['arah_gerak'],
            'ikon_svg' => $data['ikon_svg'],
            'logo_path' => $logoPath,
            'is_aktif' => (bool) ($data['is_aktif'] ?? true),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $partner;
    }

    public function update(Partner $partner, array $data, ?UploadedFile $logo = null): Partner
    {
        $logoPath = $partner->logo_path;

        if ($logo) {
            $this->imageUploadService->deleteIfLocal($partner->logo_path);
            $logoPath = $this->imageUploadService->upload($logo, 'mitra');
        }

        $partner->update([
            'nama' => $data['nama'],
            'arah_gerak' => $data['arah_gerak'],
            'ikon_svg' => $data['ikon_svg'],
            'logo_path' => $logoPath,
            'is_aktif' => (bool) ($data['is_aktif'] ?? false),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $partner;
    }

    public function delete(Partner $partner): void
    {
        $this->imageUploadService->deleteIfLocal($partner->logo_path);
        $partner->delete();
        $this->landingService->clearCache();
    }
}
