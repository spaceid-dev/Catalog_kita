<?php

namespace Tests\Unit;

use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadServiceTest extends TestCase
{
    public function test_it_converts_uploaded_image_to_webp_and_resizes_large_images(): void
    {
        Storage::fake('public');

        $service = new ImageUploadService();
        $file = UploadedFile::fake()->image('produk.jpg', 2400, 1200);

        $path = $service->upload($file, 'katalog');

        $this->assertStringStartsWith('katalog/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        $storedContents = Storage::disk('public')->get($path);
        $imageInfo = getimagesizefromstring($storedContents);

        $this->assertNotFalse($imageInfo);
        $this->assertSame(1600, $imageInfo[0]);
        $this->assertSame(800, $imageInfo[1]);
        $this->assertSame('image/webp', $imageInfo['mime']);
    }

    public function test_it_keeps_svg_files_as_is(): void
    {
        Storage::fake('public');

        $service = new ImageUploadService();
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');

        $path = $service->upload($svg, 'settings');

        $this->assertStringStartsWith('settings/', $path);
        $this->assertStringEndsWith('.svg', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_it_uploads_converted_webp_to_cloudinary_when_configured(): void
    {
        config()->set('services.cloudinary', [
            'cloud_name' => 'demo-cloud',
            'api_key' => 'demo-key',
            'api_secret' => 'demo-secret',
            'folder' => 'bright-pantura',
        ]);

        Http::fake([
            'https://api.cloudinary.com/v1_1/demo-cloud/image/upload' => Http::response([
                'secure_url' => 'https://res.cloudinary.com/demo-cloud/image/upload/v1/bright-pantura/galeri/test.webp',
            ], 200),
        ]);

        $service = new ImageUploadService();
        $file = UploadedFile::fake()->image('event.jpg', 1200, 800);

        $url = $service->upload($file, 'galeri');

        $this->assertSame(
            'https://res.cloudinary.com/demo-cloud/image/upload/v1/bright-pantura/galeri/test.webp',
            $url
        );

        Http::assertSent(fn ($request) => $request->url() === 'https://api.cloudinary.com/v1_1/demo-cloud/image/upload'
            && str_contains($request->body(), 'name="format"')
            && str_contains($request->body(), 'webp'));
    }

    public function test_it_throws_exception_instead_of_falling_back_to_tmp_on_vercel(): void
    {
        config()->set('services.cloudinary', [
            'cloud_name' => 'demo-cloud',
            'api_key' => 'demo-key',
            'api_secret' => 'demo-secret',
            'folder' => 'bright-pantura',
        ]);

        Http::fake([
            'https://api.cloudinary.com/v1_1/demo-cloud/image/upload' => Http::response(['error' => 'failed'], 500),
        ]);

        $_ENV['VERCEL'] = '1';

        try {
            $this->expectException(\RuntimeException::class);

            $service = new ImageUploadService();
            $file = UploadedFile::fake()->image('etalase.jpg', 1200, 800);
            $service->upload($file, 'katalog');
        } finally {
            unset($_ENV['VERCEL']);
        }
    }
}
