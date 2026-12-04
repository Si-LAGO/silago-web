<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use RuntimeException;

class ProductImageService
{
    private const MAX_DIMENSION = 1280;

    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /**
     * Simpan gambar produk ke database (PostgreSQL/Supabase), bukan ke disk
     * lokal Render yang bersifat ephemeral. Gambar besar otomatis dikompresi
     * untuk menghemat memori, bandwidth, dan ukuran database.
     */
    public function create(Product $product, UploadedFile $file, int $sortOrder = 0): ProductImage
    {
        $realPath = $file->getRealPath();
        if ($realPath === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        $mimeType = $this->mimeType($file);
        $contents = file_get_contents($realPath);
        if ($contents === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        // Kompresi gambar > 150 KB agar payload DB dan memori respons minimal.
        if (strlen($contents) > 150 * 1024 && extension_loaded('gd')) {
            try {
                $manager = ImageManager::usingDriver(GdDriver::class);
                $decoded = $manager->decodePath($realPath);
                $decoded->scaleDown(width: self::MAX_DIMENSION, height: self::MAX_DIMENSION);
                $encoded = $decoded->encodeUsingMediaType('image/webp', quality: 82);
                $compressed = (string) $encoded;

                if ($compressed !== '' && strlen($compressed) < strlen($contents)) {
                    $contents = $compressed;
                    $mimeType = 'image/webp';
                }
            } catch (\Throwable) {
                // Fallback aman ke bytes asli jika driver GD tidak mendukung format tertentu.
            }
        }

        $image = $product->images()->create([
            'image_path' => '',
            'has_data' => true,
            'mime_type' => $mimeType,
            'sort_order' => $sortOrder,
        ]);

        $image->data()->create([
            'data' => base64_encode($contents),
        ]);

        return $image;
    }

    /**
     * Hapus gambar beserta data dan file lama (jika masih ada di disk).
     */
    public function delete(ProductImage $image): void
    {
        if ($image->image_path && ! str_starts_with($image->image_path, 'http://') && ! str_starts_with($image->image_path, 'https://')) {
            $path = ltrim($image->image_path, '/');
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $image->data()->delete();
        $image->delete();
    }

    private function mimeType(UploadedFile $file): string
    {
        $detected = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/jpeg';

        return in_array($detected, self::ALLOWED_MIME_TYPES, true)
            ? $detected
            : 'image/jpeg';
    }
}
