<?php

namespace App\Http\Requests\Admin;

use App\Models\Menu;
use App\Rules\SupportedImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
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
        /** @var Menu|null $menu */
        $menu = $this->route('menu');
        $willHaveImage = $this->hasFile('image')
            || ($menu?->image_path !== null && ! $this->boolean('remove_image'));

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('menus', 'slug')->ignore($menu),
            ],
            'short_description' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => ['nullable', 'file', 'max:5120', new SupportedImage],
            'image_alt' => ['nullable', 'string', 'max:160', Rule::requiredIf($willHaveImage)],
            'remove_image' => ['sometimes', 'boolean'],
            'is_available' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'label' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image_alt.required' => 'Alt text wajib diisi saat menu memiliki foto.',
            'category_id.required' => 'Pilih kategori menu.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => filled($this->input('slug'))
                ? Str::slug((string) $this->input('slug'))
                : Str::slug((string) $this->input('name')),
            'price' => $this->normalizePrice($this->input('price')),
            'sort_order' => $this->input('sort_order', 0),
            'is_available' => $this->boolean('is_available'),
            'is_featured' => $this->boolean('is_featured'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    private function normalizePrice(mixed $price): mixed
    {
        if (! is_string($price) || is_numeric($price)) {
            return $price;
        }

        return str_replace(['.', ',', ' '], '', $price);
    }
}
