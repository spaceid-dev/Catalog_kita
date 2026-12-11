@extends('layouts.admin')

@section('title', 'Inbox Brief Konsultasi')
@section('heading', 'Inbox Brief Konsultasi')
@section('subheading', 'Daftar permintaan konsep & estimasi RAB dari pengunjung landing page')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-100 bg-slate-50/60 text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Klien</th>
                        <th class="px-5 py-3.5 font-semibold">Acara & Catatan</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($consultations as $item)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4 align-top">
                                <p class="font-bold text-slate-900">{{ $item->nama }}</p>
                                <p class="mt-0.5 font-mono text-slate-600">{{ $item->whatsapp }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ $item->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <span class="font-semibold text-blue-700">{{ $item->jenis_acara }}</span>
                                @if ($item->estimasi_peserta)
                                    <span class="ml-2 font-mono text-slate-500">· {{ number_format($item->estimasi_peserta) }} Pax</span>
                                @endif
                                <p class="mt-1 max-w-md text-slate-600">{{ $item->catatan ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <form action="{{ route('admin.consultations.status', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        class="rounded-full border-slate-200 bg-slate-50 py-1 pr-7 pl-3 font-mono text-[11px] font-semibold text-slate-700 focus:border-blue-500">
                                        @foreach (['baru' => 'BARU', 'diproses' => 'DIPROSES', 'selesai' => 'SELESAI'] as $key => $label)
                                            <option value="{{ $key }}" @selected($item->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right align-top">
                                <form action="{{ route('admin.consultations.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus brief ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada brief konsultasi yang masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($consultations->hasPages())
            <div class="border-t border-slate-100 px-5 py-3">
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
@endsection
