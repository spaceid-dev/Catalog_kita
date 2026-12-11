@extends('layouts.admin')

@section('title', 'Kelola Catalog')
@section('heading', 'Catalog Paket & Perangkat')
@section('subheading', 'Atur paket produksi dan perangkat sewa di section 02 landing page')

@section('content')
    <div class="mb-5 flex justify-end">
        <a href="{{ route('admin.catalogs.create') }}"
            class="inline-flex items-center rounded-full bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-500">
            + Tambah Item Catalog
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-100 bg-slate-50/60 text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Item</th>
                        <th class="px-5 py-3.5 font-semibold">SKU & Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Harga</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($catalogs as $item)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="h-11 w-16 rounded-lg object-cover bg-slate-100" />
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $item->judul }}</p>
                                        <p class="mt-0.5 font-mono text-[11px] text-slate-400">{{ $item->spesifikasi }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-mono font-semibold text-slate-700">{{ $item->kode_sku }}</span>
                                <p class="text-slate-500">{{ $item->nama_kategori }}</p>
                            </td>
                            <td class="px-5 py-4 font-mono font-bold text-slate-900">
                                {{ $item->harga_format }} <span class="font-normal text-slate-400">{{ $item->satuan_harga }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.catalogs.edit', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600">Edit</a>
                                    <form action="{{ route('admin.catalogs.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item catalog ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data catalog.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
