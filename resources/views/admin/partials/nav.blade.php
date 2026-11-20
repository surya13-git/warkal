@php
    $groups = [
        [
            'label' => null,
            'links' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
            ],
        ],
        [
            'label' => 'Konten',
            'links' => [
                ['label' => 'Kategori', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'tag'],
                ['label' => 'Menu', 'route' => 'admin.menus.index', 'active' => 'admin.menus.*', 'icon' => 'coffee'],
                ['label' => 'Galeri', 'route' => 'admin.galleries.index', 'active' => 'admin.galleries.*', 'icon' => 'image'],
            ],
        ],
        [
            'label' => 'Kedai',
            'links' => [
                ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'icon' => 'settings'],
                ['label' => 'Jam buka', 'route' => 'admin.hours.edit', 'active' => 'admin.hours.*', 'icon' => 'clock'],
            ],
        ],
        [
            'label' => 'Akses',
            'links' => [
                ['label' => 'Akun admin', 'route' => 'admin.accounts.index', 'active' => 'admin.accounts.*', 'icon' => 'users'],
                ['label' => 'Akun saya', 'route' => 'admin.account.edit', 'active' => 'admin.account.*', 'icon' => 'lock'],
            ],
        ],
    ];
@endphp

<div class="space-y-6">
    @foreach ($groups as $group)
        <div>
            @if ($group['label'])
                <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">{{ $group['label'] }}</p>
            @endif

            <ul class="mt-1.5 space-y-1">
                @foreach ($group['links'] as $link)
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            @if (request()->routeIs($link['active'])) aria-current="page" @endif
                            class="flex min-h-11 items-center gap-3 rounded-input px-3 text-sm font-medium text-espresso-soft transition hover:bg-cream hover:text-espresso aria-[current=page]:bg-cream aria-[current=page]:font-semibold aria-[current=page]:text-espresso"
                        >
                            <x-icon :name="$link['icon']" class="size-[18px]" />
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach

    <div class="border-t border-line pt-4">
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener"
            class="flex min-h-11 items-center gap-3 rounded-input px-3 text-sm font-medium text-muted transition hover:bg-cream hover:text-espresso"
        >
            <x-icon name="arrow-up-right" class="size-[18px]" />
            Lihat website
        </a>
    </div>
</div>
