{{-- Public site footer. Columns come from the view composer ($footerServices, $footerCompany). --}}
<footer class="mt-auto bg-wr-navy py-12 text-wr-navy-soft">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <p class="text-base font-semibold text-white">{{ setting('branding', 'site_name', config('app.name')) }}</p>

                @if ($tagline = setting('branding', 'tagline'))
                    <p class="mt-2 max-w-xs text-sm">{{ $tagline }}</p>
                @endif

                {{-- Social icons — one per social_* setting that has a URL. --}}
                <x-social-icons class="mt-5 text-white/90" />
            </div>

            @if ($footerServices && $footerServices->rootItems->isNotEmpty())
                <div>
                    <h2 class="text-sm font-semibold text-white">Services</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($footerServices->rootItems as $item)
                            <li><a href="{{ $item->url() }}" class="hover:text-white">{{ $item->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($footerCompany && $footerCompany->rootItems->isNotEmpty())
                <div>
                    <h2 class="text-sm font-semibold text-white">Company</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($footerCompany->rootItems as $item)
                            <li><a href="{{ $item->url() }}" class="hover:text-white">{{ $item->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <p class="mt-10 border-t border-white/10 pt-6 text-xs text-wr-navy-soft/70">
            &copy; {{ date('Y') }} {{ setting('branding', 'site_name', config('app.name')) }}. All rights reserved.
        </p>
    </div>
</footer>
