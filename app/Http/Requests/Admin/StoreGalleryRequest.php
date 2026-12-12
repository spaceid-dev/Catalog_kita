<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori' => ['required', 'string', 'max:80'],
            'judul' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:120'],
            'info_peserta' => ['nullable', 'string', 'max:80'],
            'catatan_teknis' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gambar_tambahan' => ['nullable', 'array', 'max:3'],
            'gambar_tambahan.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_gambar_tambahan' => ['nullable', 'array'],
            'hapus_gambar_tambahan.*' => ['string'],
            'gambar_url' => ['nullable', 'url', 'max:255'],
            'is_unggulan' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
