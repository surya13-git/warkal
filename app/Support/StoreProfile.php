<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final readonly class StoreProfile
{
    public function __construct(
        public string $name,
        public string $tagline,
        public string $address,
        public ?string $plusCode,
        public ?string $whatsapp,
        public ?string $phone,
        public ?string $email,
        public ?string $instagram,
        public ?string $mapsUrl,
        public ?string $mapsEmbedUrl,
        public string $metaTitle,
        public string $metaDescription,
        public ?string $aboutText,
        public ?string $heroImagePath,
        public ?string $heroImageMobilePath,
        public ?string $heroImageAlt,
        public ?string $logoPath,
        public ?string $faviconPath,
        public string $footerText,
        public int $deliveryFee,
    ) {}

    public static function fromSettings(): self
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        return new self(
            name: (string) ($settings[SiteSetting::STORE_NAME] ?? 'Warkop Kali Majenang'),
            tagline: (string) ($settings[SiteSetting::TAGLINE] ?? 'Ngopi santai, cerita panjang.'),
            address: (string) ($settings[SiteSetting::ADDRESS] ?? ''),
            plusCode: $settings[SiteSetting::PLUS_CODE] ?? null,
            whatsapp: $settings[SiteSetting::WHATSAPP] ?? null,
            phone: $settings[SiteSetting::PHONE] ?? null,
            email: $settings[SiteSetting::EMAIL] ?? null,
            instagram: $settings[SiteSetting::INSTAGRAM] ?? null,
            mapsUrl: $settings[SiteSetting::MAPS_URL] ?? null,
            mapsEmbedUrl: $settings[SiteSetting::MAPS_EMBED_URL] ?? null,
            metaTitle: (string) ($settings[SiteSetting::META_TITLE] ?? 'Warkop Kali Majenang'),
            metaDescription: (string) ($settings[SiteSetting::META_DESCRIPTION] ?? ''),
            aboutText: $settings[SiteSetting::ABOUT_TEXT] ?? null,
            heroImagePath: $settings[SiteSetting::HERO_IMAGE_PATH] ?? null,
            heroImageMobilePath: $settings[SiteSetting::HERO_IMAGE_MOBILE_PATH] ?? null,
            heroImageAlt: $settings[SiteSetting::HERO_IMAGE_ALT] ?? null,
            logoPath: $settings[SiteSetting::LOGO_PATH] ?? null,
            faviconPath: $settings[SiteSetting::FAVICON_PATH] ?? null,
            footerText: (string) ($settings[SiteSetting::FOOTER_TEXT] ?? 'Dibuat untuk dinikmati pelan-pelan.'),
            deliveryFee: max(0, (int) ($settings[SiteSetting::DELIVERY_FEE] ?? 0)),
        );
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        if (blank($this->whatsapp)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.Str::substr($digits, 1);
        }

        $url = 'https://wa.me/'.$digits;

        return filled($message)
            ? $url.'?text='.rawurlencode((string) $message)
            : $url;
    }

    public function instagramUrl(): ?string
    {
        if (blank($this->instagram)) {
            return null;
        }

        return Str::startsWith($this->instagram, ['http://', 'https://'])
            ? $this->instagram
            : 'https://instagram.com/'.ltrim($this->instagram, '@');
    }

    public function heroImageUrl(): ?string
    {
        if (filled($this->heroImagePath)) {
            return Storage::disk('public')->url($this->heroImagePath);
        }

        return filled($this->heroImageMobilePath)
            ? Storage::disk('public')->url($this->heroImageMobilePath)
            : null;
    }

    public function heroImageMobileUrl(): ?string
    {
        return filled($this->heroImageMobilePath)
            ? Storage::disk('public')->url($this->heroImageMobilePath)
            : null;
    }

    public function logoUrl(): ?string
    {
        return filled($this->logoPath)
            ? Storage::disk('public')->url($this->logoPath)
            : null;
    }

    public function faviconUrl(): ?string
    {
        return filled($this->faviconPath)
            ? Storage::disk('public')->url($this->faviconPath)
            : null;
    }

    public function phoneUrl(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->phone) ?? '';

        return $digits === '' ? null : 'tel:'.$digits;
    }
}
