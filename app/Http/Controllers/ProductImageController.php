<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /**
     * Sajikan gambar produk yang tersimpan di database.
     */
    public function show(Request $request, ProductImage $productImage)
    {
        $etag = '"pi-'.$productImage->id.'-'.($productImage->updated_at?->timestamp ?? 0).'"';

        if ($request->headers->get('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        $stored = $productImage->data()->first();

        abort_unless($stored && $stored->data !== null, 404);

        $bytes = base64_decode($stored->data, true);
        unset($stored);

        abort_if($bytes === false || $bytes === '', 404);

        $mimeType = in_array($productImage->mime_type, self::ALLOWED_MIME_TYPES, true)
            ? $productImage->mime_type
            : 'image/jpeg';

        return response($bytes, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => (string) strlen($bytes),
            'ETag' => $etag,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
