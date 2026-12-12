<?php

namespace Tests\Feature;

use App\Models\CatalogItem;
use App\Models\Consultation;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_can_crud_services_with_webp_upload(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.services.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.services.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'judul' => 'Event Produksi',
            'deskripsi' => 'Deskripsi layanan produksi.',
            'deskripsi_lengkap' => 'Detail lengkap layanan.',
            'cakupan_teknis_text' => "Sound System\nLighting",
            'tim_terlibat_text' => 'Show Director, Sound Engineer',
            'ikon' => 'music',
            'label_tautan' => 'Lihat Detail',
            'gambar' => UploadedFile::fake()->image('layanan.png', 1800, 900),
            'is_unggulan' => 1,
            'is_aktif' => 1,
            'urutan' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::firstOrFail();
        $oldPath = $service->gambar_path;
        $this->assertStringEndsWith('.webp', $oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)->get(route('admin.services.edit', $service))->assertOk();

        $this->actingAs($admin)->put(route('admin.services.update', $service), [
            'judul' => 'Event Produksi Updated',
            'deskripsi' => 'Deskripsi diperbarui.',
            'ikon' => 'music',
            'label_tautan' => 'Lihat Detail',
            'gambar' => UploadedFile::fake()->image('layanan-baru.jpg', 1200, 800),
            'is_aktif' => 1,
            'urutan' => 2,
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertSame('Event Produksi Updated', $service->judul);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($service->gambar_path);

        $this->actingAs($admin)->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('layanan', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($service->gambar_path);
    }

    public function test_admin_can_crud_catalogs_with_webp_upload(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.catalogs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.catalogs.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.catalogs.store'), [
            'kode_sku' => 'PKT-001',
            'kategori' => 'paket',
            'judul' => 'Paket Sound 10K',
            'deskripsi' => 'Sound system lengkap.',
            'spesifikasi' => '10.000 Watt',
            'harga' => 15000000,
            'satuan_harga' => '/ hari',
            'gambar' => UploadedFile::fake()->image('katalog.jpg', 1000, 1000),
            'is_aktif' => 1,
            'urutan' => 1,
        ])->assertRedirect(route('admin.catalogs.index'));

        $catalog = CatalogItem::firstOrFail();
        $this->assertStringEndsWith('.webp', $catalog->gambar_path);
        Storage::disk('public')->assertExists($catalog->gambar_path);

        $this->actingAs($admin)->get(route('admin.catalogs.edit', $catalog))->assertOk();

        $this->actingAs($admin)->put(route('admin.catalogs.update', $catalog), [
            'kode_sku' => 'PKT-001',
            'kategori' => 'av',
            'judul' => 'Paket Sound 10K Pro',
            'deskripsi' => 'Sound system lengkap pro.',
            'harga' => 18000000,
            'is_aktif' => 1,
            'urutan' => 2,
        ])->assertRedirect(route('admin.catalogs.index'));

        $catalog->refresh();
        $this->assertSame('Paket Sound 10K Pro', $catalog->judul);

        $this->actingAs($admin)->delete(route('admin.catalogs.destroy', $catalog))
            ->assertRedirect(route('admin.catalogs.index'));

        $this->assertDatabaseMissing('katalog', ['id' => $catalog->id]);
        Storage::disk('public')->assertMissing($catalog->gambar_path);
    }

    public function test_admin_can_crud_galleries_with_webp_upload(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.galleries.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.galleries.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.galleries.store'), [
            'kategori' => 'Corporate Event',
            'judul' => 'Annual Gathering 2026',
            'lokasi' => 'Semarang',
            'info_peserta' => '500 Peserta',
            'catatan_teknis' => 'LED P3.9 + Line Array',
            'gambar' => UploadedFile::fake()->image('galeri.jpg', 2000, 1000),
            'gambar_tambahan' => [
                UploadedFile::fake()->image('galeri-2.jpg', 1200, 800),
                UploadedFile::fake()->image('galeri-3.png', 1200, 800),
                UploadedFile::fake()->image('galeri-4.jpg', 1200, 800),
            ],
            'is_unggulan' => 1,
            'is_aktif' => 1,
            'urutan' => 1,
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::firstOrFail();
        $this->assertStringEndsWith('.webp', $gallery->gambar_path);
        Storage::disk('public')->assertExists($gallery->gambar_path);
        $this->assertCount(3, $gallery->gambar_tambahan);
        $this->assertCount(4, $gallery->semua_gambar_urls);
        foreach ($gallery->gambar_tambahan as $extraPath) {
            Storage::disk('public')->assertExists($extraPath);
        }

        $removedExtra = $gallery->gambar_tambahan[0];

        $this->actingAs($admin)->get(route('admin.galleries.edit', $gallery))->assertOk();

        $this->actingAs($admin)->put(route('admin.galleries.update', $gallery), [
            'kategori' => 'Corporate Event',
            'judul' => 'Annual Gathering Updated',
            'lokasi' => 'Pekalongan',
            'info_peserta' => '',
            'hapus_gambar_tambahan' => [$removedExtra],
            'is_aktif' => 1,
            'urutan' => 1,
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        $this->assertSame('Annual Gathering Updated', $gallery->judul);
        $this->assertNull($gallery->info_peserta);
        $this->assertCount(2, $gallery->gambar_tambahan);
        Storage::disk('public')->assertMissing($removedExtra);

        $this->actingAs($admin)->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galeri', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($gallery->gambar_path);
    }

    public function test_admin_can_crud_partners_with_png_and_svg_logo(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.partners.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.partners.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.partners.store'), [
            'nama' => 'PT Mitra Utama',
            'arah_gerak' => 'kiri',
            'ikon_svg' => 'layers',
            'logo' => UploadedFile::fake()->image('mitra.png', 400, 200),
            'is_aktif' => 1,
            'urutan' => 1,
        ])->assertRedirect(route('admin.partners.index'));

        $partner = Partner::firstOrFail();
        $pngPath = $partner->logo_path;
        $this->assertStringEndsWith('.webp', $pngPath);
        Storage::disk('public')->assertExists($pngPath);

        $this->actingAs($admin)->put(route('admin.partners.update', $partner), [
            'nama' => 'PT Mitra Utama SVG',
            'arah_gerak' => 'kanan',
            'ikon_svg' => 'globe',
            'logo' => UploadedFile::fake()->createWithContent('mitra.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            'is_aktif' => 1,
            'urutan' => 2,
        ])->assertRedirect(route('admin.partners.index'));

        $partner->refresh();
        $this->assertStringEndsWith('.svg', $partner->logo_path);
        Storage::disk('public')->assertMissing($pngPath);
        Storage::disk('public')->assertExists($partner->logo_path);

        $this->actingAs($admin)->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseMissing('mitra', ['id' => $partner->id]);
        Storage::disk('public')->assertMissing($partner->logo_path);
    }

    public function test_admin_can_manage_consultations_and_site_settings(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $consultation = Consultation::create([
            'nama' => 'Budi Santoso',
            'whatsapp' => '08123456789',
            'jenis_acara' => 'Konser Musik',
            'estimasi_peserta' => 1000,
            'catatan' => 'Butuh panggung rigging',
            'status' => 'baru',
        ]);

        $this->actingAs($admin)->get(route('admin.consultations.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.consultations.status', $consultation), [
            'status' => 'diproses',
        ])->assertRedirect();

        $this->assertSame('diproses', $consultation->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.consultations.destroy', $consultation))
            ->assertRedirect();
        $this->assertDatabaseMissing('konsultasi', ['id' => $consultation->id]);

        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_nama' => 'Bright Pantura',
            'site_tagline' => 'Event Production Partner',
            'site_logo' => UploadedFile::fake()->image('site-logo.png', 400, 120),
            'bento_gambar' => UploadedFile::fake()->image('bento.jpg', 1600, 900),
            'footer_copyright' => '2026 Bright Pantura',
            'footer_banner_judul' => 'Siap Gelar Event?',
            'footer_banner_subjudul' => 'Hubungi tim kami.',
            'footer_deskripsi' => 'Partner produksi event terbaik.',
            'footer_telepon' => '08123456789',
            'footer_email' => 'halo@brightpantura.id',
            'footer_alamat' => 'Pekalongan, Jawa Tengah',
            'hero_badge' => 'Event Organizer',
            'hero_judul' => 'Produksi Event Profesional',
            'hero_deskripsi' => 'Solusi lengkap acara Anda.',
            'hero_cta' => 'Konsultasi Sekarang',
            'bento_penghematan' => '30%',
            'bento_persen_rab' => 'Efisien',
            'bento_penghematan_ket' => 'Hemat anggaran produksi',
            'bento_izin_judul' => 'Perizinan Lengkap',
            'bento_izin_ket' => 'Aman dan legal',
            'bento_monitor_badge' => 'Live',
            'bento_monitor_id' => 'BP-01',
            'bento_vendor_count' => '50+ Vendor',
            'bento_ketepatan' => '99%',
            'bento_ketepatan_ket' => 'Tepat waktu',
            'bento_repeat_judul' => 'Klien Puas',
            'bento_repeat_ket' => 'Repeat order tinggi',
            'bento_kapasitas' => '10.000+',
            'bento_slot_status' => 'Tersedia',
            'bento_kota' => 'Jawa Tengah',
            'bento_harga_mulai' => 'Rp5 Juta',
            'bento_harga_ket' => 'Fleksibel sesuai kebutuhan',
            'layanan_judul' => 'Layanan Kami',
            'layanan_deskripsi' => 'Layanan produksi lengkap.',
            'catalog_judul' => 'Katalog Peralatan',
            'catalog_deskripsi' => 'Peralatan berkualitas.',
            'galeri_judul' => 'Galeri Event',
            'galeri_deskripsi' => 'Dokumentasi acara.',
            'mitra_judul' => 'Mitra Kami',
            'mitra_deskripsi' => 'Dipercaya berbagai brand.',
            'konsultasi_judul' => 'Mulai Konsultasi',
            'konsultasi_deskripsi' => 'Diskusikan acara Anda.',
            'konsultasi_poin_1' => 'Respon cepat',
            'konsultasi_poin_2' => 'RAB transparan',
            'konsultasi_poin_3' => 'Tim berpengalaman',
        ])->assertRedirect();

        $this->assertDatabaseHas('pengaturan_situs', ['kunci' => 'site_nama', 'nilai' => 'Bright Pantura']);
    }
}
