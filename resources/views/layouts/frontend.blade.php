<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Per-page meta: an explicit value (model detail pages) wins, then the
        // $page's own meta, then the site-wide SEO settings.
        $metaTitle = ($metaTitle ?? null) ?: (($page ?? null)?->meta_title ?: setting('seo', 'default_meta_title', config('app.name')));
        $metaDescription = ($metaDescription ?? null) ?: (($page ?? null)?->meta_description ?: setting('seo', 'default_meta_description'));

        // LocalBusiness structured data for Delhi local SEO (developer-guide.md section 8.1).
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => setting('branding', 'site_name', config('app.name')),
            'description' => setting('seo', 'default_meta_description'),
            'url' => url('/'),
            'telephone' => setting('contact', 'primary_phone'),
            'email' => setting('contact', 'primary_email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => setting('contact', 'office_address'),
                'addressLocality' => 'New Delhi',
                'addressRegion' => 'Delhi',
                'addressCountry' => 'IN',
            ],
            'areaServed' => ['Delhi', 'Delhi NCR', 'Noida', 'Gurgaon', 'India'],
            'sameAs' => array_values(array_filter([
                setting('social', 'linkedin_url'),
                setting('social', 'instagram_url'),
                setting('social', 'facebook_url'),
                setting('social', 'x_url'),
                setting('social', 'youtube_url'),
            ])),
        ];
    @endphp

    <title>{{ $metaTitle }}</title>

    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    {{-- Google Analytics — injected only when the ID is configured in settings. --}}
    @if ($ga = setting('seo', 'google_analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($ga));
        </script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-wr-navy focus:px-4 focus:py-2 focus:text-white">
        Skip to content
    </a>

    @include('partials.site-topbar')

    @include('partials.site-header')

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    @include('partials.site-footer')

    {{-- Floating WhatsApp button — site-wide, mobile-first market (developer-guide.md section 7). --}}
    @if ($whatsapp = setting('contact', 'whatsapp_number'))
        <a
            href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hi Webreca! I want to discuss a website project.') }}"
            target="_blank"
            rel="noopener"
            aria-label="Chat with us on WhatsApp"
            data-track-event="whatsapp_click"
            class="fixed bottom-5 right-5 z-40 flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105"
        >
            <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.8 14.16c-.24.68-1.4 1.3-1.94 1.38-.5.07-1.13.1-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.37-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.58-.36.78-.36l.56.01c.18.01.42-.07.66.5.24.58.82 2.01.9 2.16.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.29-.12.57.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.66-.14.27.1 1.7.8 1.99.95.29.14.48.22.55.34.07.12.07.7-.17 1.38Z"/>
            </svg>
        </a>
    @endif
</body>
</html>
