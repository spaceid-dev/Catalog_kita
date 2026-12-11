<?php

namespace App\Services;

use App\Models\CatalogItem;
use Illuminate\Http\UploadedFile;

class CatalogService
{
    private const CATEGORY_LABELS = [
        'paket' => 'Paket Event',
        'av' => 'Audio & Lighting',
        'stage' => 'Stage & LED',
        'booth' => 'Booth & Pameran',
    ];

    public function __construct(
        private readonly ImageUploadService $imageUploadService,
        private readonly LandingService $landingService,
    ) {}

    public function create(array $data, ?UploadedFile $image = null): CatalogItem
    {
        $gambarPath = $image
            ? $this->imageUploadService->upload($image, 'katalog')
            : ($data['gambar_url'] ?? null);

        $item = CatalogItem::create([
            'kode_sku' => strtoupper($data['kode_sku']),
            'kategori' => $data['kategori'],
            'nama_kategori' => self::CATEGORY_LABELS[$data['kategori']] ?? 'Paket Event',
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'spesifikasi' => $data['spesifikasi'] ?? null,
            'harga' => (int) $data['harga'],
            'satuan_harga' => $data['satuan_harga'] ?? null,
            'gambar_path' => $gambarPath,
            'is_aktif' => (bool) ($data['is_aktif'] ?? true),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $item;
    }

    public function update(CatalogItem $catalog, array $data, ?UploadedFile $image = null): CatalogItem
    {
        $gambarPath = $catalog->gambar_path;

        if ($image) {
            $this->imageUploadService->deleteIfLocal($catalog->gambar_path);
            $gambarPath = $this->imageUploadService->upload($image, 'katalog');
        } elseif (! empty($data['gambar_url'])) {
            $this->imageUploadService->deleteIfLocal($catalog->gambar_path);
            $gambarPath = $data['gambar_url'];
        }

        $catalog->update([
            'kode_sku' => strtoupper($data['kode_sku']),
            'kategori' => $data['kategori'],
            'nama_kategori' => self::CATEGORY_LABELS[$data['kategori']] ?? 'Paket Event',
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'spesifikasi' => $data['spesifikasi'] ?? null,
            'harga' => (int) $data['harga'],
            'satuan_harga' => $data['satuan_harga'] ?? null,
            'gambar_path' => $gambarPath,
            'is_aktif' => (bool) ($data['is_aktif'] ?? false),
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->landingService->clearCache();

        return $catalog;
    }

    public function delete(CatalogItem $catalog): void
    {
        $this->imageUploadService->deleteIfLocal($catalog->gambar_path);
        $catalog->delete();
        $this->landingService->clearCache();
    }
}
