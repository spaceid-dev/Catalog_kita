{{-- CTA & FORM BRIEF SECTION --}}
<section id="konsultasi" class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-3xl bg-[#060B28] p-6 text-white shadow-2xl sm:p-12 lg:grid lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-5">
            <p class="font-mono text-xs font-semibold tracking-widest text-blue-400 uppercase">05 / Mulai Diskusi Brief</p>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
                {{ $settings['konsultasi_judul'] ?? 'Dapatkan Draf Konsep & RAB dalam 24 Jam' }}
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-300">
                {{ $settings['konsultasi_deskripsi'] ?? 'Isi detail singkat rencana acara Anda. Tim produser kami akan menyiapkan rincian kebutuhan teknis dan opsi venue terbaik.' }}
            </p>
            <div class="mt-8 space-y-3 border-t border-white/10 pt-6 text-xs text-slate-300">
                <p>✓ {{ $settings['konsultasi_poin_1'] ?? 'Konsultasi awal & survei lokasi gratis' }}</p>
                <p>✓ {{ $settings['konsultasi_poin_2'] ?? 'Rincian anggaran transparan tanpa biaya tersembunyi' }}</p>
                <p>✓ {{ $settings['konsultasi_poin_3'] ?? 'Jaringan vendor di Jabodetabek, Bandung, Surabaya & Bali' }}</p>
            </div>
        </div>

        <form id="brief-form" action="{{ route('consultations.store') }}" method="POST" class="mt-8 space-y-4 lg:col-span-7 lg:mt-0">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <input type="text" name="nama" placeholder="Nama Anda / Perusahaan"
                    class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
                    required />
                <input type="tel" name="whatsapp" placeholder="Nomor WhatsApp (08xx)"
                    class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
                    required />
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <select name="jenis_acara"
                    class="w-full rounded-xl border border-white/15 bg-[#0F1842] px-4 py-3 text-sm text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
                    <option value="Konferensi / Seminar">Konferensi / Seminar</option>
                    <option value="Product Launch / Pameran">Product Launch / Pameran</option>
                    <option value="Gala Dinner / Awarding">Gala Dinner / Awarding</option>
                    <option value="Konser / Festival Musik">Konser / Festival Musik</option>
                    <option value="Company Outing">Company Outing</option>
                </select>
                <input type="number" name="estimasi_peserta" min="1" placeholder="Estimasi Jumlah Peserta (mis. 300)"
                    class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 font-mono text-sm text-white placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none" />
            </div>
            <textarea id="brief-notes" name="catatan" rows="3" placeholder="Ceritakan tanggal rencana, kota pelaksanaan, atau kebutuhan khusus..."
                class="w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"></textarea>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" id="brief-submit-btn"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition hover:bg-blue-500 sm:w-auto">
                    Kirim Brief & Minta Estimasi RAB →
                </button>
                <p id="brief-success" class="{{ session('konsultasi_sukses') ? '' : 'hidden' }} text-xs font-medium text-emerald-300">
                    ✓ {{ session('konsultasi_sukses') ?? 'Brief terkirim! Tim produser kami akan menghubungi Anda maksimal 1x24 jam.' }}
                </p>
                <p id="brief-error" class="hidden text-xs font-medium text-rose-300"></p>
            </div>
        </form>
    </div>
</section>
