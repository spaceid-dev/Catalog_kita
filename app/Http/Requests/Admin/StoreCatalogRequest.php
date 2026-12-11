<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $catalogId = $this->route('catalog')?->id;

        return [
            'kode_sku' => [
                'required',
                'string',
                'max:30',
                Rule::unique('katalog', 'kode_sku')->ignore($catalogId),
            ],
            'kategori' => ['required', 'string', 'in:paket,av,stage,booth'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'spesifikasi' => ['nullable', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'satuan_harga' => ['nullable', 'string', 'max:30'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_url' => ['nullable', 'url', 'max:255'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
