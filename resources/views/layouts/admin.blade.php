<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · {{ config('app.name') }} Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-wr-bg">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-wr-navy focus:px-4 focus:py-2 focus:text-white">
        Skip to content
    </a>

    <div class="min-h-screen lg:flex">
        {{-- Backdrop shown behind the sidebar on mobile; tapping it closes the menu. --}}
        <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-wr-navy/50 lg:hidden"></div>

        <aside
            data-sidebar
            class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-wr-navy transition-transform duration-200 lg:static lg:translate-x-0"
        >
            <div class="flex h-16 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-white">
                    {{ config('app.name') }}
                </a>

                <button type="button" data-sidebar-close class="text-wr-navy-soft lg:hidden" aria-label="Close menu">
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="px-3 py-4" aria-label="Admin navigation">
                @php
                    // label => [route to link to, route pattern that keeps it active].
                    // The pattern's .* suffix keeps the item highlighted on child screens.
                    $adminNavigation = [
                        'Dashboard' => ['admin.dashboard', 'admin.dashboard'],
                        'Pages' => ['admin.pages.index', 'admin.pages.*'],
                        'Block reference' => ['admin.blocks.reference', 'admin.blocks.reference'],
                        'Services' => ['admin.services.index', 'admin.services.*'],
                        'Portfolio' => ['admin.case-studies.index', 'admin.case-studies.*'],
                        'Blog' => ['admin.posts.index', 'admin.posts.*'],
                        'Careers' => ['admin.job-openings.index', 'admin.job-openings.*'],
                        'Tags' => ['admin.tags.index', 'admin.tags.*'],
                        'Inquiries' => ['admin.inquiries.index', 'admin.inquiries.*'],
                        'Analytics' => ['admin.analytics.index', 'admin.analytics.*'],
                        'Navigation' => ['admin.navigation.index', 'admin.navigation.*'],
                        'Settings' => ['admin.settings.index', 'admin.settings.*'],
                        'Media' => ['admin.media.index', 'admin.media.*'],
                    ];
                @endphp

                <ul class="space-y-1">
                    @foreach ($adminNavigation as $label => [$routeName, $pattern])
                        @php $isCurrent = request()->routeIs($pattern); @endphp

                        <li>
                            <a
                                href="{{ route($routeName) }}"
                                @if ($isCurrent) aria-current="page" @endif
                                @class([
                                    'block rounded-lg px-3 py-2 text-sm font-medium transition',
                                    'bg-wr-teal text-wr-navy' => $isCurrent,
                                    'text-wr-navy-soft hover:bg-white/10 hover:text-white' => ! $isCurrent,
                                ])
                            >
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-wr-navy/10 bg-white px-4 sm:px-6">
                <button type="button" data-sidebar-toggle class="text-wr-navy lg:hidden" aria-label="Open menu">
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="ml-auto flex items-center gap-4">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="text-sm font-medium text-wr-body/70 hover:text-wr-navy">
                        View site
                    </a>

                    <span class="hidden text-sm text-wr-body/70 sm:inline">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-wr-body/70 hover:text-wr-navy">
                            Log out
                        </button>
                    </form>
                </div>
            </header>

            <main id="admin-main" class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
