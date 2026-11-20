<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class SupportedImage implements ValidationRule
{
    /**
     * MIME types accepted by the WebP conversion pipeline.
     *
     * @var array<int, string>
     */
    public const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/bmp',
        'image/x-ms-bmp',
        'image/webp',
        'image/avif',
    ];

    public const MAX_DIMENSION = 6000;

    public function __construct(private int $maxDimension = self::MAX_DIMENSION) {}

    /**
     * Validate that the upload is a supported raster image within dimension limits.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            $fail('Berkas gambar tidak valid.');

            return;
        }

        if (! $value->isValid()) {
            $fail('Gambar gagal diunggah. Coba pilih ulang berkas.');

            return;
        }

        $mimeType = (string) $value->getMimeType();

        if (! in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            $fail('Format gambar harus JPG, PNG, GIF, BMP, WebP, atau AVIF. SVG dan HEIC tidak didukung.');

            return;
        }

        $size = @getimagesize($value->getRealPath());

        if ($size === false || $size[0] < 1 || $size[1] < 1) {
            $fail('Gambar tidak dapat dibaca. Coba simpan ulang sebagai JPG atau PNG.');

            return;
        }

        if ($size[0] > $this->maxDimension || $size[1] > $this->maxDimension) {
            $fail("Dimensi gambar maksimal {$this->maxDimension} px pada sisi terpanjang.");
        }
    }
}
