<?php

namespace Tests\Feature;

use App\Models\CatalogItem;
use App\Models\Consultation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LandingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_seeded_sections(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bright Pantura');
        $response->assertSee('Corporate Summit & Townhall');
        $response->assertSee('TechForward Annual Summit 2026');
        $response->assertSee('Lihat Semua Dokumentasi');
        $response->assertSee('NexaPay');
    }

    public function test_gallery_page_renders_and_filters_by_category(): void
    {
        $this->seed();

        $this->get('/galeri')
            ->assertStatus(200)
            ->assertSee('TechForward Annual Summit 2026')
            ->assertSee('Senja Bermusik Festival');

        $this->get('/galeri?kategori=Festival+Musik')
            ->assertStatus(200)
            ->assertSee('Senja Bermusik Festival')
            ->assertDontSee('TechForward Annual Summit 2026');
    }

    public function test_service_detail_page_displays_scope_and_crew(): void
    {
        $this->seed();

        $this->get('/layanan/konferensi-seminar-korporat')
            ->assertStatus(200)
            ->assertSee('Konferensi &amp; Seminar Korporat', false)
            ->assertSee('Cakupan Pekerjaan & Teknis', false)
            ->assertSee('Show Director');

        $this->get('/layanan/tidak-ada')->assertStatus(404);
    }

    public function test_public_can_submit_consultation_brief_with_uuid(): void
    {
        $response = $this->postJson('/konsultasi', [
            'nama' => 'Budi Santoso',
            'whatsapp' => '081299988877',
            'jenis_acara' => 'Konferensi / Seminar',
            'estimasi_peserta' => 250,
            'catatan' => 'Acara di Bandung bulan depan.',
        ]);

        $response->assertCreated();

        $consultation = Consultation::where('nama', 'Budi Santoso')->first();
        $this->assertNotNull($consultation);
        $this->assertTrue(Str::isUuid($consultation->id));
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_login_form_has_empty_username_field(): void
    {
        $response = $this->get('/admin/login');
        $response->assertOk();
        $response->assertDontSee('admin@kalaruang.live');
        $response->assertDontSee('value="bright"', false);
    }

    public function test_admin_can_login_and_manage_services_and_catalog(): void
    {
        $this->seed();
        $admin = User::where('email', 'bright')->firstOrFail();

        $this->post('/admin/login', [
            'email' => 'bright',
            'password' => 'bright',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)
            ->put(route('admin.account.update'), [
                'name' => 'Admin Baru',
                'email' => 'bright_admin',
                'current_password' => 'bright',
                'new_password' => 'secret123',
                'new_password_confirmation' => 'secret123',
            ])
            ->assertRedirect();

        $admin->refresh();
        $this->assertSame('bright_admin', $admin->email);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('secret123', $admin->password));

        $this->actingAs($admin)
            ->post('/admin/services', [
                'judul' => 'Roadshow Daerah',
                'deskripsi' => 'Produksi acara roadshow multi kota.',
                'deskripsi_lengkap' => 'Penanganan panggung dan audio untuk roadshow.',
                'cakupan_teknis_text' => "Panggung portabel\nAudio line array",
                'tim_terlibat_text' => 'Stage Manager, Sound Engineer',
                'ikon' => 'rocket',
                'label_tautan' => 'Lihat Detail',
                'is_aktif' => true,
                'urutan' => 9,
            ])
            ->assertRedirect('/admin/services');

        $service = Service::where('judul', 'Roadshow Daerah')->first();
        $this->assertNotNull($service);
        $this->assertTrue(Str::isUuid($service->id));
        $this->assertSame('roadshow-daerah', $service->slug);
        $this->assertSame(['Panggung portabel', 'Audio line array'], $service->cakupan_teknis);
        $this->assertSame(['Stage Manager', 'Sound Engineer'], $service->tim_terlibat);

        $this->actingAs($admin)
            ->post('/admin/catalogs', [
                'kode_sku' => 'CAT-99',
                'kategori' => 'paket',
                'judul' => 'Paket Roadshow Nusantara',
                'deskripsi' => 'Paket lengkap roadshow 5 kota.',
                'spesifikasi' => '500 Pax · Full Rigging',
                'harga' => 55000000,
                'is_aktif' => true,
                'urutan' => 10,
            ])
            ->assertRedirect('/admin/catalogs');

        $catalog = CatalogItem::where('kode_sku', 'CAT-99')->first();
        $this->assertNotNull($catalog);
        $this->assertTrue(Str::isUuid($catalog->id));
    }
}
