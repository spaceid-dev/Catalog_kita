@extends('layouts.admin')

@section('title', 'Kelola Mitra')
@section('heading', 'Mitra & Klien')
@section('subheading', 'Atur logo mitra yang berjalan ke kiri dan kanan di section 04 landing page')

@section('content')
    <div class="mb-5 flex justify-end">
        <a href="{{ route('admin.partners.create') }}"
            class="inline-flex items-center rounded-full bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-500">
            + Tambah Mitra
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-100 bg-slate-50/60 text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Mitra</th>
                        <th class="px-5 py-3.5 font-semibold">Baris Marquee</th>
                        <th class="px-5 py-3.5 font-semibold">Urutan</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($partners as $partner)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 text-slate-700">
                                    @if ($partner->logo_url)
                                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->nama }}" class="h-6 w-auto object-contain" />
                                    @else
                                        <x-partner-icon :name="$partner->ikon_svg" class="h-5 w-5 text-slate-500" />
                                    @endif
                                    <span class="font-bold text-slate-900">{{ $partner->nama }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-mono">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $partner->arah_gerak === 'kiri' ? 'bg-blue-50 text-blue-700' : 'bg-indigo-50 text-indigo-700' }}">
                                    {{ $partner->arah_gerak === 'kiri' ? '← Ke Kiri' : 'Ke Kanan →' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-mono text-slate-500">{{ $partner->urutan }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $partner->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $partner->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.partners.edit', $partner) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600">Edit</a>
                                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Hapus mitra ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data mitra.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
