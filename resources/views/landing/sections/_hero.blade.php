{{-- HERO DARK SECTION --}}
@php
    $bentoImageUrl = \App\Models\SiteSetting::assetUrl(
        $settings['bento_gambar'] ?? null,
        'images/bright-pantura-logo.png'
    );
@endphp

<div id="hero-section" class="hero-mesh relative overflow-hidden pt-28 pb-56 text-white sm:pt-32 sm:pb-64">
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:64px_100%]"></div>

    <div id="hero-content" class="relative z-10 mx-auto mt-6 max-w-4xl px-4 text-center sm:mt-8 sm:px-6">
        <div class="hero-item inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs font-medium text-blue-200 backdrop-blur-md">
            <span class="h-2 w-2 rounded-full bg-blue-400"></span>
            {{ $settings['hero_badge'] ?? 'Event Organizer & Produksi Panggung' }}
        </div>

        <h1 class="hero-item mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
            {{ $settings['hero_judul'] ?? '' }}
        </h1>

        <p class="hero-item mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
            {{ $settings['hero_deskripsi'] ?? '' }}
        </p>

        <div class="hero-item mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="#konsultasi"
                class="group inline-flex items-center gap-3 rounded-full bg-blue-600 py-2 pr-2 pl-6 text-sm font-semibold text-white shadow-xl shadow-blue-600/30 transition hover:bg-blue-500">
                <span>{{ $settings['hero_cta'] ?? 'Konsultasi Kebutuhan Acara' }}</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-blue-700 transition-transform group-hover:translate-x-0.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </a>
        </div>
    </div>
</div>

{{-- FLOATING BENTO DASHBOARD SHOWCASE --}}
<section class="relative z-20 mx-auto -mt-44 max-w-6xl px-4 sm:-mt-52 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 items-end gap-5 lg:grid-cols-12">
        {{-- Left Card --}}
        <div class="lg:col-span-3">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-900/5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Cakupan Pekerjaan</span>
                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-blue-700">PRODUKSI</span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-mono text-xl font-bold text-slate-900">{{ $settings['bento_penghematan'] ?? '' }}</span>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ $settings['bento_persen_rab'] ?? '' }}</span>
                </div>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $settings['bento_penghematan_ket'] ?? '' }}</p>

                <div class="mt-4 flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 p-3">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-900">{{ $settings['bento_izin_judul'] ?? '' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $settings['bento_izin_ket'] ?? '' }}</p>
                        </div>
                    </div>
                    <span class="text-slate-400">→</span>
                </div>
            </div>
        </div>

        {{-- Center Main Card --}}
        <div class="lg:col-span-6">
            <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-2xl shadow-slate-900/10">
                <div class="flex items-center justify-between">
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $settings['bento_monitor_badge'] ?? '' }}
                    </span>
                    <span class="font-mono text-xs text-slate-400">{{ $settings['bento_monitor_id'] ?? '' }}</span>
                </div>

                <h2 class="mt-4 text-center text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                    {{ $settings['bento_vendor_count'] ?? '' }}
                </h2>

                <div class="mt-4 flex items-center justify-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-blue-200 bg-blue-50 font-mono text-xs font-bold text-blue-700">
                        {{ $settings['bento_ketepatan'] ?? '' }}
                    </div>
                    <p class="max-w-sm text-xs leading-relaxed text-slate-600">
                        {{ $settings['bento_ketepatan_ket'] ?? '' }}
                    </p>
                </div>

                <div class="relative mt-5 overflow-hidden rounded-2xl bg-slate-900">
                    <img src="{{ $bentoImageUrl }}" alt="Panggung Utama" fetchpriority="high" decoding="async" class="h-52 w-full object-cover opacity-90 sm:h-60" />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <div class="absolute right-3 bottom-3 left-3 flex items-center justify-between rounded-xl border border-white/15 bg-white/95 px-3.5 py-2.5 backdrop-blur-md">
                        <div class="flex items-center gap-2.5">
                            <div class="flex -space-x-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-[10px] font-bold text-white ring-2 ring-white">SD</span>
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-800 text-[10px] font-bold text-white ring-2 ring-white">SM</span>
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white ring-2 ring-white">AV</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">{{ $settings['bento_repeat_judul'] ?? '' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $settings['bento_repeat_ket'] ?? '' }}</p>
                            </div>
                        </div>
                        <span class="hidden rounded-lg bg-blue-50 px-2.5 py-1 font-mono text-xs font-semibold text-blue-700 sm:inline-block">{{ $settings['bento_kapasitas'] ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Card --}}
        <div class="lg:col-span-3">
            <div class="rounded-3xl border border-blue-400/20 bg-gradient-to-b from-[#13235C] to-[#0A1338] p-5 text-white shadow-xl shadow-blue-950/20">
                <div class="flex items-center gap-2 text-xs font-medium text-blue-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    {{ $settings['bento_slot_status'] ?? '' }}
                </div>
                <p class="mt-3 text-[11px] tracking-wider text-blue-300/80 uppercase">Wilayah Operasional</p>
                <div class="mt-1 flex items-baseline gap-2">
                    <span class="font-mono text-xl font-bold text-white">{{ $settings['bento_kota'] ?? '' }}</span>
                </div>
                <p class="mt-1 font-mono text-lg font-extrabold text-blue-300">{{ $settings['bento_harga_mulai'] ?? '' }}</p>
                <p class="mt-2 text-xs leading-relaxed text-blue-100/80">
                    {{ $settings['bento_harga_ket'] ?? '' }}
                </p>

                <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4">
                    <span class="text-xs font-medium text-blue-200">Ajukan Brief Acara</span>
                    <a href="#konsultasi" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-900 transition hover:bg-blue-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
