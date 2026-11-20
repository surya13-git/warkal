<?php

namespace App\Http\Requests\Admin;

use App\Models\Gallery;
use App\Rules\SupportedImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryRequest extends FormRequest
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
        /** @var Gallery|null $gallery */
        $gallery = $this->route('gallery');
        $willHaveImage = $this->hasFile('image')
            || ($gallery?->image_path !== null && ! $this->boolean('remove_image'));

        return [
            'title' => ['nullable', 'string', 'max:120'],
            'image' => [$gallery === null ? 'required' : 'nullable', 'file', 'max:5120', new SupportedImage],
            'image_alt' => ['nullable', 'string', 'max:160', Rule::requiredIf($willHaveImage)],
            'remove_image' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Pilih foto yang ingin diunggah.',
            'image_alt.required' => 'Alt text wajib diisi untuk foto galeri.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sort_order' => $this->input('sort_order', 0),
            'is_active' => $this->boolean('is_active'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }
}
