<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'short_description',
    'description',
    'price',
    'image_path',
    'image_alt',
    'is_available',
    'is_featured',
    'label',
    'sort_order',
])]
class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(
            fn (): string => 'Rp '.number_format((float) $this->price, 0, ',', '.'),
        );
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
     * @param  Builder<Menu>  $query
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_available', true);
    }

    /**
     * @param  Builder<Menu>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Menu>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Order menus by their category order, then their own order.
     *
     * @param  Builder<Menu>  $query
     */
    public function scopeOrderedByCategory(Builder $query): void
    {
        $query->join('categories', 'categories.id', '=', 'menus.category_id')
            ->select('menus.*')
            ->orderBy('categories.sort_order')
            ->orderBy('menus.sort_order')
            ->orderBy('menus.name');
    }
}
