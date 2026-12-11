{{-- LAYANAN SECTION (Clean White Canvas + Symmetrical Grayscale-Side Coverflow ala Referensi) --}}
<section id="layanan" class="relative overflow-hidden border-y border-slate-200/60 bg-white py-20 sm:py-28">
    {{-- Subtle Ambient Glow & Corner Accents --}}
    <div class="pointer-events-none absolute -top-24 -left-24 h-72 w-72 rounded-full bg-blue-50/80 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -bottom-24 h-72 w-72 rounded-full bg-cyan-50/80 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
            {{-- Left Column --}}
            <div class="lg:col-span-5">
                <p class="inline-flex items-center gap-2 font-mono text-[11px] font-semibold tracking-widest text-blue-600 uppercase">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    <span>01 / Layanan Produksi</span>
                </p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl sm:leading-[1.08]">
                    {{ $settings['layanan_judul'] ?? 'Layanan Produksi Acara' }}
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $settings['layanan_deskripsi'] ?? '' }}
                </p>
                <div class="mt-8">
                    <a href="#konsultasi"
                        class="inline-flex items-center rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-500">
                        {{ $settings['hero_cta'] ?? 'Konsultasi Kebutuhan Acara' }}
                    </a>
                </div>
            </div>

            {{-- Right Column: Vertically Centered Coverflow --}}
            <div class="lg:col-span-7">
                <div id="services-coverflow" class="relative overflow-hidden py-4 select-none">
                    <div id="services-stage" class="relative mx-auto h-[380px] w-full sm:h-[400px]">
                        @foreach ($services as $index => $service)
                            <div class="service-slide absolute top-1/2 left-1/2 w-[82%] max-w-[330px] cursor-pointer transition-[transform,opacity,filter] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] sm:w-[345px]"
                                data-index="{{ $index }}">
                                <div class="rounded-3xl border border-slate-200/80 bg-white p-4 shadow-[0_20px_55px_rgba(15,23,42,0.08)]">
                                    {{-- Soft-Tinted Icon Visual Box --}}
                                    <div class="flex h-36 items-center justify-center rounded-2xl bg-gradient-to-b from-blue-50/90 to-slate-50/70">
                                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-blue-600 shadow-[0_0_30px_rgba(37,99,235,0.22)] ring-4 ring-white">
                                            <x-service-icon :name="$service->ikon" class="h-7 w-7" />
                                        </div>
                                    </div>

                                    {{-- Card Content --}}
                                    <div class="px-1.5 pt-4 pb-1">
                                        <p class="font-mono text-[10px] font-semibold tracking-wider text-blue-600 uppercase">
                                            Layanan {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </p>
                                        <h3 class="mt-1 line-clamp-1 text-lg font-extrabold tracking-tight text-slate-900">
                                            {{ $service->judul }}
                                        </h3>
                                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                            {{ $service->deskripsi }}
                                        </p>

                                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                                {{ ! empty($service->tim_terlibat) ? $service->tim_terlibat[0] : 'Tim Produksi' }}
                                            </span>
                                            <a href="{{ route('services.show', $service->slug) }}"
                                                class="inline-flex items-center gap-1 font-mono text-[11px] font-bold tracking-wider text-blue-600 uppercase transition hover:text-blue-700">
                                                <span>{{ $service->label_tautan }}</span>
                                                <span>→</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination Dots --}}
                    <div id="services-dots" class="mt-2 flex items-center justify-center gap-1.5">
                        @foreach ($services as $index => $service)
                            <button type="button" data-dot="{{ $index }}" aria-label="Pilih layanan {{ $index + 1 }}"
                                class="service-dot h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-6 bg-blue-600' : 'w-2 bg-slate-300 hover:bg-slate-400' }}">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
