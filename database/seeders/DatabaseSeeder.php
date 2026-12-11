<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\Consultation;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kalaruang.live'],
            [
                'name' => 'Admin Bright Pantura',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $settings = [
            'site_nama' => 'Bright Pantura',
            'site_tagline' => 'Event Organizer & Stage Production',
            'site_logo' => 'images/bright-pantura-logo.png',
            'footer_copyright' => '© 2026 Bright Pantura. Seluruh hak cipta dilindungi.',
            'footer_banner_judul' => 'Dapatkan Katalog Terbaru & Penawaran Spesial Acara Anda',
            'footer_banner_subjudul' => 'Masukkan email atau nomor WhatsApp Anda untuk menerima deck PDF & estimasi paket terbaru.',
            'footer_deskripsi' => 'Partner produksi acara, tata panggung, audio visual, dan pameran terpercaya untuk korporat maupun festival di Indonesia.',
            'footer_telepon' => '+62 812-3456-7890',
            'footer_email' => 'halo@brightpantura.id',
            'footer_alamat' => 'Jakarta · Semarang · Surabaya · Bali',

            'hero_badge' => 'Event Organizer & Produksi Panggung',
            'hero_judul' => 'Produksi Panggung, Audio Visual, dan Manajemen Acara dalam Satu Tim',
            'hero_deskripsi' => 'Bright Pantura menangani konstruksi panggung, LED videotron, tata suara, pencahayaan, booth pameran, dan koordinasi teknis lapangan dari persiapan hingga acara selesai.',
            'hero_cta' => 'Konsultasi Kebutuhan Acara',

            'bento_penghematan' => 'RAB & Teknis',
            'bento_persen_rab' => 'TERTULIS',
            'bento_penghematan_ket' => 'Rincian komponen panggung, audio, pencahayaan, dan kru disusun tertulis sebelum produksi berjalan.',
            'bento_izin_judul' => 'Survei & Perizinan',
            'bento_izin_ket' => 'Koordinasi teknis lokasi sebelum hari-H',
            'bento_monitor_badge' => 'Lingkup Layanan',
            'bento_monitor_id' => 'BRIGHT PANTURA',
            'bento_vendor_count' => 'Panggung, Audio, Lighting, LED & Booth Pameran',
            'bento_ketepatan' => 'AV',
            'bento_ketepatan_ket' => 'Tim produksi menangani gambar kerja, loading perangkat, soundcheck, hingga pengaturan rundown di lokasi.',
            'bento_gambar' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
            'bento_repeat_judul' => 'Kru Teknis Lapangan',
            'bento_repeat_ket' => 'Show Director, Stage Manager & Operator AV',
            'bento_kapasitas' => 'Indoor & Outdoor',
            'bento_slot_status' => 'Jadwal Produksi Dibuka',
            'bento_kota' => 'Jawa & Bali',
            'bento_harga_mulai' => 'Sesuai Spesifikasi',
            'bento_harga_ket' => 'Ukuran panggung, daya listrik, dan perangkat disesuaikan dengan kondisi venue serta jumlah tamu.',

            'layanan_judul' => 'Layanan Produksi Acara',
            'layanan_deskripsi' => 'Setiap bagian teknis dikerjakan oleh tim spesialis mulai dari tata panggung, suara, pencahayaan, hingga manajemen acara.',
            'catalog_judul' => 'Katalog Paket & Sewa Perangkat',
            'catalog_deskripsi' => 'Daftar paket produksi dan unit perangkat yang tersedia beserta estimasi harga dasar.',
            'galeri_judul' => 'Dokumentasi Produksi Acara',
            'galeri_deskripsi' => 'Dokumentasi panggung, tata cahaya, dan instalasi booth dari beberapa proyek yang telah dikerjakan.',
            'mitra_judul' => 'Klien & Mitra Vendor',
            'mitra_deskripsi' => 'Perusahaan, instansi, dan penyedia perangkat teknis yang bekerja sama dalam pelaksanaan acara.',

            'konsultasi_judul' => 'Kirim Rencana Acara Anda',
            'konsultasi_deskripsi' => 'Sampaikan jenis acara, perkiraan jumlah peserta, dan lokasi. Tim kami akan membalas dengan draf kebutuhan teknis.',
            'konsultasi_poin_1' => 'Diskusi awal kebutuhan teknis dan peninjauan lokasi',
            'konsultasi_poin_2' => 'Rincian biaya per komponen dikirim tertulis sebelum kesepakatan',
            'konsultasi_poin_3' => 'Melayani area Pantura, Jabodetabek, Bandung, Surabaya, dan Bali',
        ];

        foreach ($settings as $kunci => $nilai) {
            SiteSetting::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        if (Service::count() === 0) {
            $services = [
                [
                    'judul' => 'Konferensi & Seminar Korporat',
                    'slug' => 'konferensi-seminar-korporat',
                    'deskripsi' => 'Manajemen panggung utama, registrasi QR cepat, tata suara jernih, dan protokol tamu VIP.',
                    'deskripsi_lengkap' => 'Penanganan teknis menyeluruh untuk acara konferensi, seminar, rapat kerja, dan townhall perusahaan. Tim Bright Pantura menyiapkan tata panggung, layar LED presentasi, sistem audio untuk pembicara dan tanya jawab, meja registrasi peserta, serta pengaturan alur acara di lokasi.',
                    'cakupan_teknis' => [
                        'Konstruksi panggung utama, backdrop, dan podium pembicara',
                        'Layar LED videotron dan switcher presentasi multi-input',
                        'Sistem tata suara ruangan, mikrofon nirkabel, dan monitor panggung',
                        'Meja registrasi QR, pencetakan ID card, dan penataan area VIP',
                    ],
                    'tim_terlibat' => ['Show Director', 'Stage Manager', 'Sound Engineer', 'Operator LED', 'Tim Registrasi'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'presentation',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => true,
                    'urutan' => 1,
                ],
                [
                    'judul' => 'Product Launch & Brand Activation',
                    'slug' => 'product-launch-brand-activation',
                    'deskripsi' => 'Instalasi booth interaktif, unveiling produk, dan koordinasi teknis area publik.',
                    'deskripsi_lengkap' => 'Produksi acara peluncuran produk dan aktivasi merek baik di ballroom hotel maupun area mal. Meliputi pembuatan struktur unveiling produk, instalasi area display, pencahayaan sorot produk, serta koordinasi loading barang sesuai aturan gedung.',
                    'cakupan_teknis' => [
                        'Pembuatan panggung peluncuran dan mekanisme unveiling produk',
                        'Instalasi area display produk dan layar interaktif',
                        'Tata cahaya sorot produk dan ambient ruangan',
                        'Koordinasi jadwal loading dan perizinan teknis pengelola lokasi',
                    ],
                    'tim_terlibat' => ['Production Manager', 'Lighting Designer', 'Kru Konstruksi', 'Operator AV'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'rocket',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 2,
                ],
                [
                    'judul' => 'Gala Dinner & Malam Penghargaan',
                    'slug' => 'gala-dinner-malam-penghargaan',
                    'deskripsi' => 'Tata cahaya panggung, pengiring acara, dan sistem cue penyerahan penghargaan.',
                    'deskripsi_lengkap' => 'Pengelolaan teknis untuk malam apresiasi perusahaan, perayaan ulang tahun instansi, dan malam penganugerahan. Fokus pada pencahayaan suasana ruangan, sinkronisasi audio-visual saat pembacaan nominasi, serta pengaturan alur naik-turun panggung penerima penghargaan.',
                    'cakupan_teknis' => [
                        'Tata cahaya panggung dan pencahayaan meja tamu (ambient lighting)',
                        'Sinkronisasi grafis nominasi, bumper video, dan musik pengiring',
                        'Pengaturan alur penerima penghargaan dan protokol panggung',
                        'Sistem audio untuk hiburan musik langsung dan MC',
                    ],
                    'tim_terlibat' => ['Show Director', 'Lighting Operator', 'Multimedia Operator', 'Stage Crew'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'trophy',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 3,
                ],
                [
                    'judul' => 'Konser Musik & Festival Publik',
                    'slug' => 'konser-musik-festival-publik',
                    'deskripsi' => 'Produksi rigging panggung luar ruang, FOH audio, dan pengamanan area penonton.',
                    'deskripsi_lengkap' => 'Penyediaan konstruksi panggung rigging luar maupun dalam ruang untuk pertunjukan musik dan festival publik. Mencakup struktur atap rigging, sistem suara line-array bertenaga besar, pencahayaan panggung konser, barikade penonton, serta kelistrikan genset.',
                    'cakupan_teknis' => [
                        'Panggung rigging aluminium lengkap dengan atap dan wing speaker',
                        'Sistem audio FOH, monitor panggung, dan konsol digital',
                        'Moving head lighting, beam, strobo, dan haze machine',
                        'Barikade pengaman penonton, tenda FOH, dan backup genset',
                    ],
                    'tim_terlibat' => ['Technical Director', 'FOH Sound Engineer', 'Monitor Engineer', 'Rigger & Lightingman'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'music',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 4,
                ],
                [
                    'judul' => 'Company Outing & Gathering',
                    'slug' => 'company-outing-gathering',
                    'deskripsi' => 'Kegiatan tim luar kota, perlengkapan outbound, dan hiburan malam kebersamaan.',
                    'deskripsi_lengkap' => 'Pelaksanaan kegiatan kebersamaan karyawan di luar ruangan maupun resor. Tim menangani perlengkapan permainan kelompok, sistem suara portabel lapangan, panggung malam keakraban, serta koordinasi jadwal kegiatan dari keberangkatan hingga kepulangan.',
                    'cakupan_teknis' => [
                        'Perlengkapan aktivitas kelompok dan permainan luar ruang',
                        'Sistem audio lapangan dan panggung malam keakraban',
                        'Koordinasi teknis venue resor, aula, dan area makan',
                        'Dokumentasi foto dan video selama kegiatan berlangsung',
                    ],
                    'tim_terlibat' => ['Event Coordinator', 'Fasilitator Lapangan', 'Kru AV', 'Tim Dokumentasi'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'users',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 5,
                ],
                [
                    'judul' => 'Hybrid Event & Live Broadcast',
                    'slug' => 'hybrid-event-live-broadcast',
                    'deskripsi' => 'Multi-kamera siaran langsung, switcher video, dan integrasi peserta daring.',
                    'deskripsi_lengkap' => 'Layanan penyiaran langsung untuk acara yang menggabungkan peserta di lokasi dan peserta daring melalui Zoom, YouTube, atau platform webinar lainnya. Menjamin gambar kamera tajam, audio bersih dari mixer utama, serta tampilan grafis nama pembicara.',
                    'cakupan_teknis' => [
                        'Setup multi-kamera dengan video switcher dan operator siaran',
                        'Integrasi audio langsung dari konsol suara ruangan (clean feed)',
                        'Grafis lower-third nama pembicara, logo acara, dan slide presentasi',
                        'Koneksi internet cadangan (bonding) untuk kestabilan siaran',
                    ],
                    'tim_terlibat' => ['Broadcast Director', 'Kameramen', 'Switcher Operator', 'Audio Broadcast'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'video',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 6,
                ],
                [
                    'judul' => 'Pameran & Desain Booth Custom',
                    'slug' => 'pameran-desain-booth-custom',
                    'deskripsi' => 'Gambar kerja 3D booth pameran, konstruksi multipleks/rigging, dan instalasi listrik.',
                    'deskripsi_lengkap' => 'Perancangan dan pembuatan booth pameran khusus untuk expo bisnis dan pameran dagang. Dimulai dari pembuatan gambar kerja 3D, produksi material kayu multipleks finishing duco atau HPL, pemasangan LED display, hingga pembongkaran setelah pameran berakhir.',
                    'cakupan_teknis' => [
                        'Pembuatan desain 3D dan gambar teknis ukuran sesuai kavling pameran',
                        'Produksi konstruksi booth, meja resepsionis, dan rak display',
                        'Instalasi kelistrikan, lampu sorot produk, dan TV/LED display',
                        'Pemasangan di lokasi (loading in) dan pembongkaran (loading out)',
                    ],
                    'tim_terlibat' => ['Desainer 3D', 'Mandor Produksi', 'Tim Konstruksi Booth', 'Teknisi Listrik'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'building',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 7,
                ],
                [
                    'judul' => 'Perizinan & Show Management',
                    'slug' => 'perizinan-show-management',
                    'deskripsi' => 'Koordinasi izin lokasi, pengaturan rundown, dan tim pengendali panggung hari-H.',
                    'deskripsi_lengkap' => 'Pendampingan administratif dan operasional hari-H untuk memastikan acara berjalan tertib sesuai jadwal. Mencakup pengurusan surat izin kegiatan, koordinasi keamanan lokasi, penyusunan buku panduan acara (rundown teknis), serta pengendalian panggung oleh Show Director.',
                    'cakupan_teknis' => [
                        'Penyusunan rundown teknis menit-per-menit dan cue sheet panggung',
                        'Koordinasi perizinan kegiatan dan keamanan dengan pihak pengelola',
                        'Pengaturan komunikasi kru lapangan menggunakan sistem HT/interkom',
                        'Pengawasan gladi resik (rehearsal) hingga penutupan acara',
                    ],
                    'tim_terlibat' => ['Show Director', 'Floor Manager', 'Liaison Officer', 'Tim Perizinan'],
                    'gambar_path' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80',
                    'ikon' => 'shield',
                    'label_tautan' => 'Lihat Detail',
                    'is_unggulan' => false,
                    'urutan' => 8,
                ],
            ];

            foreach ($services as $item) {
                Service::create($item);
            }
        }

        if (CatalogItem::count() === 0) {
            $catalogs = [
                [
                    'kode_sku' => 'CAT-01',
                    'kategori' => 'paket',
                    'nama_kategori' => 'Paket Event',
                    'judul' => 'Corporate Summit & Townhall',
                    'deskripsi' => 'Panggung 8x4m, LED P2.6, sound line-array, registrasi QR, dan tim Show Director penuh.',
                    'spesifikasi' => '200–500 Pax · Full Crew',
                    'harga' => 45000000,
                    'satuan_harga' => null,
                    'gambar_path' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 1,
                ],
                [
                    'kode_sku' => 'CAT-02',
                    'kategori' => 'stage',
                    'nama_kategori' => 'Stage & LED',
                    'judul' => 'LED Videotron P2.6 Indoor/Outdoor',
                    'deskripsi' => 'Layar LED high-refresh rate bebas flicker untuk kamera broadcast, lengkap dengan processor Novastar.',
                    'spesifikasi' => 'Min. 12m² · Rigging & Operator',
                    'harga' => 850000,
                    'satuan_harga' => '/m²',
                    'gambar_path' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 2,
                ],
                [
                    'kode_sku' => 'CAT-03',
                    'kategori' => 'av',
                    'nama_kategori' => 'Audio & Lighting',
                    'judul' => 'Pro Audio 20.000W & Beam Lighting',
                    'deskripsi' => 'Sistem audio line-array jernih untuk konser & gala dinner, dipadukan 16 unit moving head beam dan DMX.',
                    'spesifikasi' => 'FOH Engineer · Mic Wireless',
                    'harga' => 22500000,
                    'satuan_harga' => null,
                    'gambar_path' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 3,
                ],
                [
                    'kode_sku' => 'CAT-04',
                    'kategori' => 'booth',
                    'nama_kategori' => 'Booth & Pameran',
                    'judul' => 'Custom Exhibition Booth (3x3m – 6x6m)',
                    'deskripsi' => 'Desain 3D booth pameran eksklusif berbahan multipleks duco, LED strip accent, TV display, dan meja resepsionis.',
                    'spesifikasi' => 'Free 3D Render · Bongkar Pasang',
                    'harga' => 18000000,
                    'satuan_harga' => null,
                    'gambar_path' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 4,
                ],
                [
                    'kode_sku' => 'CAT-05',
                    'kategori' => 'paket',
                    'nama_kategori' => 'Paket Event',
                    'judul' => 'Gala Dinner & Awarding Night',
                    'deskripsi' => 'Tata panggung elegan, ambient lighting ballroom, MC profesional, live band, dan dokumentasi cinematic.',
                    'spesifikasi' => 'Cue Trofi VIP · Same-Day Edit',
                    'harga' => 35000000,
                    'satuan_harga' => null,
                    'gambar_path' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 5,
                ],
                [
                    'kode_sku' => 'CAT-06',
                    'kategori' => 'av',
                    'nama_kategori' => 'Audio & Lighting',
                    'judul' => 'Hybrid Broadcast 3-Camera Setup',
                    'deskripsi' => 'Siaran langsung Full HD ke YouTube/Zoom dengan 3 kamera Sony FX, ATEM switcher, dan grafis lower-third.',
                    'spesifikasi' => '3 Kameramen · Bonding Internet',
                    'harga' => 14500000,
                    'satuan_harga' => null,
                    'gambar_path' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=900&q=80',
                    'urutan' => 6,
                ],
            ];

            foreach ($catalogs as $item) {
                CatalogItem::create($item);
            }
        }

        if (Gallery::count() === 0) {
            $galleries = [
                [
                    'kategori' => 'Konferensi Korporat',
                    'judul' => 'TechForward Annual Summit 2026',
                    'lokasi' => 'ICE BSD Tangerang',
                    'info_peserta' => '2.200 Peserta',
                    'catatan_teknis' => 'Main Stage & LED Curved 18m',
                    'gambar_path' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1400&q=85',
                    'is_unggulan' => true,
                    'urutan' => 1,
                ],
                [
                    'kategori' => 'Festival Musik',
                    'judul' => 'Senja Bermusik Festival',
                    'lokasi' => 'Bandung',
                    'info_peserta' => '5.000 Penonton',
                    'catatan_teknis' => 'Rigging Stage 16x12m & FOH Audio',
                    'gambar_path' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1400&q=85',
                    'is_unggulan' => true,
                    'urutan' => 2,
                ],
                [
                    'kategori' => 'Product Launch',
                    'judul' => 'NexaPay Product Launch',
                    'lokasi' => 'Jakarta',
                    'info_peserta' => '450 Tamu VIP',
                    'catatan_teknis' => 'Unveiling Stage & Media Wall',
                    'gambar_path' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1400&q=85',
                    'is_unggulan' => true,
                    'urutan' => 3,
                ],
                [
                    'kategori' => 'Pameran & Booth',
                    'judul' => 'IndoBuild Custom Pavilion',
                    'lokasi' => 'JCC Senayan',
                    'info_peserta' => 'Booth 6x6m',
                    'catatan_teknis' => 'Booth 6x6m 2-Lantai · Interaktif Touch Screen',
                    'gambar_path' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=1400&q=85',
                    'is_unggulan' => true,
                    'urutan' => 4,
                ],
                [
                    'kategori' => 'Gala Awarding',
                    'judul' => 'Nusantara Bankers Gala',
                    'lokasi' => 'Bali',
                    'info_peserta' => '600 Undangan',
                    'catatan_teknis' => 'Orchestral Lighting & Live Broadcast',
                    'gambar_path' => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1400&q=85',
                    'is_unggulan' => true,
                    'urutan' => 5,
                ],
            ];

            foreach ($galleries as $item) {
                Gallery::create($item);
            }
        }

        if (Partner::count() === 0) {
            $partners = [
                ['nama' => 'NexaPay', 'arah_gerak' => 'kiri', 'ikon_svg' => 'layers', 'urutan' => 1],
                ['nama' => 'GarudaTech', 'arah_gerak' => 'kiri', 'ikon_svg' => 'target', 'urutan' => 2],
                ['nama' => 'Bank Mandala', 'arah_gerak' => 'kiri', 'ikon_svg' => 'grid', 'urutan' => 3],
                ['nama' => 'Nusantara Air', 'arah_gerak' => 'kiri', 'ikon_svg' => 'plane', 'urutan' => 4],
                ['nama' => 'ArenaPro AV', 'arah_gerak' => 'kiri', 'ikon_svg' => 'flag', 'urutan' => 5],
                ['nama' => 'TelkomDigital', 'arah_gerak' => 'kiri', 'ikon_svg' => 'triangle', 'urutan' => 6],
                ['nama' => 'ICE BSD', 'arah_gerak' => 'kanan', 'ikon_svg' => 'plus', 'urutan' => 7],
                ['nama' => 'SonicRigging', 'arah_gerak' => 'kanan', 'ikon_svg' => 'wave', 'urutan' => 8],
                ['nama' => 'LuminaStage', 'arah_gerak' => 'kanan', 'ikon_svg' => 'bulb', 'urutan' => 9],
                ['nama' => 'JavaExpo', 'arah_gerak' => 'kanan', 'ikon_svg' => 'screen', 'urutan' => 10],
                ['nama' => 'BintangBroadcast', 'arah_gerak' => 'kanan', 'ikon_svg' => 'star', 'urutan' => 11],
                ['nama' => 'AstraMobility', 'arah_gerak' => 'kanan', 'ikon_svg' => 'globe', 'urutan' => 12],
            ];

            foreach ($partners as $item) {
                Partner::create($item);
            }
        }

        if (Consultation::count() === 0) {
            Consultation::create([
                'nama' => 'Raka Pratama - PT Sinar Digital',
                'whatsapp' => '081234567890',
                'jenis_acara' => 'Konferensi / Seminar',
                'estimasi_peserta' => 350,
                'catatan' => 'Rencana pelaksanaan bulan Mei 2026 di Jakarta Selatan, butuh paket Corporate Summit.',
                'status' => 'baru',
            ]);
        }
    }
}
