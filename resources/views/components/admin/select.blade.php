@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => 'Pilih',
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $hasError = $errors->has($name);
    $current = old($name, $selected);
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

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @required($required)
        @class([
            'mt-1.5 h-12 w-full rounded-input border bg-paper px-3 text-sm text-espresso focus:outline-none focus:ring-2',
            'border-line focus:border-espresso/40 focus:ring-espresso/15' => ! $hasError,
            'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20' => $hasError,
        ])
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if ($hint)
        <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
    @enderror
</div>
