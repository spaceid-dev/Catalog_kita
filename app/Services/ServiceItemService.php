<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ServiceItemService
{
    public function __construct(
        private readonly LandingService $landingService,
        private readonly ImageUploadService $imageUploadService,
    ) {}

    public function create(array $data, ?UploadedFile $image = null): Service
    {
        $gambarPath = $image
            ? $this->imageUploadService->upload($image, 'layanan')
            : ($data['gambar_url'] ?? null);

        $service = Service::create([
            'judul' => $data['judul'],
            'slug' => $this->generateUniqueSlug($data['judul']),
            'deskripsi' => $data['deskripsi'],
            'deskripsi_lengkap' => $data['deskripsi_lengkap'] ?? null,
            'cakupan_teknis' => $this->parseLines($data['cakupan_teknis_text'] ?? null),
            'tim_terlibat' => $this->parseComma($data['tim_terlibat_text'] ?? null),
            'ikon' => $data['ikon'],
            'label_tautan' => $data['label_tautan'],
            'gambar_path' => $gambarPath,
            'is_unggulan' => (bool) ($data['is_unggulan'] ?? false),
            'is_aktif' => (bool) ($data['is_aktif'] ?? true),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $service;
    }

    public function update(Service $service, array $data, ?UploadedFile $image = null): Service
    {
        $gambarPath = $service->gambar_path;

        if ($image) {
            $this->imageUploadService->deleteIfLocal($service->gambar_path);
            $gambarPath = $this->imageUploadService->upload($image, 'layanan');
        } elseif (! empty($data['gambar_url'])) {
            $this->imageUploadService->deleteIfLocal($service->gambar_path);
            $gambarPath = $data['gambar_url'];
        }

        $service->update([
            'judul' => $data['judul'],
            'slug' => $service->judul !== $data['judul'] || ! $service->slug
                ? $this->generateUniqueSlug($data['judul'], $service->id)
                : $service->slug,
            'deskripsi' => $data['deskripsi'],
            'deskripsi_lengkap' => $data['deskripsi_lengkap'] ?? null,
            'cakupan_teknis' => $this->parseLines($data['cakupan_teknis_text'] ?? null),
            'tim_terlibat' => $this->parseComma($data['tim_terlibat_text'] ?? null),
            'ikon' => $data['ikon'],
            'label_tautan' => $data['label_tautan'],
            'gambar_path' => $gambarPath,
            'is_unggulan' => (bool) ($data['is_unggulan'] ?? false),
            'is_aktif' => (bool) ($data['is_aktif'] ?? false),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $service;
    }

    public function delete(Service $service): void
    {
        $this->imageUploadService->deleteIfLocal($service->gambar_path);
        $service->delete();
        $this->landingService->clearCache();
    }

    private function generateUniqueSlug(string $judul, ?string $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'layanan';
        $slug = $base;
        $counter = 2;

        while (
            Service::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function parseLines(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    private function parseComma(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $text))));
    }
}
