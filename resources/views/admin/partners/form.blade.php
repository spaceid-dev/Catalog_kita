@extends('layouts.admin')

@section('title', $partner->exists ? 'Edit Mitra' : 'Tambah Mitra')
@section('heading', $partner->exists ? 'Edit Mitra' : 'Tambah Mitra')
@section('subheading', 'Atur nama brand, logo atau ikon SVG, dan arah marquee')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
        <form action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($partner->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700">Nama Perusahaan / Vendor</label>
                <input type="text" name="nama" value="{{ old('nama', $partner->nama) }}" required
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Arah Gerak Marquee</label>
                    <select name="arah_gerak" class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white">
                        <option value="kiri" @selected(old('arah_gerak', $partner->arah_gerak) === 'kiri')>Baris 1 (Ke Kiri)</option>
                        <option value="kanan" @selected(old('arah_gerak', $partner->arah_gerak) === 'kanan')>Baris 2 (Ke Kanan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Ikon SVG Bawaan</label>
                    <select name="ikon_svg" class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white">
                        @foreach (['layers', 'target', 'grid', 'plane', 'flag', 'triangle', 'plus', 'wave', 'bulb', 'screen', 'star', 'globe'] as $ikon)
                            <option value="{{ $ikon }}" @selected(old('ikon_svg', $partner->ikon_svg) === $ikon)>{{ ucfirst($ikon) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Urutan</label>
                    <input type="number" name="urutan" min="0" value="{{ old('urutan', $partner->urutan) }}"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            @if ($partner->exists && $partner->logo_path)
                <div class="flex items-center gap-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->nama }}" class="h-12 w-24 shrink-0 rounded-lg object-contain bg-white p-1.5 border border-slate-200" />
                    <div class="min-w-0 text-xs">
                        <p class="font-semibold text-slate-700">Logo Mitra Saat Ini</p>
                        @if (str_contains((string) $partner->logo_path, 'res.cloudinary.com'))
                            <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700">✓ Tersimpan Permanen di Cloudinary</span>
                        @else
                            <span class="mt-1 inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-semibold text-amber-700">Logo Lokal</span>
                        @endif
                    </div>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700">Upload Logo Custom (Opsional, PNG/SVG/WebP, maks 2 MB)</label>
                <input type="file" name="logo" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100" />
            </div>

            <label class="flex items-center gap-2 pt-2 text-xs font-medium text-slate-700">
                <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $partner->is_aktif ?? true)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                <span>Tampilkan di Landing Page</span>
            </label>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="rounded-full bg-blue-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 hover:bg-blue-500">
                    Simpan Mitra
                </button>
                <a href="{{ route('admin.partners.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
