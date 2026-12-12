<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::query()->pluck('value', 'key'),
        ]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach ([
            SiteSetting::STORE_NAME,
            SiteSetting::TAGLINE,
            SiteSetting::ABOUT_TEXT,
            SiteSetting::ADDRESS,
            SiteSetting::PLUS_CODE,
            SiteSetting::WHATSAPP,
            SiteSetting::PHONE,
            SiteSetting::EMAIL,
            SiteSetting::INSTAGRAM,
            SiteSetting::MAPS_URL,
            SiteSetting::MAPS_EMBED_URL,
            SiteSetting::META_TITLE,
            SiteSetting::META_DESCRIPTION,
            SiteSetting::FOOTER_TEXT,
        ] as $key) {
            SiteSetting::put($key, $data[$key] ?? null);
        }

        SiteSetting::put(SiteSetting::DELIVERY_FEE, (string) (int) $data['delivery_fee']);

        $this->syncImage(
            request: $request,
            fileKey: 'hero_image',
            removeKey: 'remove_hero_image',
            settingKey: SiteSetting::HERO_IMAGE_PATH,
            directory: 'site',
            maxDimension: ImageUploadService::DEFAULT_DIMENSION,
            quality: ImageUploadService::DEFAULT_QUALITY,
        );

        $this->syncImage(
            request: $request,
            fileKey: 'hero_image_mobile',
            removeKey: 'remove_hero_image_mobile',
            settingKey: SiteSetting::HERO_IMAGE_MOBILE_PATH,
            directory: 'site',
            maxDimension: ImageUploadService::DEFAULT_DIMENSION,
            quality: ImageUploadService::DEFAULT_QUALITY,
        );

        $this->syncImage(
            request: $request,
            fileKey: 'logo',
            removeKey: 'remove_logo',
            settingKey: SiteSetting::LOGO_PATH,
            directory: 'site',
            maxDimension: 512,
            quality: ImageUploadService::SHARP_QUALITY,
        );

        $this->syncImage(
            request: $request,
            fileKey: 'favicon',
            removeKey: 'remove_favicon',
            settingKey: SiteSetting::FAVICON_PATH,
            directory: 'site',
            maxDimension: 256,
            quality: ImageUploadService::SHARP_QUALITY,
        );

        SiteSetting::put(SiteSetting::HERO_IMAGE_ALT, $data['hero_image_alt'] ?? null);

        $temporarilyClosed = (bool) ($data['is_temporarily_closed'] ?? false);

        SiteSetting::put(SiteSetting::IS_TEMPORARILY_CLOSED, $temporarilyClosed ? '1' : '0');
        SiteSetting::put(SiteSetting::CLOSED_NOTE, $temporarilyClosed ? ($data['closed_note'] ?? null) : null);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan berhasil disimpan.');
    }

    private function syncImage(
        SiteSettingRequest $request,
        string $fileKey,
        string $removeKey,
        string $settingKey,
        string $directory,
        int $maxDimension,
        int $quality,
    ): void {
        $current = SiteSetting::get($settingKey);

        if ($request->hasFile($fileKey)) {
            $this->images->delete($current);

            $stored = $this->images->store(
                $request->file($fileKey),
                $directory,
                maxDimension: $maxDimension,
                quality: $quality,
                withThumbnail: false,
            );

            SiteSetting::put($settingKey, $stored->path);

            return;
        }

        if ($request->boolean($removeKey)) {
            $this->images->delete($current);
            SiteSetting::put($settingKey, null);
        }
    }
}
