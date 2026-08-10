<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-wr-bg">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-wr-navy focus:px-4 focus:py-2 focus:text-white">
        Skip to content
    </a>

    <header class="border-b border-wr-navy/10 bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-bold text-wr-navy">
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-4 text-sm font-medium" aria-label="Account">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-wr-body/70 hover:text-wr-navy">Log in</a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-wr-body/70 hover:text-wr-navy">Register</a>
                    @endif
                @else
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="text-wr-body/70 hover:text-wr-navy">Dashboard</a>
                    @endif

                    <span class="hidden text-wr-body/70 sm:inline">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-wr-body/70 hover:text-wr-navy">Log out</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main id="main" class="flex-1 px-4 py-10 sm:px-6 lg:px-8">
        @yield('content')
    </main>
</body>
</html>
