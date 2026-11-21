@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-espresso-soft">
            Menampilkan
            <span class="font-semibold text-espresso">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-espresso">{{ $paginator->total() }}</span>
            menu
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    class="inline-flex min-h-11 items-center justify-center rounded-full border border-line/60 bg-paper/60 px-3 text-sm font-semibold text-muted/50"
                >
                    Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex min-h-11 items-center justify-center rounded-full border border-line bg-paper px-3 text-sm font-semibold text-espresso-soft transition hover:border-espresso/30 hover:text-espresso"
                >
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex min-h-11 min-w-11 items-center justify-center text-sm text-muted" aria-hidden="true">
                        &hellip;
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span
                                aria-current="page"
                                class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full border border-terracotta bg-terracotta px-2 text-sm font-semibold text-white"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                aria-label="Halaman {{ $page }}"
                                class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full border border-line bg-paper px-2 text-sm font-semibold text-espresso-soft transition hover:border-espresso/30 hover:text-espresso"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex min-h-11 items-center justify-center rounded-full border border-line bg-paper px-3 text-sm font-semibold text-espresso-soft transition hover:border-espresso/30 hover:text-espresso"
                >
                    Berikutnya
                </a>
            @else
                <span
                    aria-disabled="true"
                    class="inline-flex min-h-11 items-center justify-center rounded-full border border-line/60 bg-paper/60 px-3 text-sm font-semibold text-muted/50"
                >
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
