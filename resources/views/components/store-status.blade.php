@props(['status', 'onDark' => false])

@php
    use App\Enums\StoreState;

    $classes = match ($status->state) {
        StoreState::Open => 'bg-leaf text-white',
        StoreState::TemporarilyClosed => 'bg-amber text-white',
        default => $onDark ? 'bg-cream/15 text-cream' : 'bg-espresso/10 text-espresso',
    };

    $dot = match ($status->state) {
        StoreState::Open, StoreState::TemporarilyClosed => 'bg-white',
        default => $onDark ? 'bg-cream/60' : 'bg-muted',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex min-h-8 items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold {$classes}"]) }}>
    <span class="size-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $status->label }}
</span>
