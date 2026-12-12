<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\SupportedImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hasDesktopHero = $this->hasFile('hero_image')
            || (filled(SiteSetting::get(SiteSetting::HERO_IMAGE_PATH)) && ! $this->boolean('remove_hero_image'));
        $hasMobileHero = $this->hasFile('hero_image_mobile')
            || (filled(SiteSetting::get(SiteSetting::HERO_IMAGE_MOBILE_PATH)) && ! $this->boolean('remove_hero_image_mobile'));
        $hasHero = $hasDesktopHero || $hasMobileHero;

        return [
            'store_name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'about_text' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'plus_code' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'maps_url' => ['nullable', 'url', 'starts_with:https://', 'max:500'],
            'maps_embed_url' => [
                'nullable',
                'url',
                'max:1000',
                'regex:/^https:\/\/(www\.|maps\.)?google\.com\/maps(\/|\?)/',
            ],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'footer_text' => ['nullable', 'string', 'max:160'],

            'delivery_fee' => ['required', 'integer', 'min:0', 'max:1000000'],

            'hero_image' => ['nullable', 'file', 'max:5120', new SupportedImage],
            'hero_image_mobile' => ['nullable', 'file', 'max:5120', new SupportedImage],
            'hero_image_alt' => ['nullable', 'string', 'max:160', Rule::requiredIf($hasHero)],
            'logo' => ['nullable', 'file', 'max:5120', new SupportedImage],
            'favicon' => ['nullable', 'file', 'max:5120', new SupportedImage],

            'remove_hero_image' => ['sometimes', 'boolean'],
            'remove_logo' => ['sometimes', 'boolean'],
            'remove_favicon' => ['sometimes', 'boolean'],

            'is_temporarily_closed' => ['sometimes', 'boolean'],
            'closed_note' => [
                'nullable',
                'string',
                'max:160',
                Rule::requiredIf(fn (): bool => $this->boolean('is_temporarily_closed')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_image_alt.required' => 'Alt text wajib diisi saat ada foto hero.',
            'closed_note.required' => 'Tulis alasan atau catatan saat mengaktifkan tutup sementara.',
            'maps_url.starts_with' => 'Tautan lokasi harus dimulai dengan https://.',
            'maps_embed_url.regex' => 'Tempelkan URL embed resmi Google Maps (https://www.google.com/maps/...).',
            'delivery_fee.required' => 'Isi ongkir antar, gunakan 0 untuk gratis.',
            'delivery_fee.integer' => 'Ongkir antar harus berupa angka bulat.',
            'delivery_fee.min' => 'Ongkir antar tidak boleh negatif.',
            'delivery_fee.max' => 'Ongkir antar maksimal Rp 1.000.000.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_temporarily_closed' => $this->boolean('is_temporarily_closed'),
            'remove_hero_image' => $this->boolean('remove_hero_image'),
            'remove_hero_image_mobile' => $this->boolean('remove_hero_image_mobile'),
            'remove_logo' => $this->boolean('remove_logo'),
            'remove_favicon' => $this->boolean('remove_favicon'),
        ]);
    }
}
