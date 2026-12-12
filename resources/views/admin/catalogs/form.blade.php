@extends('layouts.admin')

@section('title', $catalog->exists ? 'Edit Item Catalog' : 'Tambah Item Catalog')
@section('heading', $catalog->exists ? 'Edit Item Catalog' : 'Tambah Item Catalog')
@section('subheading', 'Kelola paket produksi, harga estimasi, dan gambar preview')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
        <form action="{{ $catalog->exists ? route('admin.catalogs.update', $catalog) : route('admin.catalogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($catalog->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Kode SKU</label>
                    <input type="text" name="kode_sku" value="{{ old('kode_sku', $catalog->kode_sku) }}" placeholder="CAT-07" required
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm uppercase focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Kategori</label>
                    <select name="kategori" class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white">
                        @foreach (['paket' => 'Paket Event', 'av' => 'Audio & Lighting', 'stage' => 'Stage & LED', 'booth' => 'Booth & Pameran'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('kategori', $catalog->kategori) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Judul Paket / Perangkat</label>
                <input type="text" name="judul" value="{{ old('judul', $catalog->judul) }}" required
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Deskripsi</label>
                <textarea name="deskripsi" rows="3" required
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white">{{ old('deskripsi', $catalog->deskripsi) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Harga Mulai (Rp)</label>
                    <input type="number" name="harga" min="0" value="{{ old('harga', $catalog->harga) }}" required
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Satuan (Opsional)</label>
                    <input type="text" name="satuan_harga" value="{{ old('satuan_harga', $catalog->satuan_harga) }}" placeholder="/m² atau /hari"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Urutan</label>
                    <input type="number" name="urutan" min="0" value="{{ old('urutan', $catalog->urutan) }}"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Ringkasan Spesifikasi (1 baris)</label>
                <input type="text" name="spesifikasi" value="{{ old('spesifikasi', $catalog->spesifikasi) }}" placeholder="200–500 Pax · Full Crew"
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
            </div>

            @if ($catalog->exists && $catalog->gambar_path)
                <div class="flex items-center gap-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                    <img src="{{ $catalog->gambar_url }}" alt="{{ $catalog->judul }}" class="h-16 w-24 shrink-0 rounded-lg object-cover bg-slate-200" />
                    <div class="min-w-0 text-xs">
                        <p class="font-semibold text-slate-700">Foto Etalase Saat Ini</p>
                        @if (str_contains((string) $catalog->gambar_path, 'res.cloudinary.com'))
                            <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700">✓ Tersimpan Permanen di Cloudinary</span>
                        @else
                            <span class="mt-1 inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-semibold text-amber-700">URL / Gambar Bawaan</span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Upload Gambar (Otomatis WebP, maks 4 MB)</label>
                    <input type="file" name="gambar" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Atau URL Gambar</label>
                    <input type="url" name="gambar_url" value="{{ old('gambar_url', str_starts_with((string) $catalog->gambar_path, 'http') ? $catalog->gambar_path : '') }}" placeholder="https://..."
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            <label class="flex items-center gap-2 pt-2 text-xs font-medium text-slate-700">
                <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $catalog->is_aktif ?? true)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                <span>Tampilkan di Landing Page</span>
            </label>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="rounded-full bg-blue-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 hover:bg-blue-500">
                    Simpan Catalog
                </button>
                <a href="{{ route('admin.catalogs.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
