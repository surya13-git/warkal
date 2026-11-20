@php
    $links = [
        [
            'label' => 'Dashboard',
            'url' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => 'home',
        ],
    ];
@endphp

<ul class="space-y-1">
    @foreach ($links as $link)
        <li>
            <a
                href="{{ $link['url'] }}"
                @if ($link['active']) aria-current="page" @endif
                class="flex min-h-11 items-center gap-3 rounded-input px-3 text-sm font-medium text-espresso-soft transition hover:bg-cream hover:text-espresso aria-[current=page]:bg-cream aria-[current=page]:font-semibold aria-[current=page]:text-espresso"
            >
                <x-icon :name="$link['icon']" class="size-[18px]" />
                {{ $link['label'] }}
            </a>
        </li>
    @endforeach

    <li class="pt-2">
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener"
            class="flex min-h-11 items-center gap-3 rounded-input px-3 text-sm font-medium text-muted transition hover:bg-cream hover:text-espresso"
        >
            <x-icon name="arrow-up-right" class="size-[18px]" />
            Lihat website
        </a>
    </li>
</ul>
