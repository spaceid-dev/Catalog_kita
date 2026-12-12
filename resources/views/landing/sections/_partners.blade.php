{{-- MITRA SECTION (Minimal Logo Marquee Kiri & Kanan) --}}
<section id="mitra" class="overflow-hidden border-t border-slate-200/70 pt-16 pb-36 sm:pt-20 sm:pb-44">
    <div class="mx-auto max-w-6xl px-4 text-center sm:px-6 lg:px-8">
        <p class="font-mono text-xs font-semibold tracking-widest text-blue-600 uppercase">04 / Mitra & Klien</p>
        <h2 class="mx-auto mt-2.5 max-w-2xl text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            {{ $settings['mitra_judul'] ?? 'Dipercaya Perusahaan, Instansi & Jaringan Vendor Nasional' }}
        </h2>
        <p class="mx-auto mt-2.5 max-w-xl text-sm leading-relaxed text-slate-600">
            {{ $settings['mitra_deskripsi'] ?? '' }}
        </p>
    </div>

    <div class="relative mx-auto mt-10 max-w-6xl space-y-6">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-[#F4F6FB] to-transparent sm:w-28"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-[#F4F6FB] to-transparent sm:w-28"></div>

        @if ($partnersLeft->isNotEmpty())
            <div class="marquee-row flex overflow-hidden">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="animate-marquee-left flex shrink-0 items-center gap-10 pr-10 text-slate-400" {{ $copy === 1 ? 'aria-hidden=true' : '' }}>
                        @foreach ($partnersLeft as $partner)
                            <div class="flex items-center gap-2.5 px-2 transition-colors hover:text-slate-900">
                                @if ($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->nama }}" loading="lazy" decoding="async" class="h-6 w-auto object-contain grayscale transition hover:grayscale-0" />
                                @else
                                    <x-partner-icon :name="$partner->ikon_svg" />
                                @endif
                                <span class="font-sans text-lg font-bold tracking-tight">{{ $partner->nama }}</span>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        @endif

        @if ($partnersRight->isNotEmpty())
            <div class="marquee-row flex overflow-hidden">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="animate-marquee-right flex shrink-0 items-center gap-10 pr-10 text-slate-400" {{ $copy === 1 ? 'aria-hidden=true' : '' }}>
                        @foreach ($partnersRight as $partner)
                            <div class="flex items-center gap-2.5 px-2 transition-colors hover:text-slate-900">
                                @if ($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->nama }}" loading="lazy" decoding="async" class="h-6 w-auto object-contain grayscale transition hover:grayscale-0" />
                                @else
                                    <x-partner-icon :name="$partner->ikon_svg" />
                                @endif
                                <span class="font-sans text-lg font-bold tracking-tight">{{ $partner->nama }}</span>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        @endif
    </div>
</section>
