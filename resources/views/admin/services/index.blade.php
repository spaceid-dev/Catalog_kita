@extends('layouts.admin')

@section('title', 'Kelola Pelayanan')
@section('heading', 'Pelayanan')
@section('subheading', 'Atur kartu layanan yang tampil di section 01 landing page')

@section('content')
    <div class="mb-5 flex justify-end">
        <a href="{{ route('admin.services.create') }}"
            class="inline-flex items-center rounded-full bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-500">
            + Tambah Layanan
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-100 bg-slate-50/60 text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Urutan</th>
                        <th class="px-5 py-3.5 font-semibold">Layanan</th>
                        <th class="px-5 py-3.5 font-semibold">Ikon</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($services as $service)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4 font-mono text-slate-500">{{ $service->urutan }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">{{ $service->judul }}</span>
                                    @if ($service->is_unggulan)
                                        <span class="rounded-full bg-[#060B28] px-2 py-0.5 text-[10px] font-semibold text-blue-300">Unggulan</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 line-clamp-1 text-slate-500">{{ $service->deskripsi }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-700">
                                    <x-service-icon :name="$service->ikon" class="h-4 w-4" />
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $service->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $service->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
