@php
    $flashMessages = collect();
    $validationErrors = $errors ?? null;

    if (session('status')) {
        $flashMessages->push(['type' => 'status', 'text' => session('status')]);
    }

    if (session('error')) {
        $flashMessages->push(['type' => 'error', 'text' => session('error')]);
    }

    if (session('cart_notice')) {
        $flashMessages->push(['type' => 'error', 'text' => session('cart_notice')]);
    }

    if ($validationErrors?->any()) {
        $flashMessages->push(['type' => 'error', 'text' => $validationErrors->first()]);
    }
@endphp

@if ($flashMessages->isNotEmpty())
    <div class="mx-auto max-w-[1180px] space-y-2 px-5 pt-5 md:px-8" aria-live="polite">
        @foreach ($flashMessages as $flash)
            <div
                role="{{ $flash['type'] === 'status' ? 'status' : 'alert' }}"
                @class([
                    'flex items-start gap-3 rounded-card border px-4 py-3 text-sm leading-relaxed',
                    'border-leaf/25 bg-leaf/10 text-espresso' => $flash['type'] === 'status',
                    'border-terracotta/30 bg-terracotta/10 text-espresso' => $flash['type'] === 'error',
                ])
            >
                <x-icon
                    :name="$flash['type'] === 'status' ? 'check' : 'x'"
                    @class([
                        'mt-0.5 size-4 shrink-0',
                        'text-leaf' => $flash['type'] === 'status',
                        'text-terracotta-ink' => $flash['type'] === 'error',
                    ])
                />
                <p>{{ $flash['text'] }}</p>
            </div>
        @endforeach
    </div>
@endif
