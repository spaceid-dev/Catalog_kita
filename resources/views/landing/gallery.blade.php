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
    <title>Galeri Produksi — {{ $siteNama }}</title>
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
                <a href="{{ route('landing') }}#layanan" class="transition-colors hover:text-slate-900">Layanan</a>
                <a href="{{ route('landing') }}#catalog" class="transition-colors hover:text-slate-900">Catalog</a>
                <a href="{{ route('gallery.index') }}" class="font-semibold text-blue-600">Galeri</a>
                <a href="{{ route('landing') }}#mitra" class="transition-colors hover:text-slate-900">Mitra</a>
            </nav>

            <a href="{{ route('landing') }}#konsultasi"
                class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition hover:opacity-95">
                <span>Konsultasi</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 pt-28 pb-20 sm:px-6 sm:pt-32 lg:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <a href="{{ route('landing') }}#galeri" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-blue-600">
                    <span>← Kembali ke Beranda</span>
                </a>
                <p class="mt-4 font-mono text-xs font-semibold tracking-widest text-blue-600 uppercase">03 / Semua Dokumentasi</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    {{ $settings['galeri_judul'] ?? 'Dokumentasi Produksi Acara' }}
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                    {{ $settings['galeri_deskripsi'] ?? '' }}
                </p>
            </div>

            {{-- Category Filter Pills --}}
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('gallery.index') }}"
                    class="whitespace-nowrap rounded-full px-4 py-2 text-xs font-semibold transition {{ ! $activeCategory ? 'bg-blue-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-300 hover:text-blue-600' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('gallery.index', ['kategori' => $cat]) }}"
                        class="whitespace-nowrap rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === $cat ? 'bg-blue-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-300 hover:text-blue-600' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Responsive Gallery Grid --}}
        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $gallery)
                @php
                    $allPhotos = $gallery->semua_gambar_urls;
                    $photoCount = count($allPhotos);
                @endphp
                <button type="button"
                    onclick="openGalleryModal(this)"
                    data-src="{{ $gallery->gambar_url }}"
                    data-images='@json($allPhotos)'
                    data-index="0"
                    data-title="{{ $gallery->judul }}"
                    data-meta="{{ collect([$gallery->lokasi, $gallery->info_peserta, $gallery->catatan_teknis])->filter()->implode(' • ') }}"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white text-left shadow-xs transition-[border-color,box-shadow] duration-300 hover:border-blue-200 hover:shadow-lg">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}" loading="lazy" decoding="async"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        @if ($photoCount > 1)
                            <span class="absolute top-3 left-3 rounded-full bg-slate-950/75 px-2.5 py-1 font-mono text-[10px] font-semibold text-white backdrop-blur-md">
                                {{ $photoCount }} Foto
                            </span>
                        @endif
                        <span class="absolute right-3 bottom-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-slate-900 shadow-sm backdrop-blur-md transition group-hover:bg-blue-600 group-hover:text-white">
                            {{ $photoCount > 1 ? 'Lihat ' . $photoCount . ' Foto ↗' : 'Perbesar ↗' }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-5">
                        <div>
                            <span class="font-mono text-[11px] font-semibold tracking-wider text-blue-600 uppercase">
                                {{ $gallery->kategori }}
                            </span>
                            <h2 class="mt-1.5 text-base font-bold text-slate-900">{{ $gallery->judul }}</h2>
                            @if ($gallery->catatan_teknis)
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $gallery->catatan_teknis }}</p>
                            @endif
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 font-mono text-[11px] text-slate-500">
                            <span>{{ $gallery->lokasi }}</span>
                            @if ($gallery->info_peserta)
                                <span>{{ $gallery->info_peserta }}</span>
                            @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                    Belum ada dokumentasi untuk kategori ini.
                </div>
            @endforelse
        </div>

        @if ($galleries->hasPages())
            <div class="mt-10">
                {{ $galleries->links() }}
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

    {{-- GALLERY LIGHTBOX MODAL --}}
    <div id="gallery-modal"
        class="pointer-events-none invisible fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 opacity-0 backdrop-blur-sm transition-[opacity,visibility] duration-300 ease-out"
        onclick="if(event.target === this) closeGalleryModal()">
        <div id="gallery-modal-box"
            class="relative w-full max-w-3xl translate-y-4 scale-95 overflow-hidden rounded-3xl border border-white/10 bg-[#060B28] text-white opacity-0 shadow-2xl transition-[opacity,transform] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]">
            <button type="button" onclick="closeGalleryModal()" aria-label="Tutup galeri"
                class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-slate-900/80 text-white transition hover:bg-blue-600">
                ✕
            </button>
            <div class="relative bg-slate-950">
                <img id="gallery-modal-img" src="" alt="" class="max-h-[65vh] w-full object-contain sm:object-cover" />
                <button type="button" id="gallery-modal-prev" onclick="stepGalleryModal(-1)" aria-label="Foto sebelumnya"
                    class="hidden absolute top-1/2 left-3 z-10 h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/80 text-lg text-white transition hover:bg-blue-600">
                    ‹
                </button>
                <button type="button" id="gallery-modal-next" onclick="stepGalleryModal(1)" aria-label="Foto berikutnya"
                    class="hidden absolute top-1/2 right-3 z-10 h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/80 text-lg text-white transition hover:bg-blue-600">
                    ›
                </button>
                <span id="gallery-modal-counter"
                    class="hidden absolute bottom-3 left-3 rounded-full bg-slate-950/80 px-3 py-1 font-mono text-[11px] font-semibold text-white backdrop-blur-sm">
                    1 / 1
                </span>
            </div>
            <div class="p-5 sm:p-6">
                <h3 id="gallery-modal-title" class="text-lg font-bold text-white"></h3>
                <p id="gallery-modal-meta" class="mt-1 text-xs text-slate-300"></p>
                <div id="gallery-modal-thumbs" class="mt-4 hidden grid-cols-4 gap-2"></div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('gallery-modal');
        const modalBox = document.getElementById('gallery-modal-box');
        const modalImg = document.getElementById('gallery-modal-img');
        const modalTitle = document.getElementById('gallery-modal-title');
        const modalMeta = document.getElementById('gallery-modal-meta');
        const modalPrev = document.getElementById('gallery-modal-prev');
        const modalNext = document.getElementById('gallery-modal-next');
        const modalCounter = document.getElementById('gallery-modal-counter');
        const modalThumbs = document.getElementById('gallery-modal-thumbs');
        let modalImages = [];
        let modalIndex = 0;

        function renderGalleryModalSlide() {
            if (!modalImages.length) return;
            modalImg.src = modalImages[modalIndex];
            const hasMulti = modalImages.length > 1;
            [modalPrev, modalNext].forEach((btn) => {
                if (!btn) return;
                btn.classList.toggle('hidden', !hasMulti);
                btn.classList.toggle('flex', hasMulti);
            });
            if (modalCounter) {
                modalCounter.classList.toggle('hidden', !hasMulti);
                modalCounter.textContent = `${modalIndex + 1} / ${modalImages.length}`;
            }
            if (modalThumbs) {
                modalThumbs.classList.toggle('hidden', !hasMulti);
                modalThumbs.classList.toggle('grid', hasMulti);
                if (hasMulti) {
                    modalThumbs.innerHTML = modalImages.map((url, idx) => `
                        <button type="button" onclick="goGalleryModalSlide(${idx})"
                            class="overflow-hidden rounded-xl border-2 transition ${idx === modalIndex ? 'border-blue-400 opacity-100' : 'border-white/10 opacity-60 hover:opacity-100'}">
                            <img src="${url}" alt="Foto ${idx + 1}" class="aspect-[16/10] w-full object-cover" />
                        </button>
                    `).join('');
                } else {
                    modalThumbs.innerHTML = '';
                }
            }
        }

        function goGalleryModalSlide(idx) {
            if (!modalImages.length) return;
            modalIndex = (idx + modalImages.length) % modalImages.length;
            renderGalleryModalSlide();
        }

        function stepGalleryModal(dir) {
            goGalleryModalSlide(modalIndex + dir);
        }

        function openGalleryModal(el) {
            try {
                const parsed = JSON.parse(el.getAttribute('data-images') || '[]');
                modalImages = Array.isArray(parsed) && parsed.length ? parsed : [el.getAttribute('data-src')];
            } catch {
                modalImages = [el.getAttribute('data-src')];
            }
            modalIndex = Math.max(0, Math.min(parseInt(el.getAttribute('data-index') || '0', 10) || 0, modalImages.length - 1));
            modalImg.alt = el.getAttribute('data-title') || '';
            modalTitle.textContent = el.getAttribute('data-title') || '';
            modalMeta.textContent = el.getAttribute('data-meta') || '';
            renderGalleryModalSlide();
            modal.classList.remove('pointer-events-none', 'invisible', 'opacity-0');
            modal.classList.add('pointer-events-auto', 'visible', 'opacity-100');
            if (modalBox) {
                modalBox.classList.remove('translate-y-4', 'scale-95', 'opacity-0');
                modalBox.classList.add('translate-y-0', 'scale-100', 'opacity-100');
            }
        }

        function closeGalleryModal() {
            modal.classList.add('pointer-events-none', 'invisible', 'opacity-0');
            modal.classList.remove('pointer-events-auto', 'visible', 'opacity-100');
            if (modalBox) {
                modalBox.classList.add('translate-y-4', 'scale-95', 'opacity-0');
                modalBox.classList.remove('translate-y-0', 'scale-100', 'opacity-100');
            }
        }

        document.addEventListener('keydown', (e) => {
            if (modal.classList.contains('invisible')) return;
            if (e.key === 'Escape') closeGalleryModal();
            if (e.key === 'ArrowLeft') stepGalleryModal(-1);
            if (e.key === 'ArrowRight') stepGalleryModal(1);
        });
    </script>
</body>

</html>
