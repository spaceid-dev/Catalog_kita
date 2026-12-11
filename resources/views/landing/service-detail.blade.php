@php
    $siteLogoUrl = \App\Models\SiteSetting::assetUrl($settings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
    $siteNama = $settings['site_nama'] ?? 'Bright Pantura';
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-pt-28">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $service->judul }} — {{ $siteNama }}</title>
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}" />
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-x-clip bg-[#F4F6FB] font-sans text-slate-900 antialiased selection:bg-blue-600 selection:text-white">
    {{-- FIXED FLOATING FROSTED GLASS NAVBAR --}}
    <header class="fixed inset-x-0 top-4 z-50 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between rounded-2xl border border-white/60 bg-white/75 px-4 py-2 shadow-[0_8px_30px_rgb(15,23,42,0.08)] backdrop-blur-xl sm:px-5">
            <a href="{{ route('landing') }}" class="flex items-center">
                <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-8 w-auto object-contain sm:h-9" />
            </a>

            <nav class="hidden items-center gap-7 text-[13px] font-medium text-slate-600 md:flex">
                <a href="{{ route('landing') }}" class="transition-colors hover:text-slate-900">Beranda</a>
                <a href="{{ route('landing') }}#layanan" class="font-semibold text-blue-600">Layanan</a>
                <a href="{{ route('landing') }}#catalog" class="transition-colors hover:text-slate-900">Catalog</a>
                <a href="{{ route('gallery.index') }}" class="transition-colors hover:text-slate-900">Galeri</a>
                <a href="{{ route('landing') }}#mitra" class="transition-colors hover:text-slate-900">Mitra</a>
            </nav>

            <a href="{{ route('landing', ['layanan' => $service->judul]) }}#konsultasi"
                class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:opacity-95">
                <span>Konsultasi</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 pt-28 pb-20 sm:px-6 sm:pt-32 lg:px-8">
        {{-- Breadcrumb & Header --}}
        <div>
            <a href="{{ route('landing') }}#layanan" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-blue-600">
                <span>← Kembali ke Layanan</span>
            </a>

            <div class="mt-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-md shadow-blue-600/25">
                    <x-service-icon :name="$service->ikon" class="h-5 w-5" />
                </div>
                <div>
                    <p class="font-mono text-[11px] font-semibold tracking-widest text-blue-600 uppercase">Detail Layanan</p>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        {{ $service->judul }}
                    </h1>
                </div>
            </div>
        </div>

        {{-- Main Detail Layout --}}
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left Column: Banner + Full Description + Technical Scope --}}
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xs">
                    <img src="{{ $service->gambar_url }}" alt="{{ $service->judul }}"
                        class="aspect-[16/9] w-full object-cover" />
                    <div class="p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-slate-900">Gambaran Layanan</h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                            {{ $service->deskripsi_lengkap ?: $service->deskripsi }}
                        </p>
                    </div>
                </div>

                @if (! empty($service->cakupan_teknis))
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs sm:p-8">
                        <h2 class="text-lg font-bold text-slate-900">Cakupan Pekerjaan & Teknis</h2>
                        <ul class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            @foreach ($service->cakupan_teknis as $poin)
                                <li class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-[#F4F6FB]/70 p-4 text-xs leading-relaxed text-slate-700 sm:text-sm">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-600 text-[11px] font-bold text-white">✓</span>
                                    <span>{{ $poin }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Right Column: Crew Involved + CTA Card --}}
            <div class="space-y-6 lg:col-span-4">
                @if (! empty($service->tim_terlibat))
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <h2 class="font-mono text-xs font-semibold tracking-wider text-slate-400 uppercase">Tim & Kru Terlibat</h2>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($service->tim_terlibat as $kru)
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700">
                                    {{ $kru }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rounded-3xl bg-gradient-to-br from-[#3B6AF6] to-[#2955E0] p-6 text-white shadow-xl shadow-blue-600/20 sm:p-7">
                    <p class="font-mono text-[11px] font-semibold tracking-wider text-blue-100 uppercase">Diskusi Kebutuhan</p>
                    <h3 class="mt-2 text-xl font-extrabold tracking-tight">Butuh layanan {{ $service->judul }}?</h3>
                    <p class="mt-2 text-xs leading-relaxed text-blue-100/90">
                        Sampaikan lokasi venue, tanggal pelaksanaan, dan perkiraan jumlah peserta untuk mendapatkan rincian kebutuhan teknis tertulis.
                    </p>
                    <a href="{{ route('landing', ['layanan' => $service->judul]) }}#konsultasi"
                        class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-5 py-3 text-xs font-bold text-[#2955E0] shadow-md transition hover:bg-blue-50">
                        <span>Konsultasi Layanan Ini</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Other Services --}}
        @if ($otherServices->isNotEmpty())
            <div class="mt-16 border-t border-slate-200/80 pt-12">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-slate-900">Layanan Lainnya</h2>
                    <a href="{{ route('landing') }}#layanan" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua →</a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($otherServices as $other)
                        <a href="{{ route('services.show', $other->slug) }}"
                            class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-blue-200 hover:shadow-md">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700 group-hover:border-blue-200 group-hover:bg-blue-50 group-hover:text-blue-600">
                                <x-service-icon :name="$other->ikon" class="h-4 w-4" />
                            </div>
                            <h3 class="mt-4 text-sm font-bold text-slate-900">{{ $other->judul }}</h3>
                            <p class="mt-1.5 line-clamp-2 text-xs text-slate-500">{{ $other->deskripsi }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    {{-- Minimal Footer --}}
    <footer class="border-t border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-7 w-auto object-contain" />
            </a>
            <p>{{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' ' . $siteNama }}</p>
        </div>
    </footer>
</body>

</html>
