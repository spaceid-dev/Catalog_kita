@extends('layouts.admin')

@section('title', 'Pengaturan Situs & Logo')
@section('heading', 'Pengaturan Situs')
@section('subheading', 'Atur logo, identitas brand, hero, bento, dan teks section')

@section('content')
    @php
        $logoUrl = \App\Models\SiteSetting::assetUrl($settings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
        $bentoImgUrl = \App\Models\SiteSetting::assetUrl($settings['bento_gambar'] ?? null, 'images/bright-pantura-logo.png');
    @endphp

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Identitas & Logo --}}
        <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
            <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">01 / Identitas & Logo Brand</h2>
            <div class="mt-4 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <div class="flex flex-col items-center justify-center rounded-2xl border border-stone-200/70 bg-[#F8F7F4] p-5 lg:col-span-4">
                    <img src="{{ $logoUrl }}" alt="Preview Logo" class="h-14 w-auto object-contain" />
                    <label class="mt-4 cursor-pointer rounded-full bg-[#1C1D22] px-4 py-2 text-xs font-semibold text-white hover:bg-stone-800">
                        <span>Ganti Logo</span>
                        <input type="file" name="site_logo" accept="image/*" class="hidden" />
                    </label>
                    <p class="mt-2 text-[11px] text-stone-400">PNG / SVG / WEBP (Maks 2MB)</p>
                </div>

                <div class="space-y-4 lg:col-span-8">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Nama Brand</label>
                            <input type="text" name="site_nama" value="{{ old('site_nama', $settings['site_nama'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Tagline</label>
                            <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Teks Copyright Footer</label>
                        <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Telepon / WhatsApp Footer</label>
                            <input type="text" name="footer_telepon" value="{{ old('footer_telepon', $settings['footer_telepon'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Email Footer</label>
                            <input type="email" name="footer_email" value="{{ old('footer_email', $settings['footer_email'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Kota / Alamat Footer</label>
                            <input type="text" name="footer_alamat" value="{{ old('footer_alamat', $settings['footer_alamat'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Judul Banner Biru Footer</label>
                            <input type="text" name="footer_banner_judul" value="{{ old('footer_banner_judul', $settings['footer_banner_judul'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700">Subjudul Banner Biru Footer</label>
                            <input type="text" name="footer_banner_subjudul" value="{{ old('footer_banner_subjudul', $settings['footer_banner_subjudul'] ?? '') }}" required
                                class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Deskripsi Singkat Footer</label>
                        <input type="text" name="footer_deskripsi" value="{{ old('footer_deskripsi', $settings['footer_deskripsi'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Hero Section --}}
        <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
            <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">02 / Bagian Hero</h2>
            <div class="mt-4 space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Badge Atas</label>
                        <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Teks Tombol CTA</label>
                        <input type="text" name="hero_cta" value="{{ old('hero_cta', $settings['hero_cta'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Judul Utama (Headline)</label>
                    <input type="text" name="hero_judul" value="{{ old('hero_judul', $settings['hero_judul'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Deskripsi Hero</label>
                    <textarea name="hero_deskripsi" rows="2" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white">{{ old('hero_deskripsi', $settings['hero_deskripsi'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Bento Showcase --}}
        <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
            <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">03 / Kartu Bento Showcase</h2>
            <div class="mt-4 space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Nilai Penghematan</label>
                        <input type="text" name="bento_penghematan" value="{{ old('bento_penghematan', $settings['bento_penghematan'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Badge Persen RAB</label>
                        <input type="text" name="bento_persen_rab" value="{{ old('bento_persen_rab', $settings['bento_persen_rab'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Keterangan Penghematan</label>
                        <input type="text" name="bento_penghematan_ket" value="{{ old('bento_penghematan_ket', $settings['bento_penghematan_ket'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Judul Izin & Venue</label>
                        <input type="text" name="bento_izin_judul" value="{{ old('bento_izin_judul', $settings['bento_izin_judul'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Keterangan Izin & Venue</label>
                        <input type="text" name="bento_izin_ket" value="{{ old('bento_izin_ket', $settings['bento_izin_ket'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Badge Monitor</label>
                        <input type="text" name="bento_monitor_badge" value="{{ old('bento_monitor_badge', $settings['bento_monitor_badge'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">ID Monitor</label>
                        <input type="text" name="bento_monitor_id" value="{{ old('bento_monitor_id', $settings['bento_monitor_id'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Ketepatan Rundown</label>
                        <input type="text" name="bento_ketepatan" value="{{ old('bento_ketepatan', $settings['bento_ketepatan'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Kapasitas Badge</label>
                        <input type="text" name="bento_kapasitas" value="{{ old('bento_kapasitas', $settings['bento_kapasitas'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Judul Kartu Tengah</label>
                        <input type="text" name="bento_vendor_count" value="{{ old('bento_vendor_count', $settings['bento_vendor_count'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Keterangan Ketepatan</label>
                        <input type="text" name="bento_ketepatan_ket" value="{{ old('bento_ketepatan_ket', $settings['bento_ketepatan_ket'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Judul Repeat Order</label>
                        <input type="text" name="bento_repeat_judul" value="{{ old('bento_repeat_judul', $settings['bento_repeat_judul'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Keterangan Repeat Order</label>
                        <input type="text" name="bento_repeat_ket" value="{{ old('bento_repeat_ket', $settings['bento_repeat_ket'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Upload Gambar Bento Tengah</label>
                        <input type="file" name="bento_gambar" accept="image/*" class="mt-1.5 block w-full text-xs text-stone-500 file:mr-3 file:rounded-full file:border-0 file:bg-[#1C1D22] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Atau URL Gambar Bento</label>
                        <input type="url" name="bento_gambar_url" value="{{ old('bento_gambar_url', str_starts_with((string) ($settings['bento_gambar'] ?? ''), 'http') ? $settings['bento_gambar'] : '') }}"
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Status Slot</label>
                        <input type="text" name="bento_slot_status" value="{{ old('bento_slot_status', $settings['bento_slot_status'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Jangkauan Kota</label>
                        <input type="text" name="bento_kota" value="{{ old('bento_kota', $settings['bento_kota'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Harga Mulai</label>
                        <input type="text" name="bento_harga_mulai" value="{{ old('bento_harga_mulai', $settings['bento_harga_mulai'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 font-mono text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Keterangan Harga</label>
                        <input type="text" name="bento_harga_ket" value="{{ old('bento_harga_ket', $settings['bento_harga_ket'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Judul Section 01-04 --}}
        <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
            <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">04 / Judul & Deskripsi Section</h2>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Judul Pelayanan</label>
                    <input type="text" name="layanan_judul" value="{{ old('layanan_judul', $settings['layanan_judul'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Deskripsi Pelayanan</label>
                    <input type="text" name="layanan_deskripsi" value="{{ old('layanan_deskripsi', $settings['layanan_deskripsi'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Judul Catalog</label>
                    <input type="text" name="catalog_judul" value="{{ old('catalog_judul', $settings['catalog_judul'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Deskripsi Catalog</label>
                    <input type="text" name="catalog_deskripsi" value="{{ old('catalog_deskripsi', $settings['catalog_deskripsi'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Judul Galeri</label>
                    <input type="text" name="galeri_judul" value="{{ old('galeri_judul', $settings['galeri_judul'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Deskripsi Galeri</label>
                    <input type="text" name="galeri_deskripsi" value="{{ old('galeri_deskripsi', $settings['galeri_deskripsi'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Judul Mitra</label>
                    <input type="text" name="mitra_judul" value="{{ old('mitra_judul', $settings['mitra_judul'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700">Deskripsi Mitra</label>
                    <input type="text" name="mitra_deskripsi" value="{{ old('mitra_deskripsi', $settings['mitra_deskripsi'] ?? '') }}" required
                        class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                </div>
            </div>
        </div>

        {{-- Section Konsultasi --}}
        <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
            <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">05 / Section Konsultasi</h2>
            <div class="mt-4 space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Judul Konsultasi</label>
                        <input type="text" name="konsultasi_judul" value="{{ old('konsultasi_judul', $settings['konsultasi_judul'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Deskripsi Konsultasi</label>
                        <input type="text" name="konsultasi_deskripsi" value="{{ old('konsultasi_deskripsi', $settings['konsultasi_deskripsi'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Poin Keunggulan 1</label>
                        <input type="text" name="konsultasi_poin_1" value="{{ old('konsultasi_poin_1', $settings['konsultasi_poin_1'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Poin Keunggulan 2</label>
                        <input type="text" name="konsultasi_poin_2" value="{{ old('konsultasi_poin_2', $settings['konsultasi_poin_2'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700">Poin Keunggulan 3</label>
                        <input type="text" name="konsultasi_poin_3" value="{{ old('konsultasi_poin_3', $settings['konsultasi_poin_3'] ?? '') }}" required
                            class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-full bg-[#1C1D22] px-8 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-stone-800">
                Simpan Semua Pengaturan
            </button>
        </div>
    </form>

    {{-- Akun Admin & Ganti Kata Sandi --}}
    <form action="{{ route('admin.account.update') }}" method="POST" class="mt-8 rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
        @csrf
        @method('PUT')

        <h2 class="font-mono text-xs font-semibold tracking-wider text-stone-400 uppercase">06 / Akun Admin & Ganti Kata Sandi</h2>
        <p class="mt-1 text-xs text-stone-500">Ubah username/email login atau kata sandi admin. Wajib isi kata sandi saat ini untuk keamanan.</p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-stone-700">Nama Tampilan Admin</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                    class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700">Username / Email Login</label>
                <input type="text" name="email" value="{{ old('email', auth()->user()->email) }}" required
                    class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold text-stone-700">Kata Sandi Saat Ini *</label>
                <input type="password" name="current_password" autocomplete="current-password" required
                    class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="new_password" autocomplete="new-password" placeholder="Kosongkan jika tidak diganti"
                    class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700">Ulangi Kata Sandi Baru</label>
                <input type="password" name="new_password_confirmation" autocomplete="new-password" placeholder="Ketik ulang kata sandi baru"
                    class="mt-1.5 w-full rounded-xl border-stone-200 bg-[#F8F7F4] px-4 py-2.5 text-sm focus:border-[#1C1D22] focus:bg-white" />
            </div>
        </div>

        <div class="mt-5 flex justify-end">
            <button type="submit" class="rounded-full bg-amber-400 px-7 py-2.5 text-xs font-bold text-[#1C1D22] shadow-sm transition hover:bg-amber-300">
                Simpan Akun & Kata Sandi
            </button>
        </div>
    </form>
@endsection
