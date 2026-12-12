@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Galeri' : 'Tambah Galeri')
@section('heading', $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')
@section('subheading', 'Upload foto dokumentasi panggung atau acara klien')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
        <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($gallery->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $gallery->kategori) }}" placeholder="Konferensi Korporat" required
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Judul Acara</label>
                    <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" required
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $gallery->lokasi) }}" placeholder="ICE BSD Tangerang" required
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Info Peserta (Opsional)</label>
                    <input type="text" name="info_peserta" value="{{ old('info_peserta', $gallery->info_peserta) }}" placeholder="Opsional, misal: 2.200 Peserta"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Urutan</label>
                    <input type="number" name="urutan" min="0" value="{{ old('urutan', $gallery->urutan) }}"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Catatan Teknis (untuk Modal Lightbox)</label>
                <input type="text" name="catatan_teknis" value="{{ old('catatan_teknis', $gallery->catatan_teknis) }}" placeholder="Main Stage & LED Curved 18m"
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
            </div>

            @if ($gallery->exists && $gallery->gambar_path)
                <div class="flex items-center gap-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                    <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}" class="h-16 w-24 shrink-0 rounded-lg object-cover bg-slate-200" />
                    <div class="min-w-0 text-xs">
                        <p class="font-semibold text-slate-700">Foto Galeri Saat Ini</p>
                        @if (str_contains((string) $gallery->gambar_path, 'res.cloudinary.com'))
                            <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700">✓ Tersimpan Permanen di Cloudinary</span>
                        @else
                            <span class="mt-1 inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-semibold text-amber-700">URL / Gambar Bawaan</span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Foto Utama — 1 dari maks. 4 foto (Otomatis WebP)</label>
                    <input type="file" name="gambar" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Atau URL Foto Utama</label>
                    <input type="url" name="gambar_url" value="{{ old('gambar_url', str_starts_with((string) $gallery->gambar_path, 'http') ? $gallery->gambar_path : '') }}" placeholder="https://..."
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            {{-- Foto Tambahan (Maks 3 lagi, total 4 foto per tema) --}}
            @php
                $existingExtras = (array) ($gallery->gambar_tambahan ?? []);
                $remainingSlots = max(0, 3 - count($existingExtras));
            @endphp
            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold text-slate-800">Foto Tambahan dalam Tema Ini (Opsional, maks. 3 foto lagi)</p>
                        <p class="text-[11px] text-slate-500">Total maksimal 4 foto per tema (1 Foto Utama + 3 Foto Tambahan). Bisa pilih sekaligus.</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 font-mono text-[10px] font-semibold text-blue-700">
                        {{ 1 + count($existingExtras) }} / 4 Foto
                    </span>
                </div>

                @if (count($existingExtras) > 0)
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @foreach ($existingExtras as $idx => $extraPath)
                            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2">
                                <img src="{{ \App\Models\Gallery::resolveUrl($extraPath) }}" alt="Foto tambahan {{ $idx + 2 }}" class="h-24 w-full rounded-lg object-cover bg-slate-100" />
                                <label class="mt-2 flex cursor-pointer items-center gap-1.5 text-[11px] font-semibold text-rose-600">
                                    <input type="checkbox" name="hapus_gambar_tambahan[]" value="{{ $extraPath }}" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500" />
                                    <span>Hapus foto ini</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div>
                    <input type="file" name="gambar_tambahan[]" accept="image/*" multiple data-max-files="{{ max(1, $remainingSlots) }}"
                        class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-slate-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-700" />
                    @if ($remainingSlots === 0)
                        <p class="mt-1.5 text-[11px] text-amber-700">Slot foto tambahan sudah penuh (3/3). Centang "Hapus foto ini" di atas jika ingin mengganti dengan foto baru.</p>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_unggulan" value="1" @checked(old('is_unggulan', $gallery->is_unggulan)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span>Tampilkan di Landing Page (Unggulan, maks. 5)</span>
                </label>
                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $gallery->is_aktif ?? true)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span>Aktif (Tampil di /galeri)</span>
                </label>
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="rounded-full bg-blue-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 hover:bg-blue-500">
                    Simpan Galeri
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
