@props([
    'name' => 'image',
    'label' => 'Foto',
    'currentUrl' => null,
    'altName' => 'image_alt',
    'altValue' => null,
    'altRequired' => false,
    'hint' => 'JPG, PNG, GIF, BMP, WebP, atau AVIF. Maksimal 5 MB. Semua gambar otomatis diubah ke WebP.',
    'removeName' => 'remove_image',
    'aspect' => 'aspect-square',
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $altId = $altName ? 'field-'.str_replace(['[', ']', '.'], '-', $altName) : null;
    $hasError = $errors->has($name);
@endphp

<div data-image-field>
    <p class="block text-sm font-semibold text-espresso">{{ $label }}</p>

    <div class="mt-2 flex flex-col gap-4 sm:flex-row">
        <div class="relative {{ $aspect }} w-full max-w-40 shrink-0 overflow-hidden rounded-xl border border-line bg-line/50">
            <img
                data-image-preview
                src="{{ $currentUrl ?: '' }}"
                alt=""
                width="160"
                height="160"
                class="{{ $currentUrl ? 'block' : 'hidden' }} h-full w-full object-cover"
            >
            <div data-image-placeholder class="{{ $currentUrl ? 'hidden' : 'grid' }} h-full w-full place-items-center text-muted/70">
                <x-icon name="image" class="size-7" />
            </div>
        </div>

        <div class="min-w-0 flex-1">
            <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
            <input
                id="{{ $id }}"
                type="file"
                name="{{ $name }}"
                accept="image/jpeg,image/png,image/gif,image/bmp,image/webp,image/avif"
                data-image-input
                @class([
                    'block w-full cursor-pointer rounded-input border bg-paper text-sm text-espresso-soft file:mr-3 file:border-0 file:bg-espresso file:px-4 file:py-3 file:text-sm file:font-semibold file:text-cream hover:file:bg-espresso-soft focus:outline-none focus:ring-2',
                    'border-line focus:ring-espresso/15' => ! $hasError,
                    'border-terracotta/60 focus:ring-terracotta/20' => $hasError,
                ])
            >

            <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $hint }}</p>

            @if ($removeName && $currentUrl)
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-terracotta-ink">
                    <input type="checkbox" name="{{ $removeName }}" value="1" class="size-4 rounded border-line text-terracotta focus:ring-terracotta/30">
                    Hapus gambar saat ini
                </label>
            @endif

            @error($name)
                <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($altName)
        <div class="mt-4">
            <label for="{{ $altId }}" class="block text-sm font-semibold text-espresso">
                Alt text
                @if ($altRequired)
                    <span class="text-terracotta" aria-hidden="true">*</span>
                @endif
            </label>
            <input
                id="{{ $altId }}"
                type="text"
                name="{{ $altName }}"
                value="{{ old($altName, $altValue) }}"
                maxlength="160"
                placeholder="Contoh: Segelas kopi susu di meja kayu"
                @class([
                    'mt-1.5 h-12 w-full rounded-input border bg-paper px-4 text-sm text-espresso placeholder:text-muted/60 focus:outline-none focus:ring-2',
                    'border-line focus:border-espresso/40 focus:ring-espresso/15' => ! $errors->has($altName),
                    'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20' => $errors->has($altName),
                ])
            >
            <p class="mt-1.5 text-xs leading-relaxed text-muted">Tuliskan deskripsi singkat gambar untuk pembaca layar.</p>

            @error($altName)
                <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>
