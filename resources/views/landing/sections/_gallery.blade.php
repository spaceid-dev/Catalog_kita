{{-- GALERI SECTION (Clean White Sticky Stacked Cards ala lincah.id) --}}
<section id="galeri" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="font-mono text-xs font-semibold tracking-widest text-blue-600 uppercase">03 / Galeri Produksi</p>
            <h2 class="mt-2.5 max-w-xl text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                {{ $settings['galeri_judul'] ?? 'Dokumentasi Panggung & Momen Terbaik' }}
            </h2>
        </div>
        <p class="max-w-md text-sm leading-relaxed text-slate-600">
            {{ $settings['galeri_deskripsi'] ?? '' }}
        </p>
    </div>

    @php
        $topBands = [
            'from-blue-600 to-cyan-500',
            'from-indigo-600 to-blue-600',
            'from-sky-500 to-blue-600',
            'from-blue-700 to-indigo-600',
            'from-cyan-500 to-blue-600',
        ];
    @endphp

    <div id="gallery-stack" class="mt-10 space-y-8 md:mt-12 md:space-y-12">
        @foreach ($galleries as $index => $gallery)
            @php
                $bandGradient = $topBands[$index % count($topBands)];
            @endphp
            <div class="gallery-stack-card sticky" style="--stack-index: {{ $index }}; z-index: {{ 10 + $index }};">
                <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-[0_20px_50px_rgba(15,23,42,0.08)] md:min-h-[400px]">
                    {{-- Vibrant Top Band (Visible when stacked like lincah.id) --}}
                    <div class="flex h-6 w-full items-center justify-between bg-gradient-to-r px-5 sm:px-6 {{ $bandGradient }}">
                        <span class="font-mono text-[10px] font-semibold tracking-widest text-white/90 uppercase">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} · {{ $gallery->kategori }}
                        </span>
                        <span class="font-mono text-[10px] text-white/80">{{ $gallery->lokasi }}</span>
                    </div>

                    <div class="grid grid-cols-1 items-center gap-4 p-4 sm:gap-8 sm:p-8 lg:grid-cols-12 lg:p-10">
                        @php
                            $allPhotos = $gallery->semua_gambar_urls;
                            $photoCount = count($allPhotos);
                            $metaText = collect([$gallery->lokasi, $gallery->info_peserta, $gallery->catatan_teknis])->filter()->implode(' • ');
                        @endphp
                        {{-- Photo --}}
                        <div class="lg:col-span-7">
                            <button type="button"
                                onclick="openGalleryModal(this)"
                                data-src="{{ $gallery->gambar_url }}"
                                data-images='@json($allPhotos)'
                                data-index="0"
                                data-title="{{ $gallery->judul }}"
                                data-meta="{{ $metaText }}"
                                class="group relative block w-full overflow-hidden rounded-2xl bg-slate-100 text-left shadow-sm">
                                <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}" loading="lazy" decoding="async"
                                    class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                @if ($photoCount > 1)
                                    <span class="absolute top-3 left-3 rounded-full bg-slate-950/75 px-3 py-1 font-mono text-[11px] font-semibold text-white backdrop-blur-md">
                                        {{ $photoCount }} Foto
                                    </span>
                                @endif
                                <span class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-[11px] font-semibold text-slate-900 shadow-md backdrop-blur-md transition group-hover:bg-blue-600 group-hover:text-white">
                                    <span>{{ $photoCount > 1 ? 'Lihat ' . $photoCount . ' Foto' : 'Perbesar' }}</span>
                                    <span>↗</span>
                                </span>
                            </button>

                            @if ($photoCount > 1)
                                <div class="mt-2.5 grid grid-cols-4 gap-2">
                                    @foreach ($allPhotos as $photoIdx => $photoUrl)
                                        <button type="button"
                                            onclick="openGalleryModal(this)"
                                            data-src="{{ $photoUrl }}"
                                            data-images='@json($allPhotos)'
                                            data-index="{{ $photoIdx }}"
                                            data-title="{{ $gallery->judul }}"
                                            data-meta="{{ $metaText }}"
                                            class="group overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <img src="{{ $photoUrl }}" alt="{{ $gallery->judul }} {{ $photoIdx + 1 }}" loading="lazy" decoding="async"
                                                class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-105" />
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="lg:col-span-5">
                            <span class="hidden rounded-full bg-blue-50 px-3.5 py-1 font-mono text-[11px] font-semibold tracking-wider text-blue-700 uppercase sm:inline-block">
                                {{ $gallery->kategori }}
                            </span>

                            <h3 class="text-xl font-extrabold tracking-tight text-slate-900 sm:mt-4 sm:text-3xl">
                                {{ $gallery->judul }}
                            </h3>

                            <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:mt-3 sm:text-sm">
                                {{ $gallery->catatan_teknis ?: 'Produksi panggung, tata suara, dan manajemen acara penuh oleh tim Bright Pantura.' }}
                            </p>

                            <div class="mt-3.5 flex flex-wrap gap-2 sm:mt-5">
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-medium text-slate-700 sm:text-xs">
                                    📍 {{ $gallery->lokasi }}
                                </span>
                                @if ($gallery->info_peserta)
                                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 font-mono text-[11px] font-medium text-slate-700 sm:text-xs">
                                        {{ $gallery->info_peserta }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-4 sm:mt-7">
                                <button type="button"
                                    onclick="openGalleryModal(this)"
                                    data-src="{{ $gallery->gambar_url }}"
                                    data-images='@json($allPhotos)'
                                    data-index="0"
                                    data-title="{{ $gallery->judul }}"
                                    data-meta="{{ $metaText }}"
                                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-500">
                                    <span>{{ $photoCount > 1 ? 'Lihat Semua Foto (' . $photoCount . ')' : 'Lihat Detail Foto' }}</span>
                                    <span>↗</span>
                                </button>
                                <a href="#konsultasi" class="text-xs font-semibold text-slate-600 underline-offset-4 transition hover:text-blue-600 hover:underline">
                                    Buat Acara Serupa →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('gallery.index') }}"
            class="group inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-7 py-3.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:border-blue-300 hover:bg-blue-600 hover:text-white hover:shadow-md">
            <span>Lihat Semua Dokumentasi</span>
            <span class="transition-transform group-hover:translate-x-1">→</span>
        </a>
    </div>
</section>
