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
