@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => null,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $hasError = $errors->has($name);

    $autocomplete = match (true) {
        $type === 'email' => 'email',
        in_array($name, ['whatsapp', 'phone'], true) => 'tel',
        $type === 'password' => 'current-password',
        str_contains($name, 'name') => 'name',
        default => 'off',
    };

    $inputmode = match (true) {
        $type === 'email' => 'email',
        in_array($name, ['whatsapp', 'phone'], true) => 'tel',
        $type === 'number' || str_contains($name, 'price') => 'numeric',
        $type === 'url' => 'url',
        default => null,
    };

    $spellcheck = in_array($type, ['email', 'url'], true) || str_contains($name, 'slug')
        ? 'false'
        : null;
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-espresso">
            {{ $label }}
            @if ($required)
                <span class="text-terracotta" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $id }}"
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        autocomplete="{{ $autocomplete }}"
        @if ($inputmode) inputmode="{{ $inputmode }}" @endif
        @if ($spellcheck !== null) spellcheck="{{ $spellcheck }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @required($required)
        @class([
            'mt-1.5 h-12 w-full rounded-input border bg-paper px-4 text-sm text-espresso placeholder:text-muted/60 focus:outline-none focus:ring-2',
            'border-line focus:border-espresso/40 focus:ring-espresso/15' => ! $hasError,
            'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20' => $hasError,
        ])
        {{ $attributes }}
    >

    @if ($hint)
        <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
    @enderror
</div>
