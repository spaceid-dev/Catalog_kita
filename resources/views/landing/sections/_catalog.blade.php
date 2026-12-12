{{-- CATALOG SECTION --}}
<section id="catalog" class="border-y border-slate-200/70 bg-white/80 py-16 sm:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="font-mono text-xs font-semibold tracking-widest text-blue-600 uppercase">02 / Catalog</p>
                <h2 class="mt-2.5 max-w-xl text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    {{ $settings['catalog_judul'] ?? 'Paket Produksi & Sewa Perangkat' }}
                </h2>
                <p class="mt-2.5 max-w-lg text-sm leading-relaxed text-slate-600">
                    {{ $settings['catalog_deskripsi'] ?? '' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-1.5" id="catalog-filters">
                <button type="button" data-filter="all"
                    class="catalog-tab whitespace-nowrap rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition">
                    Semua
                </button>
                <button type="button" data-filter="paket"
                    class="catalog-tab whitespace-nowrap rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                    Paket Event
                </button>
                <button type="button" data-filter="av"
                    class="catalog-tab whitespace-nowrap rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                    Audio & Lighting
                </button>
                <button type="button" data-filter="stage"
                    class="catalog-tab whitespace-nowrap rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                    Stage & LED
                </button>
                <button type="button" data-filter="booth"
                    class="catalog-tab whitespace-nowrap rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                    Booth & Pameran
                </button>
            </div>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3" id="catalog-grid">
            @foreach ($catalogs as $item)
                <article data-category="{{ $item->kategori }}"
                    class="catalog-item group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white transition-[border-color,box-shadow] duration-300 hover:border-blue-200 hover:shadow-lg">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy" decoding="async"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-medium">
                                <span class="text-blue-600">{{ $item->nama_kategori }}</span>
                                <span class="font-mono text-slate-400">{{ $item->kode_sku }}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $item->judul }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $item->deskripsi }}</p>
                            @if ($item->spesifikasi)
                                <p class="mt-3 font-mono text-[11px] text-slate-500">{{ $item->spesifikasi }}</p>
                            @endif
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div>
                                <p class="text-[11px] text-slate-400">Mulai dari</p>
                                <p class="font-mono text-base font-bold tabular-nums text-slate-900">
                                    {{ $item->harga_format }}
                                    @if ($item->satuan_harga)
                                        <span class="text-xs font-normal text-slate-500">{{ $item->satuan_harga }}</span>
                                    @endif
                                </p>
                            </div>
                            <a href="#konsultasi" data-package="{{ $item->judul }} ({{ $item->kode_sku }})"
                                class="select-package inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-600">
                                Pesan →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
