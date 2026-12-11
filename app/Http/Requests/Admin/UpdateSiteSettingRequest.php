<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_nama' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:150'],
            'site_logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'footer_copyright' => ['required', 'string', 'max:150'],
            'footer_banner_judul' => ['required', 'string', 'max:200'],
            'footer_banner_subjudul' => ['required', 'string', 'max:250'],
            'footer_deskripsi' => ['required', 'string', 'max:350'],
            'footer_telepon' => ['required', 'string', 'max:40'],
            'footer_email' => ['required', 'email', 'max:120'],
            'footer_alamat' => ['required', 'string', 'max:150'],

            'hero_badge' => ['required', 'string', 'max:150'],
            'hero_judul' => ['required', 'string', 'max:200'],
            'hero_deskripsi' => ['required', 'string', 'max:500'],
            'hero_cta' => ['required', 'string', 'max:80'],

            'bento_penghematan' => ['required', 'string', 'max:60'],
            'bento_persen_rab' => ['required', 'string', 'max:30'],
            'bento_penghematan_ket' => ['required', 'string', 'max:200'],
            'bento_izin_judul' => ['required', 'string', 'max:80'],
            'bento_izin_ket' => ['required', 'string', 'max:120'],
            'bento_monitor_badge' => ['required', 'string', 'max:80'],
            'bento_monitor_id' => ['required', 'string', 'max:40'],
            'bento_vendor_count' => ['required', 'string', 'max:120'],
            'bento_ketepatan' => ['required', 'string', 'max:20'],
            'bento_ketepatan_ket' => ['required', 'string', 'max:250'],
            'bento_gambar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
            'bento_gambar_url' => ['nullable', 'url', 'max:500'],
            'bento_repeat_judul' => ['required', 'string', 'max:100'],
            'bento_repeat_ket' => ['required', 'string', 'max:120'],
            'bento_kapasitas' => ['required', 'string', 'max:40'],
            'bento_slot_status' => ['required', 'string', 'max:80'],
            'bento_kota' => ['required', 'string', 'max:80'],
            'bento_harga_mulai' => ['required', 'string', 'max:60'],
            'bento_harga_ket' => ['required', 'string', 'max:200'],

            'layanan_judul' => ['required', 'string', 'max:200'],
            'layanan_deskripsi' => ['required', 'string', 'max:400'],
            'catalog_judul' => ['required', 'string', 'max:200'],
            'catalog_deskripsi' => ['required', 'string', 'max:400'],
            'galeri_judul' => ['required', 'string', 'max:200'],
            'galeri_deskripsi' => ['required', 'string', 'max:400'],
            'mitra_judul' => ['required', 'string', 'max:200'],
            'mitra_deskripsi' => ['required', 'string', 'max:400'],

            'konsultasi_judul' => ['required', 'string', 'max:200'],
            'konsultasi_deskripsi' => ['required', 'string', 'max:500'],
            'konsultasi_poin_1' => ['required', 'string', 'max:150'],
            'konsultasi_poin_2' => ['required', 'string', 'max:150'],
            'konsultasi_poin_3' => ['required', 'string', 'max:150'],
        ];
    }
}
