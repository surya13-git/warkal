@props([
    'cancel',
    'submit' => 'Simpan',
])

<div class="flex flex-wrap items-center gap-3 border-t border-line pt-5">
    <button
        type="submit"
        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
    >
        <x-icon name="check" class="size-4" />
        {{ $submit }}
    </button>

    <a
        href="{{ $cancel }}"
        class="inline-flex min-h-12 items-center justify-center rounded-full border border-espresso/20 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/50 hover:bg-paper"
    >
        Batal
    </a>
</div>
