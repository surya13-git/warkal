<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public const STORE_NAME = 'store_name';

    public const TAGLINE = 'tagline';

    public const ADDRESS = 'address';

    public const PLUS_CODE = 'plus_code';

    public const WHATSAPP = 'whatsapp';

    public const PHONE = 'phone';

    public const EMAIL = 'email';

    public const INSTAGRAM = 'instagram';

    public const MAPS_URL = 'maps_url';

    public const MAPS_EMBED_URL = 'maps_embed_url';

    public const META_TITLE = 'meta_title';

    public const META_DESCRIPTION = 'meta_description';

    public const ABOUT_TEXT = 'about_text';

    public const HERO_IMAGE_PATH = 'hero_image_path';

    public const HERO_IMAGE_MOBILE_PATH = 'hero_image_mobile_path';

    public const HERO_IMAGE_ALT = 'hero_image_alt';

    public const LOGO_PATH = 'logo_path';

    public const FAVICON_PATH = 'favicon_path';

    public const FOOTER_TEXT = 'footer_text';

    public const IS_TEMPORARILY_CLOSED = 'is_temporarily_closed';

    public const CLOSED_NOTE = 'closed_note';

    public const DELIVERY_FEE = 'delivery_fee';

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        return filled($value) ? (string) $value : $default;
    }

    public static function put(string $key, ?string $value): self
    {
        return static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function isTemporarilyClosed(): bool
    {
        return static::get(self::IS_TEMPORARILY_CLOSED) === '1';
    }
}
