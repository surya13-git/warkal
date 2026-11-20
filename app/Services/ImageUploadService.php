<?php

namespace App\Services;

use App\Support\StoredImage;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ImageUploadService
{
    public const DISK = 'public';

    public const DEFAULT_DIMENSION = 1600;

    public const THUMBNAIL_DIMENSION = 640;

    /**
     * Widths generated for responsive srcset attributes.
     *
     * @var list<int>
     */
    public const RESPONSIVE_WIDTHS = [640, 1024, 1600];

    public const DEFAULT_QUALITY = 90;

    public const SHARP_QUALITY = 95;

    /**
     * Convert an uploaded image to WebP and store it on the public disk.
     *
     * The original upload is never persisted: only the generated WebP file
     * (and an optional WebP thumbnail) remains in storage.
     */
    public function store(
        UploadedFile $file,
        string $directory,
        int $maxDimension = self::DEFAULT_DIMENSION,
        int $quality = self::DEFAULT_QUALITY,
        bool $withThumbnail = true,
    ): StoredImage {
        $source = $this->readSource($file);
        $source = $this->applyExifOrientation($source, $file);

        $directory = trim($directory, '/');
        $filename = Str::uuid()->toString();

        $longest = max(imagesx($source), imagesy($source));
        $effectiveMax = min($maxDimension, $longest);

        $resized = $this->resize($source, $maxDimension);
        $thumbnail = $withThumbnail ? $this->resize($source, self::THUMBNAIL_DIMENSION) : null;

        $responsiveCanvases = [];
        $responsivePaths = [];

        foreach (self::RESPONSIVE_WIDTHS as $responsiveWidth) {
            if ($responsiveWidth >= $effectiveMax) {
                continue;
            }

            $responsiveCanvases[] = $this->resize($source, $responsiveWidth);
            $responsivePaths[] = "{$directory}/{$filename}-{$responsiveWidth}w.webp";
        }

        $path = "{$directory}/{$filename}.webp";
        $thumbnailPath = $withThumbnail ? "{$directory}/{$filename}-thumb.webp" : null;

        Storage::disk(self::DISK)->makeDirectory($directory);

        $this->writeWebp($resized, Storage::disk(self::DISK)->path($path), $quality);

        if ($thumbnail !== null && $thumbnailPath !== null) {
            $this->writeWebp($thumbnail, Storage::disk(self::DISK)->path($thumbnailPath), $quality);
        }

        foreach ($responsiveCanvases as $index => $canvas) {
            $this->writeWebp($canvas, Storage::disk(self::DISK)->path($responsivePaths[$index]), $quality);
        }

        $image = new StoredImage(
            path: $path,
            thumbnailPath: $thumbnailPath,
            width: imagesx($resized),
            height: imagesy($resized),
        );

        $this->destroy($source, $resized, $thumbnail, ...$responsiveCanvases);

        return $image;
    }

    /**
     * Delete an image and its generated thumbnail from the public disk.
     */
    public function delete(?string $path, ?string $thumbnailPath = null): void
    {
        if (blank($path)) {
            return;
        }

        Cache::forget('image_srcset:'.md5((string) $path));

        $files = [$path, $thumbnailPath ?? $this->thumbnailPathFor($path)];

        foreach (self::RESPONSIVE_WIDTHS as $width) {
            $files[] = Str::replaceLast('.webp', "-{$width}w.webp", $path);
        }

        foreach (array_unique(array_filter($files)) as $file) {
            Storage::disk(self::DISK)->delete($file);
        }
    }

    /**
     * Build a responsive srcset string for a stored WebP image.
     */
    public function srcsetFor(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $cacheKey = 'image_srcset:'.md5((string) $path);

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($path): ?string {
            $disk = Storage::disk(self::DISK);

            if (! $disk->exists($path)) {
                return null;
            }

            $info = @getimagesize($disk->path($path));
            $mainWidth = is_array($info) ? (int) $info[0] : 0;

            $entries = [];

            foreach (self::RESPONSIVE_WIDTHS as $width) {
                $variant = Str::replaceLast('.webp', "-{$width}w.webp", $path);

                if ($disk->exists($variant)) {
                    $entries[] = $disk->url($variant).' '.$width.'w';
                }
            }

            if ($mainWidth > 0) {
                $entries[] = $disk->url($path).' '.$mainWidth.'w';
            }

            return $entries === [] ? null : implode(', ', $entries);
        });
    }

    /**
     * Derive the thumbnail path for a stored WebP image.
     */
    public function thumbnailPathFor(?string $path): ?string
    {
        if (blank($path) || ! Str::endsWith($path, '.webp')) {
            return null;
        }

        return Str::replaceLast('.webp', '-thumb.webp', $path);
    }

    private function readSource(UploadedFile $file): GdImage
    {
        $contents = @file_get_contents((string) $file->getRealPath());
        $image = is_string($contents) ? @imagecreatefromstring($contents) : false;

        if (! $image instanceof GdImage) {
            throw ValidationException::withMessages([
                'image' => 'Gambar tidak dapat diproses. Coba simpan ulang sebagai JPG atau PNG.',
            ]);
        }

        if (function_exists('imagepalettetotruecolor')) {
            @imagepalettetotruecolor($image);
        }

        return $image;
    }

    private function applyExifOrientation(GdImage $image, UploadedFile $file): GdImage
    {
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $exif = @exif_read_data((string) $file->getRealPath());
        $orientation = (int) ($exif['Orientation'] ?? 1);

        if ($orientation <= 1 || $orientation > 8) {
            return $image;
        }

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            @imageflip($image, in_array($orientation, [2, 5], true) ? IMG_FLIP_HORIZONTAL : IMG_FLIP_VERTICAL);
        }

        $angle = match ($orientation) {
            3, 4 => 180,
            5, 6 => -90,
            7, 8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);

        if (! $rotated instanceof GdImage) {
            return $image;
        }

        return $rotated;
    }

    private function resize(GdImage $source, int $maxDimension): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $longest = max($width, $height);

        $targetWidth = $width;
        $targetHeight = $height;

        if ($longest > $maxDimension) {
            $ratio = $maxDimension / $longest;
            $targetWidth = max(1, (int) round($width * $ratio));
            $targetHeight = max(1, (int) round($height * $ratio));
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        imagealphablending($canvas, true);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        return $canvas;
    }

    private function writeWebp(GdImage $image, string $absolutePath, int $quality): void
    {
        $written = @imagewebp($image, $absolutePath, $quality);

        if ($written !== true) {
            throw ValidationException::withMessages([
                'image' => 'Gambar gagal dikonversi ke WebP. Coba unggah gambar lain.',
            ]);
        }
    }

    private function destroy(?GdImage ...$images): void
    {
        foreach ($images as $image) {
            if ($image instanceof GdImage) {
                @imagedestroy($image);
            }
        }
    }
}
