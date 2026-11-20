<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'image_path', 'image_alt', 'sort_order', 'is_active'])]
class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => filled($this->image_path)
                ? Storage::disk('public')->url($this->image_path)
                : null,
        );
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->image_path)) {
                return null;
            }

            $thumbnail = app(ImageUploadService::class)->thumbnailPathFor($this->image_path);

            return $thumbnail !== null && Storage::disk('public')->exists($thumbnail)
                ? Storage::disk('public')->url($thumbnail)
                : $this->image_url;
        });
    }

    /**
     * @param  Builder<Gallery>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<Gallery>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
