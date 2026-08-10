{{-- Public site header. Menu comes from the layouts.frontend view composer ($headerMenu). --}}
<header class="sticky top-0 z-30 border-b border-wr-navy/10 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold text-wr-navy">
            {{ setting('branding', 'site_name', config('app.name')) }}
        </a>

        @if ($headerMenu)
            {{-- Desktop navigation --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
                @foreach ($headerMenu->rootItems as $item)
                    @if ($item->children->isNotEmpty())
                        <div class="group relative">
                            <button type="button" class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-wr-body/80 hover:text-wr-navy">
                                {{ $item->title }}
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div class="invisible absolute left-0 top-full z-40 min-w-56 rounded-xl bg-white p-2 opacity-0 shadow-lg ring-1 ring-wr-navy/10 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                @foreach ($item->children as $child)
                                    <a href="{{ $child->url() }}" class="block rounded-lg px-3 py-2 text-sm text-wr-body/80 hover:bg-wr-bg hover:text-wr-navy">
                                        {{ $child->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $item->url() }}" class="rounded-lg px-3 py-2 text-sm font-medium text-wr-body/80 hover:text-wr-navy">
                            {{ $item->title }}
                        </a>
                    @endif
                @endforeach
            </nav>

            {{-- Mobile toggle --}}
            <button type="button" data-nav-toggle aria-expanded="false" aria-label="Toggle menu" class="text-wr-navy lg:hidden">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        @endif
    </div>

    {{-- Mobile navigation panel --}}
    @if ($headerMenu)
        <div data-nav-panel class="hidden border-t border-wr-navy/10 bg-white lg:hidden">
            <nav class="space-y-1 px-4 py-4" aria-label="Primary (mobile)">
                @foreach ($headerMenu->rootItems as $item)
                    <a href="{{ $item->url() }}" class="block rounded-lg px-2 py-2 text-sm font-semibold text-wr-navy hover:bg-wr-bg">{{ $item->title }}</a>
                    @foreach ($item->children as $child)
                        <a href="{{ $child->url() }}" class="block rounded-lg px-2 py-1.5 pl-5 text-sm text-wr-body/70 hover:bg-wr-bg">{{ $child->title }}</a>
                    @endforeach
                @endforeach
            </nav>
        </div>
    @endif
</header>
