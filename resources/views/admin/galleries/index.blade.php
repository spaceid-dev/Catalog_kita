@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('heading', 'Galeri Produksi')
@section('subheading', 'Atur dokumentasi foto panggung dan acara di section 03 landing page')

@section('content')
    <div class="mb-5 flex justify-end">
        <a href="{{ route('admin.galleries.create') }}"
            class="inline-flex items-center rounded-full bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-500">
            + Tambah Foto Galeri
        </a>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleries as $gallery)
            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
                <div class="relative aspect-[16/10] bg-slate-900">
                    <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}" class="h-full w-full object-cover" />
                    <span class="absolute top-3 left-3 rounded-full bg-slate-950/75 px-2.5 py-1 font-mono text-[10px] font-semibold text-blue-300 backdrop-blur-sm">
                        {{ $gallery->kategori }}
                    </span>
                    @if (count($gallery->semua_gambar_urls) > 1)
                        <span class="absolute bottom-3 left-3 rounded-full bg-slate-950/80 px-2.5 py-1 font-mono text-[10px] font-semibold text-white backdrop-blur-sm">
                            {{ count($gallery->semua_gambar_urls) }} Foto
                        </span>
                    @endif
                    @if ($gallery->is_unggulan)
                        <span class="absolute top-3 right-3 rounded-full bg-amber-400 px-2.5 py-1 font-mono text-[10px] font-bold text-[#1C1D22] shadow-sm">
                            Landing
                        </span>
                    @endif
                </div>
                <div class="p-5">
                    <h3 class="text-sm font-bold text-slate-900">{{ $gallery->judul }}</h3>
                    <p class="mt-1 text-xs text-slate-500">{{ $gallery->lokasi }}@if ($gallery->info_peserta) · {{ $gallery->info_peserta }}@endif</p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $gallery->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $gallery->is_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <div class="inline-flex gap-2">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="rounded-lg border border-slate-200 px-3 py-1 font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600">Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1 font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-10 text-center text-xs text-slate-400">
                Belum ada foto galeri.
            </div>
        @endforelse
    </div>
@endsection
