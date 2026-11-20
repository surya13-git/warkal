<?php

namespace App\Support;

final readonly class StoredImage
{
    public function __construct(
        public string $path,
        public ?string $thumbnailPath = null,
        public int $width = 0,
        public int $height = 0,
    ) {}
}
