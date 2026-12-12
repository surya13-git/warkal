@props(['status'])
@use('App\Services\StoreStatusService')

@if (! $status->isOpen())
    <div
        {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-card border border-amber/30 bg-amber/10 px-4 py-3 text-sm leading-relaxed text-espresso']) }}
        role="status"
    >
        <x-icon name="clock" class="mt-0.5 size-5 shrink-0 text-amber" />
        <p>{{ StoreStatusService::CLOSED_ORDER_MESSAGE }}</p>
    </div>
@endif
