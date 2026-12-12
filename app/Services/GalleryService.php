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

    /**
     * @param  array<int, UploadedFile>  $extraImages
     */
    public function create(array $data, ?UploadedFile $image = null, array $extraImages = []): Gallery
    {
        $gambarPath = $image
            ? $this->imageUploadService->upload($image, 'galeri')
            : ($data['gambar_url'] ?? null);

        $extraPaths = [];
        foreach (array_slice(array_filter($extraImages), 0, 3) as $extraFile) {
            if ($extraFile instanceof UploadedFile) {
                $extraPaths[] = $this->imageUploadService->upload($extraFile, 'galeri');
            }
        }

        // If main photo wasn't uploaded, promote the first extra photo to main photo so no fake placeholder appears
        if (! $gambarPath && ! empty($extraPaths)) {
            $gambarPath = array_shift($extraPaths);
        }

        $gallery = Gallery::create([
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'lokasi' => $data['lokasi'],
            'info_peserta' => filled($data['info_peserta'] ?? null) ? trim($data['info_peserta']) : null,
            'catatan_teknis' => $data['catatan_teknis'] ?? null,
            'gambar_path' => $gambarPath,
            'gambar_tambahan' => $extraPaths,
            'is_unggulan' => (bool) ($data['is_unggulan'] ?? false),
            'is_aktif' => (bool) ($data['is_aktif'] ?? true),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $gallery;
    }

    /**
     * @param  array<int, UploadedFile>  $extraImages
     */
    public function update(Gallery $gallery, array $data, ?UploadedFile $image = null, array $extraImages = []): Gallery
    {
        $gambarPath = $gallery->gambar_path;

        if ($image) {
            $this->imageUploadService->deleteIfLocal($gallery->gambar_path);
            $gambarPath = $this->imageUploadService->upload($image, 'galeri');
        } elseif (! empty($data['gambar_url'])) {
            $this->imageUploadService->deleteIfLocal($gallery->gambar_path);
            $gambarPath = $data['gambar_url'];
        }

        $toRemove = (array) ($data['hapus_gambar_tambahan'] ?? []);
        $existingExtras = [];
        foreach ((array) ($gallery->gambar_tambahan ?? []) as $existingPath) {
            if (in_array($existingPath, $toRemove, true)) {
                $this->imageUploadService->deleteIfLocal($existingPath);
                continue;
            }
            $existingExtras[] = $existingPath;
        }

        $remainingSlots = max(0, 3 - count($existingExtras));
        foreach (array_slice(array_filter($extraImages), 0, $remainingSlots) as $extraFile) {
            if ($extraFile instanceof UploadedFile) {
                $existingExtras[] = $this->imageUploadService->upload($extraFile, 'galeri');
            }
        }

        // If main photo is empty, promote first extra photo to main photo
        if (! $gambarPath && ! empty($existingExtras)) {
            $gambarPath = array_shift($existingExtras);
        }

        $gallery->update([
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'lokasi' => $data['lokasi'],
            'info_peserta' => filled($data['info_peserta'] ?? null) ? trim($data['info_peserta']) : null,
            'catatan_teknis' => $data['catatan_teknis'] ?? null,
            'gambar_path' => $gambarPath,
            'gambar_tambahan' => array_slice(array_values($existingExtras), 0, 3),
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
        foreach ((array) ($gallery->gambar_tambahan ?? []) as $extraPath) {
            $this->imageUploadService->deleteIfLocal($extraPath);
        }
        $gallery->delete();
        $this->landingService->clearCache();
    }
}
