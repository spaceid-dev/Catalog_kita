<?php

namespace App\Services;

use App\Models\Gallery;
use Illuminate\Http\UploadedFile;

class GalleryService
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService,
        private readonly LandingService $landingService,
    ) {}

    public function create(array $data, ?UploadedFile $image = null): Gallery
    {
        $gambarPath = $image
            ? $this->imageUploadService->upload($image, 'galeri')
            : ($data['gambar_url'] ?? null);

        $gallery = Gallery::create([
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'lokasi' => $data['lokasi'],
            'info_peserta' => filled($data['info_peserta'] ?? null) ? trim($data['info_peserta']) : null,
            'catatan_teknis' => $data['catatan_teknis'] ?? null,
            'gambar_path' => $gambarPath,
            'is_unggulan' => (bool) ($data['is_unggulan'] ?? false),
            'is_aktif' => (bool) ($data['is_aktif'] ?? true),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $gallery;
    }

    public function update(Gallery $gallery, array $data, ?UploadedFile $image = null): Gallery
    {
        $gambarPath = $gallery->gambar_path;

        if ($image) {
            $this->imageUploadService->deleteIfLocal($gallery->gambar_path);
            $gambarPath = $this->imageUploadService->upload($image, 'galeri');
        } elseif (! empty($data['gambar_url'])) {
            $this->imageUploadService->deleteIfLocal($gallery->gambar_path);
            $gambarPath = $data['gambar_url'];
        }

        $gallery->update([
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'lokasi' => $data['lokasi'],
            'info_peserta' => filled($data['info_peserta'] ?? null) ? trim($data['info_peserta']) : null,
            'catatan_teknis' => $data['catatan_teknis'] ?? null,
            'gambar_path' => $gambarPath,
            'is_unggulan' => (bool) ($data['is_unggulan'] ?? false),
            'is_aktif' => (bool) ($data['is_aktif'] ?? false),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $gallery;
    }

    public function delete(Gallery $gallery): void
    {
        $this->imageUploadService->deleteIfLocal($gallery->gambar_path);
        $gallery->delete();
        $this->landingService->clearCache();
    }
}
