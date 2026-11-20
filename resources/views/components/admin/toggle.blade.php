@props([
    'name',
    'label',
    'hint' => null,
    'checked' => false,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
@endphp

<div>
    <label for="{{ $id }}" class="flex cursor-pointer items-start gap-3 rounded-input border border-line bg-paper px-4 py-3">
        <input
            id="{{ $id }}"
            type="checkbox"
            name="{{ $name }}"
            value="1"
            @checked(old($name, $checked))
            class="mt-0.5 size-4 shrink-0 rounded border-line text-terracotta focus:ring-terracotta/30"
        >

        <span>
            <span class="block text-sm font-semibold text-espresso">{{ $label }}</span>
            @if ($hint)
                <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ $hint }}</span>
            @endif
        </span>
    </label>

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
    @enderror
</div>
