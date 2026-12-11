{{-- OVERLAPPING DARK CONSULTATION BRIEF CARD + CLEAN MULTI-COLUMN FOOTER --}}
@php
    $siteLogoUrl = \App\Models\SiteSetting::assetUrl($settings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
    $siteNama = $settings['site_nama'] ?? 'Bright Pantura';
@endphp

<footer class="bg-white pt-1">
    {{-- Overlapping Royal Blue Consultation Brief Card --}}
    <section id="konsultasi" class="mx-auto -mt-24 max-w-6xl px-4 sm:-mt-32 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#3B6AF6] to-[#2955E0] p-6 text-white shadow-[0_24px_60px_rgba(41,85,224,0.28)] sm:p-12 lg:grid lg:grid-cols-12 lg:gap-10">
            <div class="pointer-events-none absolute -top-12 -left-12 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -right-12 -bottom-12 h-56 w-56 rounded-full bg-cyan-300/20 blur-2xl"></div>

            <div class="relative z-10 lg:col-span-5">
                <p class="font-mono text-xs font-semibold tracking-widest text-blue-100 uppercase">05 / Mulai Diskusi Brief</p>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                    {{ $settings['konsultasi_judul'] ?? 'Kirim Rencana Acara Anda' }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-blue-100/90">
                    {{ $settings['konsultasi_deskripsi'] ?? 'Sampaikan jenis acara, perkiraan jumlah peserta, dan lokasi. Tim kami akan membalas dengan draf kebutuhan teknis.' }}
                </p>
                <div class="mt-8 space-y-3 border-t border-white/20 pt-6 text-xs text-blue-50">
                    <p>✓ {{ $settings['konsultasi_poin_1'] ?? 'Konsultasi awal & survei lokasi gratis' }}</p>
                    <p>✓ {{ $settings['konsultasi_poin_2'] ?? 'Rincian anggaran transparan tanpa biaya tersembunyi' }}</p>
                    <p>✓ {{ $settings['konsultasi_poin_3'] ?? 'Jaringan vendor di Jabodetabek, Bandung, Surabaya & Bali' }}</p>
                </div>
            </div>

            <form id="brief-form" action="{{ route('consultations.store') }}" method="POST" class="relative z-10 mt-8 space-y-4 lg:col-span-7 lg:mt-0">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <input type="text" name="nama" placeholder="Nama Anda / Perusahaan"
                        class="w-full rounded-xl border border-white/25 bg-white/15 px-4 py-3 text-sm text-white placeholder:text-blue-100/80 focus:border-white focus:ring-2 focus:ring-white/30 focus:outline-none"
                        required />
                    <input type="tel" name="whatsapp" placeholder="Nomor WhatsApp (08xx)"
                        class="w-full rounded-xl border border-white/25 bg-white/15 px-4 py-3 text-sm text-white placeholder:text-blue-100/80 focus:border-white focus:ring-2 focus:ring-white/30 focus:outline-none"
                        required />
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <select name="jenis_acara"
                        class="w-full rounded-xl border border-white/25 bg-[#2955E0] px-4 py-3 text-sm text-white focus:border-white focus:ring-2 focus:ring-white/30 focus:outline-none">
                        <option value="Konferensi / Seminar">Konferensi / Seminar</option>
                        <option value="Product Launch / Pameran">Product Launch / Pameran</option>
                        <option value="Gala Dinner / Awarding">Gala Dinner / Awarding</option>
                        <option value="Konser / Festival Musik">Konser / Festival Musik</option>
                        <option value="Company Outing">Company Outing</option>
                    </select>
                    <input type="number" name="estimasi_peserta" min="1" placeholder="Estimasi Jumlah Peserta (mis. 300)"
                        class="w-full rounded-xl border border-white/25 bg-white/15 px-4 py-3 font-mono text-sm text-white placeholder:text-blue-100/80 focus:border-white focus:ring-2 focus:ring-white/30 focus:outline-none" />
                </div>
                <textarea id="brief-notes" name="catatan" rows="3" placeholder="Ceritakan tanggal rencana, kota pelaksanaan, atau kebutuhan khusus..."
                    class="w-full rounded-xl border border-white/25 bg-white/15 px-4 py-3 text-sm text-white placeholder:text-blue-100/80 focus:border-white focus:ring-2 focus:ring-white/30 focus:outline-none"></textarea>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" id="brief-submit-btn"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-[#2955E0] shadow-lg transition hover:bg-blue-50 sm:w-auto">
                        Kirim Brief & Minta Estimasi RAB →
                    </button>
                    <p id="brief-success" class="{{ session('konsultasi_sukses') ? '' : 'hidden' }} text-xs font-medium text-emerald-200">
                        ✓ {{ session('konsultasi_sukses') ?? 'Brief terkirim! Tim produser kami akan menghubungi Anda maksimal 1x24 jam.' }}
                    </p>
                    <p id="brief-error" class="hidden text-xs font-medium text-rose-200"></p>
                </div>
            </form>
        </div>
    </section>

    {{-- Footer Columns --}}
    <div class="mx-auto max-w-6xl px-4 pt-16 pb-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            {{-- Brand & Description --}}
            <div class="md:col-span-4">
                <a href="#" class="inline-block">
                    <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-9 w-auto object-contain" />
                </a>
                <p class="mt-4 max-w-xs text-xs leading-relaxed text-slate-500">
                    {{ $settings['footer_deskripsi'] ?? '' }}
                </p>

                <div class="mt-5 flex items-center gap-2.5">
                    <a href="#konsultasi" aria-label="Instagram" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white transition hover:bg-blue-600">IG</a>
                    <a href="#konsultasi" aria-label="YouTube" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white transition hover:bg-blue-600">YT</a>
                    <a href="#konsultasi" aria-label="LinkedIn" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white transition hover:bg-blue-600">IN</a>
                    <a href="#konsultasi" aria-label="WhatsApp" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white transition hover:bg-blue-600">WA</a>
                </div>
            </div>

            {{-- Links Columns --}}
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 md:col-span-5">
                <div>
                    <h4 class="text-xs font-bold text-slate-900">Perusahaan</h4>
                    <ul class="mt-4 space-y-2.5 text-xs text-slate-500">
                        <li><a href="#" class="transition hover:text-blue-600">Beranda</a></li>
                        <li><a href="#layanan" class="transition hover:text-blue-600">Layanan Kami</a></li>
                        <li><a href="#galeri" class="transition hover:text-blue-600">Galeri Acara</a></li>
                        <li><a href="#mitra" class="transition hover:text-blue-600">Mitra & Klien</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-900">Produksi</h4>
                    <ul class="mt-4 space-y-2.5 text-xs text-slate-500">
                        <li><a href="#catalog" class="transition hover:text-blue-600">Paket Event</a></li>
                        <li><a href="#catalog" class="transition hover:text-blue-600">Audio & Lighting</a></li>
                        <li><a href="#catalog" class="transition hover:text-blue-600">Stage & LED</a></li>
                        <li><a href="#catalog" class="transition hover:text-blue-600">Booth Pameran</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-900">Layanan</h4>
                    <ul class="mt-4 space-y-2.5 text-xs text-slate-500">
                        <li><a href="#konsultasi" class="transition hover:text-blue-600">Minta Estimasi RAB</a></li>
                        <li><a href="#konsultasi" class="transition hover:text-blue-600">Survei Lokasi</a></li>
                        <li><a href="#konsultasi" class="transition hover:text-blue-600">Jadwal Produksi</a></li>
                    </ul>
                </div>
            </div>

            {{-- Contact Us --}}
            <div class="md:col-span-3">
                <h4 class="text-xs font-bold text-slate-900">Hubungi Kami</h4>
                <ul class="mt-4 space-y-3 text-xs text-slate-600">
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
                        </span>
                        <span class="font-mono">{{ $settings['footer_telepon'] ?? '' }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
                        </span>
                        <span>{{ $settings['footer_email'] ?? '' }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z"/></svg>
                        </span>
                        <span>{{ $settings['footer_alamat'] ?? '' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-100 pt-6 text-xs text-slate-400 sm:flex-row">
            <p>{{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' ' . $siteNama }}</p>
            <div class="flex items-center gap-5">
                <a href="#layanan" class="transition hover:text-slate-700">Kebijakan Privasi</a>
                <a href="#catalog" class="transition hover:text-slate-700">Syarat & Ketentuan</a>
                <a href="#konsultasi" class="transition hover:text-slate-700">Kontak</a>
            </div>
        </div>
    </div>
</footer>
