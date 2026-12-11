{{-- FIXED FLOATING FROSTED GLASS NAVBAR --}}
@php
    $siteLogoUrl = \App\Models\SiteSetting::assetUrl($settings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
    $siteNama = $settings['site_nama'] ?? 'Bright Pantura';
@endphp

<header id="main-navbar" class="fixed inset-x-0 top-4 z-50 mx-auto max-w-6xl px-4 transition-all duration-300 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between rounded-2xl border border-white/60 bg-white/75 px-4 py-2 shadow-[0_8px_30px_rgb(15,23,42,0.08)] backdrop-blur-xl transition-all duration-300 sm:px-5">
        {{-- Brand Logo --}}
        <a href="#" class="flex items-center">
            <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-8 w-auto object-contain sm:h-9" />
        </a>

        {{-- Center Nav Links --}}
        <nav class="hidden items-center gap-7 text-[13px] font-medium text-slate-600 md:flex">
            <a href="#" data-nav="top" class="nav-link font-semibold text-blue-600 transition-colors hover:text-blue-600">Beranda</a>
            <a href="#layanan" data-nav="layanan" class="nav-link transition-colors hover:text-slate-900">Layanan</a>
            <a href="#catalog" data-nav="catalog" class="nav-link transition-colors hover:text-slate-900">Catalog</a>
            <a href="#galeri" data-nav="galeri" class="nav-link transition-colors hover:text-slate-900">Galeri</a>
            <a href="#mitra" data-nav="mitra" class="nav-link transition-colors hover:text-slate-900">Mitra</a>
        </nav>

        {{-- Right Action & Mobile Toggle --}}
        <div class="flex items-center gap-2.5">
            <a href="#konsultasi"
                class="hidden items-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:opacity-95 sm:inline-flex">
                <span>Konsultasi</span>
                <span aria-hidden="true">→</span>
            </a>

            <button type="button" id="mobile-menu-btn" aria-label="Buka menu" aria-expanded="false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900/5 text-slate-700 transition hover:bg-slate-900/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 md:hidden">
                <svg id="menu-icon-open" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg id="menu-icon-close" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Nav Drawer --}}
    <div id="mobile-menu"
        class="pointer-events-none invisible mt-2 origin-top -translate-y-2 scale-[0.97] rounded-2xl border border-white/60 bg-white/85 p-3 opacity-0 shadow-xl backdrop-blur-xl transition-[opacity,transform,visibility] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] md:hidden">
        <nav class="flex flex-col gap-1 text-sm font-medium text-slate-700">
            <a href="#" class="mobile-nav-link rounded-xl px-3.5 py-2.5 transition hover:bg-blue-50 hover:text-blue-600">Beranda</a>
            <a href="#layanan" class="mobile-nav-link rounded-xl px-3.5 py-2.5 transition hover:bg-blue-50 hover:text-blue-600">Layanan</a>
            <a href="#catalog" class="mobile-nav-link rounded-xl px-3.5 py-2.5 transition hover:bg-blue-50 hover:text-blue-600">Catalog</a>
            <a href="#galeri" class="mobile-nav-link rounded-xl px-3.5 py-2.5 transition hover:bg-blue-50 hover:text-blue-600">Galeri</a>
            <a href="#mitra" class="mobile-nav-link rounded-xl px-3.5 py-2.5 transition hover:bg-blue-50 hover:text-blue-600">Mitra</a>
            <div class="mt-2 border-t border-slate-200/70 pt-2.5">
                <a href="#konsultasi" class="mobile-nav-link inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-3 py-2.5 text-xs font-semibold text-white">Konsultasi →</a>
            </div>
        </nav>
    </div>
</header>
