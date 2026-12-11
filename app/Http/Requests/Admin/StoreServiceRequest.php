<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:500'],
            'deskripsi_lengkap' => ['nullable', 'string', 'max:3000'],
            'cakupan_teknis_text' => ['nullable', 'string', 'max:2000'],
            'tim_terlibat_text' => ['nullable', 'string', 'max:500'],
            'ikon' => ['required', 'string', 'in:presentation,rocket,trophy,music,users,video,building,shield'],
            'label_tautan' => ['required', 'string', 'max:60'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'gambar_url' => ['nullable', 'url', 'max:255'],
            'is_unggulan' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
