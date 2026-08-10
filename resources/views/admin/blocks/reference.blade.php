@extends('layouts.admin')

@section('title', 'Block reference')

@section('content')
    <x-admin.page title="Block reference" subtitle="Every block you can add to a page, what it shows, and the content it accepts.">
        @php
            // Group the catalogue by category for readable sections.
            $grouped = collect($blocks)->groupBy('category');
        @endphp

        {{-- Shared appearance note --}}
        <div class="mb-8 rounded-xl border border-wr-navy/10 bg-wr-bg p-5">
            <h2 class="text-sm font-semibold text-wr-navy">Shared fields (every block)</h2>
            <p class="mt-1 text-sm text-wr-body/70">Set from the block editor’s Content image and Appearance panels — no need to touch JSON.</p>
            <dl class="mt-3 grid gap-x-6 gap-y-1 text-sm sm:grid-cols-2">
                @foreach ($appearanceFields as $key => $desc)
                    <div class="flex gap-2">
                        <dt class="font-mono text-xs text-wr-navy">{{ $key }}</dt>
                        <dd class="text-wr-body/70">{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        @foreach ($grouped as $category => $items)
            <h2 class="mb-3 mt-8 text-lg font-semibold text-wr-navy">{{ $category }}</h2>

            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($items as $type => $block)
                    <article class="flex flex-col rounded-xl border border-wr-navy/10 bg-white p-5 shadow-sm">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="font-semibold text-wr-navy">{{ $block['label'] }}</h3>
                            <code class="rounded bg-wr-bg px-2 py-0.5 font-mono text-xs text-wr-body">{{ $type }}</code>
                        </div>

                        <p class="mt-2 text-sm text-wr-body/70">{{ $block['description'] }}</p>

                        @if (! empty($block['fields']))
                            <dl class="mt-4 space-y-1 text-sm">
                                @foreach ($block['fields'] as $key => $desc)
                                    <div class="flex gap-2">
                                        <dt class="shrink-0 font-mono text-xs text-wr-navy">{{ $key }}</dt>
                                        <dd class="text-wr-body/70">{{ $desc }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif

                        @php
                            $example = json_encode($block['example'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        @endphp
                        <div class="mt-4">
                            <div class="mb-1 flex items-center justify-between">
                                <span class="text-xs font-medium uppercase tracking-wide text-wr-body/50">Example content</span>
                                <button type="button" class="text-xs font-medium text-wr-teal-dark hover:underline" data-copy-example="example-{{ $type }}">Copy</button>
                            </div>
                            <pre id="example-{{ $type }}" class="max-h-56 overflow-auto rounded-lg bg-wr-navy p-3 font-mono text-xs leading-relaxed text-wr-navy-soft">{{ $example }}</pre>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach
    </x-admin.page>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-copy-example]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var pre = document.getElementById(btn.getAttribute('data-copy-example'));
                    if (! pre) {
                        return;
                    }
                    navigator.clipboard.writeText(pre.textContent).then(function () {
                        var original = btn.textContent;
                        btn.textContent = 'Copied!';
                        setTimeout(function () { btn.textContent = original; }, 1500);
                    });
                });
            });
        });
    </script>
@endpush
