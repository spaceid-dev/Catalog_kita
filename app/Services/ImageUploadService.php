<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    private const MAX_WIDTH = 1600;

    private const WEBP_QUALITY = 82;

    public function upload(UploadedFile $file, string $directory): string
    {
        try {
            $converted = $this->convertToWebp($file);
        } catch (\Throwable) {
            $converted = null;
        }

        $directory = trim($directory, '/');
        $isVercel = isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']);

        if ($this->isCloudinaryConfigured()) {
            $cloudinaryUrl = $this->uploadToCloudinary($file, $directory, $converted);
            if ($cloudinaryUrl !== null) {
                return $cloudinaryUrl;
            }

            if ($isVercel) {
                throw new \RuntimeException('Gagal mengupload foto ke Cloudinary. Silakan coba lagi atau perkecil ukuran foto.');
            }
        } elseif ($isVercel) {
            throw new \RuntimeException('Konfigurasi Cloudinary belum lengkap di Vercel Environment Variables.');
        }

        if ($converted === null) {
            return $file->store($directory, 'public');
        }

        $path = ($directory !== '' ? $directory.'/' : '').Str::uuid().'.webp';

        Storage::disk('public')->put($path, $converted);

        return $path;
    }

    public function deleteIfLocal(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function isCloudinaryConfigured(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    private function uploadToCloudinary(UploadedFile $file, string $directory, ?string $webpContent): ?string
    {
        $cloudName = (string) config('services.cloudinary.cloud_name');
        $apiKey = (string) config('services.cloudinary.api_key');
        $apiSecret = (string) config('services.cloudinary.api_secret');
        $rootFolder = trim((string) config('services.cloudinary.folder', 'bright-pantura'), '/');

        $folder = trim($rootFolder.($directory !== '' ? '/'.$directory : ''), '/');
        $timestamp = time();

        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $isSvg = $mime === 'image/svg+xml' || $extension === 'svg';

        $paramsToSign = [
            'folder' => $folder,
            'timestamp' => $timestamp,
        ];

        // Force Cloudinary server-side WebP conversion for non-SVG images so uploads are always lightweight even without PHP GD WebP
        if (! $isSvg) {
            $paramsToSign['format'] = 'webp';
        }

        ksort($paramsToSign);

        $signatureBase = collect($paramsToSign)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');
        $signature = sha1($signatureBase.$apiSecret);

        $filename = $webpContent !== null
            ? Str::uuid().'.webp'
            : Str::uuid().'.'.$extension;

        $contents = $webpContent ?? file_get_contents($file->getRealPath());
        if ($contents === false) {
            return null;
        }

        $payload = array_merge($paramsToSign, [
            'api_key' => $apiKey,
            'signature' => $signature,
        ]);

        try {
            $response = Http::timeout(25)
                ->retry(2, 400, throw: false)
                ->attach('file', $contents, $filename)
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", $payload);

            if ($response->successful() && filled($response->json('secure_url'))) {
                return (string) $response->json('secure_url');
            }

            Log::warning('Cloudinary upload failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Cloudinary upload exception.', [
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    private function convertToWebp(UploadedFile $file): ?string
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return null;
        }

        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower($file->getClientOriginalExtension());

        if ($mime === 'image/svg+xml' || $extension === 'svg') {
            return null;
        }

        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            return null;
        }

        $image = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/gif' => @imagecreatefromgif($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
            default => false,
        };

        if (! $image) {
            return null;
        }

        // Handle EXIF orientation for JPEG photos from phones/cameras
        if (in_array($mime, ['image/jpeg', 'image/jpg'], true) && function_exists('exif_read_data')) {
            $exif = @exif_read_data($realPath);
            $orientation = $exif['Orientation'] ?? null;
            $rotated = match ($orientation) {
                3 => imagerotate($image, 180, 0),
                6 => imagerotate($image, -90, 0),
                8 => imagerotate($image, 90, 0),
                default => false,
            };
            if ($rotated !== false) {
                imagedestroy($image);
                $image = $rotated;
            }
        }

        // Convert palette images (e.g. PNG-8 / GIF) to truecolor so imagewebp supports alpha cleanly
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, true);
        imagesavealpha($image, true);

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > self::MAX_WIDTH) {
            $newWidth = self::MAX_WIDTH;
            $newHeight = (int) round(($height / $width) * $newWidth);

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        ob_start();
        $success = imagewebp($image, null, self::WEBP_QUALITY);
        $webpContent = ob_get_clean();
        imagedestroy($image);

        if (! $success || $webpContent === false || $webpContent === '') {
            return null;
        }

        return $webpContent;
    }
}
