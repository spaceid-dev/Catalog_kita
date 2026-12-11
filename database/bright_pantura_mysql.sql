-- Bright Pantura MySQL Dump for InfinityFree phpMyAdmin
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `layanan` (
  `id` char(36) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `deskripsi_lengkap` text,
  `cakupan_teknis` json DEFAULT NULL,
  `tim_terlibat` json DEFAULT NULL,
  `ikon` varchar(50) NOT NULL DEFAULT 'presentation',
  `label_tautan` varchar(60) NOT NULL DEFAULT 'Lihat Detail',
  `gambar_path` varchar(255) DEFAULT NULL,
  `is_unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layanan_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `katalog` (
  `id` char(36) NOT NULL,
  `kode_sku` varchar(30) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `nama_kategori` varchar(60) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `spesifikasi` varchar(255) DEFAULT NULL,
  `harga` bigint unsigned NOT NULL,
  `satuan_harga` varchar(30) DEFAULT NULL,
  `gambar_path` varchar(255) DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `katalog_kode_sku_unique` (`kode_sku`),
  KEY `katalog_kategori_is_aktif_index` (`kategori`,`is_aktif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `galeri` (
  `id` char(36) NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `info_peserta` varchar(80) NOT NULL,
  `catatan_teknis` varchar(255) DEFAULT NULL,
  `gambar_path` varchar(255) DEFAULT NULL,
  `is_unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mitra` (
  `id` char(36) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `arah_gerak` varchar(10) NOT NULL DEFAULT 'kiri',
  `ikon_svg` varchar(50) NOT NULL DEFAULT 'layers',
  `logo_path` varchar(255) DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `konsultasi` (
  `id` char(36) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `whatsapp` varchar(30) NOT NULL,
  `jenis_acara` varchar(100) NOT NULL,
  `estimasi_peserta` int unsigned DEFAULT NULL,
  `catatan` text,
  `status` varchar(30) NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pengaturan_situs` (
  `id` char(36) NOT NULL,
  `kunci` varchar(255) NOT NULL,
  `nilai` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengaturan_situs_kunci_unique` (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'Admin Bright Pantura', 'admin@kalaruang.live', '2026-12-06 09:12:54', '$2y$12$/QLUucaIpZPvwhVCov7FX.DvXnc4A7XpHhuzP6liFEiDeL5JrKfo6', NULL, '2026-12-06 09:12:54', '2026-12-06 09:12:54');

INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af85-7f78-8cdf-51a58d1756ac', 'Konferensi & Seminar Korporat', 'Manajemen panggung utama, registrasi QR cepat, tata suara jernih, dan protokol tamu VIP.', 'presentation', 'Lihat Detail', '1', '1', '1', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'konferensi-seminar-korporat', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80', 'Penanganan teknis menyeluruh untuk acara konferensi, seminar, rapat kerja, dan townhall perusahaan. Tim Bright Pantura menyiapkan tata panggung, layar LED presentasi, sistem audio untuk pembicara dan tanya jawab, meja registrasi peserta, serta pengaturan alur acara di lokasi.', '["Konstruksi panggung utama, backdrop, dan podium pembicara","Layar LED videotron dan switcher presentasi multi-input","Sistem tata suara ruangan, mikrofon nirkabel, dan monitor panggung","Meja registrasi QR, pencetakan ID card, dan penataan area VIP"]', '["Show Director","Stage Manager","Sound Engineer","Operator LED","Tim Registrasi"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af87-7174-af37-652f77aa03f9', 'Product Launch & Brand Activation', 'Instalasi booth interaktif, unveiling produk, dan koordinasi teknis area publik.', 'rocket', 'Lihat Detail', '0', '1', '2', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'product-launch-brand-activation', 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1200&q=80', 'Produksi acara peluncuran produk dan aktivasi merek baik di ballroom hotel maupun area mal. Meliputi pembuatan struktur unveiling produk, instalasi area display, pencahayaan sorot produk, serta koordinasi loading barang sesuai aturan gedung.', '["Pembuatan panggung peluncuran dan mekanisme unveiling produk","Instalasi area display produk dan layar interaktif","Tata cahaya sorot produk dan ambient ruangan","Koordinasi jadwal loading dan perizinan teknis pengelola lokasi"]', '["Production Manager","Lighting Designer","Kru Konstruksi","Operator AV"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af88-73e3-868b-57573b92695e', 'Gala Dinner & Malam Penghargaan', 'Tata cahaya panggung, pengiring acara, dan sistem cue penyerahan penghargaan.', 'trophy', 'Lihat Detail', '0', '1', '3', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'gala-dinner-malam-penghargaan', 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80', 'Pengelolaan teknis untuk malam apresiasi perusahaan, perayaan ulang tahun instansi, dan malam penganugerahan. Fokus pada pencahayaan suasana ruangan, sinkronisasi audio-visual saat pembacaan nominasi, serta pengaturan alur naik-turun panggung penerima penghargaan.', '["Tata cahaya panggung dan pencahayaan meja tamu (ambient lighting)","Sinkronisasi grafis nominasi, bumper video, dan musik pengiring","Pengaturan alur penerima penghargaan dan protokol panggung","Sistem audio untuk hiburan musik langsung dan MC"]', '["Show Director","Lighting Operator","Multimedia Operator","Stage Crew"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af89-760c-9f99-4b3cdf82a275', 'Konser Musik & Festival Publik', 'Produksi rigging panggung luar ruang, FOH audio, dan pengamanan area penonton.', 'music', 'Lihat Detail', '0', '1', '4', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'konser-musik-festival-publik', 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1200&q=80', 'Penyediaan konstruksi panggung rigging luar maupun dalam ruang untuk pertunjukan musik dan festival publik. Mencakup struktur atap rigging, sistem suara line-array bertenaga besar, pencahayaan panggung konser, barikade penonton, serta kelistrikan genset.', '["Panggung rigging aluminium lengkap dengan atap dan wing speaker","Sistem audio FOH, monitor panggung, dan konsol digital","Moving head lighting, beam, strobo, dan haze machine","Barikade pengaman penonton, tenda FOH, dan backup genset"]', '["Technical Director","FOH Sound Engineer","Monitor Engineer","Rigger & Lightingman"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af8a-7c66-b8c3-a8a8f43e867c', 'Company Outing & Gathering', 'Kegiatan tim luar kota, perlengkapan outbound, dan hiburan malam kebersamaan.', 'users', 'Lihat Detail', '0', '1', '5', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'company-outing-gathering', 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80', 'Pelaksanaan kegiatan kebersamaan karyawan di luar ruangan maupun resor. Tim menangani perlengkapan permainan kelompok, sistem suara portabel lapangan, panggung malam keakraban, serta koordinasi jadwal kegiatan dari keberangkatan hingga kepulangan.', '["Perlengkapan aktivitas kelompok dan permainan luar ruang","Sistem audio lapangan dan panggung malam keakraban","Koordinasi teknis venue resor, aula, dan area makan","Dokumentasi foto dan video selama kegiatan berlangsung"]', '["Event Coordinator","Fasilitator Lapangan","Kru AV","Tim Dokumentasi"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af8c-7635-9dff-ff73c48951a7', 'Hybrid Event & Live Broadcast', 'Multi-kamera siaran langsung, switcher video, dan integrasi peserta daring.', 'video', 'Lihat Detail', '0', '1', '6', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'hybrid-event-live-broadcast', 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1200&q=80', 'Layanan penyiaran langsung untuk acara yang menggabungkan peserta di lokasi dan peserta daring melalui Zoom, YouTube, atau platform webinar lainnya. Menjamin gambar kamera tajam, audio bersih dari mixer utama, serta tampilan grafis nama pembicara.', '["Setup multi-kamera dengan video switcher dan operator siaran","Integrasi audio langsung dari konsol suara ruangan (clean feed)","Grafis lower-third nama pembicara, logo acara, dan slide presentasi","Koneksi internet cadangan (bonding) untuk kestabilan siaran"]', '["Broadcast Director","Kameramen","Switcher Operator","Audio Broadcast"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af8d-7ddf-b5a2-3b0c0cbe0842', 'Pameran & Desain Booth Custom', 'Gambar kerja 3D booth pameran, konstruksi multipleks/rigging, dan instalasi listrik.', 'building', 'Lihat Detail', '0', '1', '7', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'pameran-desain-booth-custom', 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=1200&q=80', 'Perancangan dan pembuatan booth pameran khusus untuk expo bisnis dan pameran dagang. Dimulai dari pembuatan gambar kerja 3D, produksi material kayu multipleks finishing duco atau HPL, pemasangan LED display, hingga pembongkaran setelah pameran berakhir.', '["Pembuatan desain 3D dan gambar teknis ukuran sesuai kavling pameran","Produksi konstruksi booth, meja resepsionis, dan rak display","Instalasi kelistrikan, lampu sorot produk, dan TV\/LED display","Pemasangan di lokasi (loading in) dan pembongkaran (loading out)"]', '["Desainer 3D","Mandor Produksi","Tim Konstruksi Booth","Teknisi Listrik"]');
INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `ikon`, `label_tautan`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`, `slug`, `gambar_path`, `deskripsi_lengkap`, `cakupan_teknis`, `tim_terlibat`) VALUES ('01a24aa0-af8f-71db-87e3-c7d35dfcf59d', 'Perizinan & Show Management', 'Koordinasi izin lokasi, pengaturan rundown, dan tim pengendali panggung hari-H.', 'shield', 'Lihat Detail', '0', '1', '8', '2026-12-06 09:12:54', '2026-12-06 09:12:54', 'perizinan-show-management', 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80', 'Pendampingan administratif dan operasional hari-H untuk memastikan acara berjalan tertib sesuai jadwal. Mencakup pengurusan surat izin kegiatan, koordinasi keamanan lokasi, penyusunan buku panduan acara (rundown teknis), serta pengendalian panggung oleh Show Director.', '["Penyusunan rundown teknis menit-per-menit dan cue sheet panggung","Koordinasi perizinan kegiatan dan keamanan dengan pihak pengelola","Pengaturan komunikasi kru lapangan menggunakan sistem HT\/interkom","Pengawasan gladi resik (rehearsal) hingga penutupan acara"]', '["Show Director","Floor Manager","Liaison Officer","Tim Perizinan"]');

INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af91-7912-9fbd-7d8110e07d45', 'CAT-01', 'paket', 'Paket Event', 'Corporate Summit & Townhall', 'Panggung 8x4m, LED P2.6, sound line-array, registrasi QR, dan tim Show Director penuh.', '200–500 Pax · Full Crew', '45000000', NULL, 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80', '1', '1', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af93-7985-b72d-bce44b6930f8', 'CAT-02', 'stage', 'Stage & LED', 'LED Videotron P2.6 Indoor/Outdoor', 'Layar LED high-refresh rate bebas flicker untuk kamera broadcast, lengkap dengan processor Novastar.', 'Min. 12m² · Rigging & Operator', '850000', '/m²', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80', '1', '2', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af94-7eac-9f9c-5041c8634262', 'CAT-03', 'av', 'Audio & Lighting', 'Pro Audio 20.000W & Beam Lighting', 'Sistem audio line-array jernih untuk konser & gala dinner, dipadukan 16 unit moving head beam dan DMX.', 'FOH Engineer · Mic Wireless', '22500000', NULL, 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80', '1', '3', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af96-7039-b956-01143553339c', 'CAT-04', 'booth', 'Booth & Pameran', 'Custom Exhibition Booth (3x3m – 6x6m)', 'Desain 3D booth pameran eksklusif berbahan multipleks duco, LED strip accent, TV display, dan meja resepsionis.', 'Free 3D Render · Bongkar Pasang', '18000000', NULL, 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=900&q=80', '1', '4', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af97-7516-8b60-7e4d1bf73de5', 'CAT-05', 'paket', 'Paket Event', 'Gala Dinner & Awarding Night', 'Tata panggung elegan, ambient lighting ballroom, MC profesional, live band, dan dokumentasi cinematic.', 'Cue Trofi VIP · Same-Day Edit', '35000000', NULL, 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80', '1', '5', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `katalog` (`id`, `kode_sku`, `kategori`, `nama_kategori`, `judul`, `deskripsi`, `spesifikasi`, `harga`, `satuan_harga`, `gambar_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af98-7926-bb48-86210f752c8a', 'CAT-06', 'av', 'Audio & Lighting', 'Hybrid Broadcast 3-Camera Setup', 'Siaran langsung Full HD ke YouTube/Zoom dengan 3 kamera Sony FX, ATEM switcher, dan grafis lower-third.', '3 Kameramen · Bonding Internet', '14500000', NULL, 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=900&q=80', '1', '6', '2026-12-06 09:12:54', '2026-12-06 09:12:54');

INSERT INTO `galeri` (`id`, `kategori`, `judul`, `lokasi`, `info_peserta`, `catatan_teknis`, `gambar_path`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af9a-7bb2-bfef-fab0fe8f4ca8', 'Konferensi Korporat', 'TechForward Annual Summit 2026', 'ICE BSD Tangerang', '2.200 Peserta', 'Main Stage & LED Curved 18m', 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1400&q=85', '1', '1', '1', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `galeri` (`id`, `kategori`, `judul`, `lokasi`, `info_peserta`, `catatan_teknis`, `gambar_path`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af9c-7220-90dc-e574a58ee7d9', 'Festival Musik', 'Senja Bermusik Festival', 'Bandung', '5.000 Penonton', 'Rigging Stage 16x12m & FOH Audio', 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1400&q=85', '1', '1', '2', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `galeri` (`id`, `kategori`, `judul`, `lokasi`, `info_peserta`, `catatan_teknis`, `gambar_path`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af9d-76e5-931a-3d22de1fa850', 'Product Launch', 'NexaPay Product Launch', 'Jakarta', '450 Tamu VIP', 'Unveiling Stage & Media Wall', 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1400&q=85', '1', '1', '3', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `galeri` (`id`, `kategori`, `judul`, `lokasi`, `info_peserta`, `catatan_teknis`, `gambar_path`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-af9e-7c24-bc4d-4cbd7a0cdc3b', 'Pameran & Booth', 'IndoBuild Custom Pavilion', 'JCC Senayan', 'Booth 6x6m', 'Booth 6x6m 2-Lantai · Interaktif Touch Screen', 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=1400&q=85', '1', '1', '4', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `galeri` (`id`, `kategori`, `judul`, `lokasi`, `info_peserta`, `catatan_teknis`, `gambar_path`, `is_unggulan`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa0-7000-9b73-0dbf4d064b44', 'Gala Awarding', 'Nusantara Bankers Gala', 'Bali', '600 Undangan', 'Orchestral Lighting & Live Broadcast', 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1400&q=85', '1', '1', '5', '2026-12-06 09:12:54', '2026-12-06 09:12:54');

INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa2-71ef-98ed-af2b24fefacf', 'NexaPay', 'kiri', 'layers', NULL, '1', '1', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa4-701c-8e64-292e7254a67c', 'GarudaTech', 'kiri', 'target', NULL, '1', '2', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa5-7502-b3f4-9dbb16c344c5', 'Bank Mandala', 'kiri', 'grid', NULL, '1', '3', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa6-768f-b9ce-39cf2e013ec5', 'Nusantara Air', 'kiri', 'plane', NULL, '1', '4', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa7-7764-b5d3-16a587a33fe4', 'ArenaPro AV', 'kiri', 'flag', NULL, '1', '5', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa8-7978-b0c0-a02fb03e476f', 'TelkomDigital', 'kiri', 'triangle', NULL, '1', '6', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afa9-7cc4-80aa-8cfd30f21baa', 'ICE BSD', 'kanan', 'plus', NULL, '1', '7', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afaa-7f8d-a37b-5abce13c64aa', 'SonicRigging', 'kanan', 'wave', NULL, '1', '8', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afac-7241-b5bb-6effb9eb681e', 'LuminaStage', 'kanan', 'bulb', NULL, '1', '9', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afad-7618-bb25-41784b0d1bf8', 'JavaExpo', 'kanan', 'screen', NULL, '1', '10', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afae-7887-baab-784740f0419e', 'BintangBroadcast', 'kanan', 'star', NULL, '1', '11', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `mitra` (`id`, `nama`, `arah_gerak`, `ikon_svg`, `logo_path`, `is_aktif`, `urutan`, `created_at`, `updated_at`) VALUES ('01a24aa0-afb0-725a-aa3e-957404ad0c8e', 'AstraMobility', 'kanan', 'globe', NULL, '1', '12', '2026-12-06 09:12:54', '2026-12-06 09:12:54');

INSERT INTO `konsultasi` (`id`, `nama`, `whatsapp`, `jenis_acara`, `estimasi_peserta`, `catatan`, `status`, `created_at`, `updated_at`) VALUES ('01a24aa0-afb2-7ca3-bff7-2c46134f2974', 'Raka Pratama - PT Sinar Digital', '081234567890', 'Konferensi / Seminar', '350', 'Rencana pelaksanaan bulan Mei 2026 di Jakarta Selatan, butuh paket Corporate Summit.', 'baru', '2026-12-06 09:12:54', '2026-12-06 09:12:54');

INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af3d-7239-a285-1dd6dc2dae50', 'site_nama', 'Bright Pantura', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af40-7841-b016-b281b125194e', 'site_tagline', 'Event Organizer & Stage Production', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af42-7297-adb4-2a7635cc657f', 'site_logo', 'images/bright-pantura-logo.png', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af43-77be-af0a-d64392b59663', 'footer_copyright', '© 2026 Bright Pantura. Seluruh hak cipta dilindungi.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af44-7b68-8a65-20b223379e7d', 'footer_banner_judul', 'Dapatkan Katalog Terbaru & Penawaran Spesial Acara Anda', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af46-70f5-adbe-67aeabc35c68', 'footer_banner_subjudul', 'Masukkan email atau nomor WhatsApp Anda untuk menerima deck PDF & estimasi paket terbaru.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af47-7628-8336-0e5d1f4233b2', 'footer_deskripsi', 'Partner produksi acara, tata panggung, audio visual, dan pameran terpercaya untuk korporat maupun festival di Indonesia.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af49-7389-b44a-66529be9ca1a', 'footer_telepon', '+62 812-3456-7890', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af4a-7d2f-9b3b-e854752785b7', 'footer_email', 'halo@brightpantura.id', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af4c-745e-9180-d6e1c1cccc20', 'footer_alamat', 'Jakarta · Semarang · Surabaya · Bali', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af4d-7f2f-b833-760ccab9b4c5', 'hero_badge', 'Event Organizer & Produksi Panggung', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af4f-7cf5-afa4-aeb2d064559b', 'hero_judul', 'Produksi Panggung, Audio Visual, dan Manajemen Acara dalam Satu Tim', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af51-7d8d-a310-d0c1c799a93f', 'hero_deskripsi', 'Bright Pantura menangani konstruksi panggung, LED videotron, tata suara, pencahayaan, booth pameran, dan koordinasi teknis lapangan dari persiapan hingga acara selesai.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af53-76e9-9668-0439e7a6741f', 'hero_cta', 'Konsultasi Kebutuhan Acara', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af54-791a-becb-73d33b16a25d', 'bento_penghematan', 'RAB & Teknis', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af55-7b47-b3d7-8c50cd5dd782', 'bento_persen_rab', 'TERTULIS', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af56-7eb8-b54a-974c5dc0230b', 'bento_penghematan_ket', 'Rincian komponen panggung, audio, pencahayaan, dan kru disusun tertulis sebelum produksi berjalan.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af58-74d4-905b-ae32d3cef6d1', 'bento_izin_judul', 'Survei & Perizinan', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af59-7f74-b1db-0597bc39028c', 'bento_izin_ket', 'Koordinasi teknis lokasi sebelum hari-H', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af5b-7cdd-87df-18bc384b5b19', 'bento_monitor_badge', 'Lingkup Layanan', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af5d-7d78-926b-62c7b617b257', 'bento_monitor_id', 'BRIGHT PANTURA', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af60-70c0-9ace-4ea3bfafa5dc', 'bento_vendor_count', 'Panggung, Audio, Lighting, LED & Booth Pameran', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af62-73e7-ba61-38f022aeb04c', 'bento_ketepatan', 'AV', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af64-7049-abed-a8dacb85625a', 'bento_ketepatan_ket', 'Tim produksi menangani gambar kerja, loading perangkat, soundcheck, hingga pengaturan rundown di lokasi.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af65-764d-818f-41c45db7b563', 'bento_gambar', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af66-76d0-9317-db1a9c122677', 'bento_repeat_judul', 'Kru Teknis Lapangan', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af67-79d7-840a-c4e5be24a2f7', 'bento_repeat_ket', 'Show Director, Stage Manager & Operator AV', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af68-7e31-aca5-1e2b1832b24c', 'bento_kapasitas', 'Indoor & Outdoor', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af6a-7702-84b9-413e5f05a0d1', 'bento_slot_status', 'Jadwal Produksi Dibuka', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af6c-7400-8515-db2f39a08feb', 'bento_kota', 'Jawa & Bali', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af6d-7bef-a446-4e0445efffdd', 'bento_harga_mulai', 'Sesuai Spesifikasi', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af6f-7241-8f81-11560b6a245a', 'bento_harga_ket', 'Ukuran panggung, daya listrik, dan perangkat disesuaikan dengan kondisi venue serta jumlah tamu.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af70-7ad4-9a0f-ae986c2cbac9', 'layanan_judul', 'Layanan Produksi Acara', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af72-7d89-b0b6-dff4aa6de1e9', 'layanan_deskripsi', 'Setiap bagian teknis dikerjakan oleh tim spesialis mulai dari tata panggung, suara, pencahayaan, hingga manajemen acara.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af74-7726-a0f5-a1c7ef5a2c2b', 'catalog_judul', 'Katalog Paket & Sewa Perangkat', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af75-7a93-b3c2-e3e53004909e', 'catalog_deskripsi', 'Daftar paket produksi dan unit perangkat yang tersedia beserta estimasi harga dasar.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af77-701c-bba5-82a3cea1943f', 'galeri_judul', 'Dokumentasi Produksi Acara', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af78-7a97-9235-6d8bbd8eaeb1', 'galeri_deskripsi', 'Dokumentasi panggung, tata cahaya, dan instalasi booth dari beberapa proyek yang telah dikerjakan.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af79-7f60-ab59-d64aecb37e2f', 'mitra_judul', 'Klien & Mitra Vendor', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af7b-749f-921c-1d1d467f5704', 'mitra_deskripsi', 'Perusahaan, instansi, dan penyedia perangkat teknis yang bekerja sama dalam pelaksanaan acara.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af7c-7b64-84ed-eb550ebebde4', 'konsultasi_judul', 'Kirim Rencana Acara Anda', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af7e-7231-ac50-bcf8def2358f', 'konsultasi_deskripsi', 'Sampaikan jenis acara, perkiraan jumlah peserta, dan lokasi. Tim kami akan membalas dengan draf kebutuhan teknis.', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af7f-7a51-bad3-6cdad203c8cf', 'konsultasi_poin_1', 'Diskusi awal kebutuhan teknis dan peninjauan lokasi', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af81-7ae9-b4c2-35dde774cbac', 'konsultasi_poin_2', 'Rincian biaya per komponen dikirim tertulis sebelum kesepakatan', '2026-12-06 09:12:54', '2026-12-06 09:12:54');
INSERT INTO `pengaturan_situs` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES ('01a24aa0-af83-7456-9798-2653f75eafcd', 'konsultasi_poin_3', 'Melayani area Pantura, Jabodetabek, Bandung, Surabaya, dan Bali', '2026-12-06 09:12:54', '2026-12-06 09:12:54');

SET FOREIGN_KEY_CHECKS = 1;
