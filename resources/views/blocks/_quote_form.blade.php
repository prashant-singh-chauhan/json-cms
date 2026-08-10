{{--
    block_type: quote_form
    Meta: heading, subheading, background, budget_ranges[], timeline_options[],
          show_service_checkboxes (bool), success_message
    Submits via fetch to inquiry.store (see app.js initQuoteForm).
--}}
@php
    $inputClass = 'mt-1 block w-full rounded-lg border-0 px-3 py-2 text-wr-body shadow-sm ring-1 ring-inset ring-wr-navy/20 placeholder:text-wr-body/40 focus:ring-2 focus:ring-inset focus:ring-wr-teal';
    $errorClass = 'mt-1 text-sm text-red-600';
    $services = ! empty($meta['show_service_checkboxes'])
        ? \App\Models\Service::query()->active()->parents()->orderBy('priority_weight')->get()
        : collect();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'alt'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    <form
        data-quote-form
        data-success="{{ $meta['success_message'] ?? 'Thank you! Our team will contact you shortly.' }}"
        action="{{ route('inquiry.store') }}"
        method="POST"
        class="mx-auto grid max-w-2xl gap-5"
    >
        @csrf
        <input type="hidden" name="source_page" value="{{ url()->current() }}">

        {{-- Honeypot: hidden from users; bots that fill it are rejected. --}}
        <div class="hidden" aria-hidden="true">
            <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div data-form-status role="alert" aria-live="polite" hidden></div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="qf-name" class="block text-sm font-medium text-wr-navy">Name <span class="text-red-600">*</span></label>
                <input id="qf-name" type="text" name="name" required class="{{ $inputClass }}">
                <p data-error="name" class="{{ $errorClass }}"></p>
            </div>
            <div>
                <label for="qf-email" class="block text-sm font-medium text-wr-navy">Email <span class="text-red-600">*</span></label>
                <input id="qf-email" type="email" name="email" required class="{{ $inputClass }}">
                <p data-error="email" class="{{ $errorClass }}"></p>
            </div>
            <div>
                <label for="qf-phone" class="block text-sm font-medium text-wr-navy">Phone</label>
                <input id="qf-phone" type="tel" name="phone" class="{{ $inputClass }}">
                <p data-error="phone" class="{{ $errorClass }}"></p>
            </div>
            <div>
                <label for="qf-company" class="block text-sm font-medium text-wr-navy">Company</label>
                <input id="qf-company" type="text" name="company" class="{{ $inputClass }}">
                <p data-error="company" class="{{ $errorClass }}"></p>
            </div>
        </div>

        @if (! empty($meta['budget_ranges']))
            <fieldset>
                <legend class="text-sm font-medium text-wr-navy">Budget</legend>
                <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
                    @foreach ($meta['budget_ranges'] as $range)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="budget" value="{{ $range }}" class="size-4 border-wr-navy/30 text-wr-teal focus:ring-wr-teal">
                            {{ $range }}
                        </label>
                    @endforeach
                </div>
                <p data-error="budget" class="{{ $errorClass }}"></p>
            </fieldset>
        @endif

        @if (! empty($meta['timeline_options']))
            <div>
                <label for="qf-timeline" class="block text-sm font-medium text-wr-navy">Timeline</label>
                <select id="qf-timeline" name="timeline" class="{{ $inputClass }}">
                    <option value="">— Select —</option>
                    @foreach ($meta['timeline_options'] as $option)
                        <option value="{{ $option }}">{{ $option }}</option>
                    @endforeach
                </select>
                <p data-error="timeline" class="{{ $errorClass }}"></p>
            </div>
        @endif

        @if ($services->isNotEmpty())
            <fieldset>
                <legend class="text-sm font-medium text-wr-navy">Services you're interested in</legend>
                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                    @foreach ($services as $service)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="services[]" value="{{ $service->title }}" class="size-4 rounded border-wr-navy/30 text-wr-teal focus:ring-wr-teal">
                            {{ $service->title }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif

        <div>
            <label for="qf-message" class="block text-sm font-medium text-wr-navy">Project details</label>
            <textarea id="qf-message" name="message" rows="4" class="{{ $inputClass }}"></textarea>
            <p data-error="message" class="{{ $errorClass }}"></p>
        </div>

        <div>
            <x-ui.button type="submit">Send request</x-ui.button>
        </div>
    </form>
</x-ui.section>
