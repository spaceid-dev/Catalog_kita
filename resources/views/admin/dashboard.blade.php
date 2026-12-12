@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('heading', 'Ringkasan')
@section('subheading', 'Dashboard KalaRuang.live')

@section('content')
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">

        {{-- Left & Center Bento Column (8 cols) --}}
        <div class="space-y-5 xl:col-span-8">
            {{-- Greeting & Quick Actions Card --}}
            <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#1C1D22]">
                            Halo, {{ auth()->user()->name ?? 'Admin' }} 👋
                        </h2>
                        <p class="mt-1 text-xs text-stone-500">Kelola layanan, katalog paket, galeri panggung, dan brief acara hari ini.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.catalogs.create') }}"
                            class="rounded-full border border-stone-200 bg-[#F8F7F4] px-4 py-2 text-xs font-semibold text-[#1C1D22] transition hover:bg-[#1C1D22] hover:text-white">
                            + Tambah Catalog
                        </a>
                        <a href="{{ route('admin.galleries.create') }}"
                            class="rounded-full border border-stone-200 bg-[#F8F7F4] px-4 py-2 text-xs font-semibold text-[#1C1D22] transition hover:bg-[#1C1D22] hover:text-white">
                            + Foto Galeri
                        </a>
                    </div>
                </div>

                {{-- Mini Highlight Strip --}}
                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-[#F8F7F4] p-3.5">
                        <p class="text-[11px] font-medium text-stone-500">Brief Baru</p>
                        <p class="mt-1 font-mono text-xl font-extrabold text-[#1C1D22]">{{ $stats['consultations_new'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F7F4] p-3.5">
                        <p class="text-[11px] font-medium text-stone-500">Total Layanan</p>
                        <p class="mt-1 font-mono text-xl font-extrabold text-[#1C1D22]">{{ $stats['services'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F7F4] p-3.5">
                        <p class="text-[11px] font-medium text-stone-500">Item Catalog</p>
                        <p class="mt-1 font-mono text-xl font-extrabold text-[#1C1D22]">{{ $stats['catalogs'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F7F4] p-3.5">
                        <p class="text-[11px] font-medium text-stone-500">Mitra Marquee</p>
                        <p class="mt-1 font-mono text-xl font-extrabold text-[#1C1D22]">{{ $stats['partners'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Middle Bento Row: Featured Gallery + Module Stack --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                {{-- Featured Showcase Card --}}
                <div class="rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)] lg:col-span-7">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#1C1D22]">Highlight Galeri Aktif</h3>
                            <p class="text-xs text-stone-500">{{ $featuredGallery?->judul ?? 'Belum ada galeri aktif' }}</p>
                        </div>
                        <a href="{{ route('admin.galleries.index') }}" class="flex h-9 w-9 items-center justify-center rounded-full border border-stone-200 bg-[#F8F7F4] text-xs text-stone-700 hover:bg-[#1C1D22] hover:text-white transition">↗</a>
                    </div>

                    @if ($featuredGallery)
                        <div class="mt-4 overflow-hidden rounded-2xl bg-stone-900">
                            <img src="{{ $featuredGallery->gambar_url }}" alt="{{ $featuredGallery->judul }}" class="h-44 w-full object-cover" />
                        </div>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="rounded-full bg-[#F8F7F4] px-3 py-1 font-medium text-stone-700">{{ $featuredGallery->lokasi }}</span>
                            @if ($featuredGallery->info_peserta)
                                <span class="rounded-full bg-amber-400/90 px-3 py-1 font-mono text-[11px] font-bold text-[#1C1D22]">{{ $featuredGallery->info_peserta }}</span>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Module Stack Tiles (Mirrors Quest Middle Column) --}}
                <div class="flex flex-col justify-between gap-3 lg:col-span-5">
                    <a href="{{ route('admin.services.index') }}"
                        class="flex items-center justify-between rounded-3xl border border-stone-200/70 bg-white p-4 shadow-[0_4px_24px_rgba(28,29,34,0.03)] transition hover:border-stone-300">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#1C1D22] text-amber-400">
                                @include('admin.partials._nav-icon', ['icon' => 'layers'])
                            </div>
                            <div>
                                <p class="font-mono text-[11px] text-stone-400">{{ $stats['services'] }} aktif</p>
                                <p class="text-sm font-bold text-[#1C1D22]">Pelayanan</p>
                            </div>
                        </div>
                        <span class="text-stone-400">→</span>
                    </a>

                    <a href="{{ route('admin.catalogs.index') }}"
                        class="flex items-center justify-between rounded-3xl border border-stone-200/70 bg-white p-4 shadow-[0_4px_24px_rgba(28,29,34,0.03)] transition hover:border-stone-300">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F8F7F4] text-[#1C1D22]">
                                @include('admin.partials._nav-icon', ['icon' => 'box'])
                            </div>
                            <div>
                                <p class="font-mono text-[11px] text-stone-400">{{ $stats['catalogs'] }} paket</p>
                                <p class="text-sm font-bold text-[#1C1D22]">Catalog</p>
                            </div>
                        </div>
                        <span class="text-stone-400">→</span>
                    </a>

                    <a href="{{ route('admin.partners.index') }}"
                        class="flex items-center justify-between rounded-3xl border border-stone-200/70 bg-white p-4 shadow-[0_4px_24px_rgba(28,29,34,0.03)] transition hover:border-stone-300">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F8F7F4] text-[#1C1D22]">
                                @include('admin.partials._nav-icon', ['icon' => 'users'])
                            </div>
                            <div>
                                <p class="font-mono text-[11px] text-stone-400">{{ $stats['partners'] }} logo</p>
                                <p class="text-sm font-bold text-[#1C1D22]">Mitra Marquee</p>
                            </div>
                        </div>
                        <span class="text-stone-400">→</span>
                    </a>
                </div>
            </div>

            {{-- Bottom 2 Catalog Preview Cards --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                @foreach ($recentCatalogs as $cat)
                    <a href="{{ route('admin.catalogs.edit', $cat) }}"
                        class="flex items-center justify-between gap-4 rounded-3xl border border-stone-200/70 bg-white p-5 shadow-[0_4px_24px_rgba(28,29,34,0.03)] transition hover:border-stone-300">
                        <div class="min-w-0">
                            <span class="rounded-full bg-[#1C1D22] px-2.5 py-0.5 font-mono text-[10px] font-semibold text-white">{{ $cat->kode_sku }}</span>
                            <h4 class="mt-2 truncate text-sm font-bold text-[#1C1D22]">{{ $cat->judul }}</h4>
                            <p class="mt-1 font-mono text-xs font-semibold text-stone-600">{{ $cat->harga_format }}</p>
                        </div>
                        <img src="{{ $cat->gambar_url }}" alt="{{ $cat->judul }}" class="h-16 w-20 shrink-0 rounded-2xl object-cover bg-stone-100" />
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Right Column: Inbox Brief Board (4 cols) --}}
        <div class="xl:col-span-4">
            <div class="flex h-full flex-col justify-between rounded-3xl border border-stone-200/70 bg-white p-6 shadow-[0_4px_24px_rgba(28,29,34,0.03)]">
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-[#1C1D22]">Inbox Brief Acara</h3>
                        <a href="{{ route('admin.consultations.index') }}" class="rounded-full bg-[#F8F7F4] px-3 py-1 text-[11px] font-semibold text-stone-600 hover:bg-[#1C1D22] hover:text-white transition">
                            Semua →
                        </a>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($recentConsultations as $item)
                            <div class="rounded-2xl bg-[#F8F7F4] p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-xs font-bold text-[#1C1D22]">{{ $item->nama }}</h4>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $item->status === 'baru' ? 'bg-amber-400 text-[#1C1D22]' : ($item->status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                                <p class="mt-1.5 line-clamp-2 text-[11px] leading-relaxed text-stone-500">
                                    {{ $item->catatan ?: $item->jenis_acara }}
                                </p>
                                <div class="mt-3 flex items-center justify-between font-mono text-[10px] text-stone-400">
                                    <span>{{ $item->whatsapp }}</span>
                                    <span>{{ $item->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-[#F8F7F4] p-6 text-center text-xs text-stone-400">
                                Belum ada brief masuk.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('admin.settings.edit') }}"
                    class="mt-5 flex items-center justify-between rounded-2xl bg-[#1C1D22] px-4 py-3 text-xs font-semibold text-white transition hover:bg-stone-800">
                    <span>Pengaturan Hero & Bento</span>
                    <span class="text-amber-400">→</span>
                </a>
            </div>
        </div>

    </div>
@endsection
