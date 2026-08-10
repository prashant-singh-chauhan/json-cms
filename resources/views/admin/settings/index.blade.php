@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <x-admin.page title="Settings" subtitle="Site-wide values — branding, contact, social, and SEO.">
        @if ($groups->isEmpty())
            <x-ui.card padding="p-8" class="text-center text-sm text-wr-body/60">
                No settings yet. They are created by the site seeder (Phase 5), or add one below.
            </x-ui.card>
        @else
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="space-y-8">
                    @foreach ($groups as $group => $settings)
                        <x-ui.card>
                            <h2 class="mb-4 text-lg font-semibold capitalize">{{ $group }}</h2>

                            <div class="grid gap-5">
                                @foreach ($settings as $setting)
                                    @php $fieldId = 'setting-'.$setting->id; @endphp
                                    @if ($setting->value_type === 'text')
                                        <x-ui.textarea
                                            :id="$fieldId"
                                            :name="'payload['.$setting->id.']'"
                                            :label="$setting->key"
                                            :value="$setting->payload"
                                            rows="3"
                                        />
                                    @else
                                        <x-ui.input
                                            :id="$fieldId"
                                            :name="'payload['.$setting->id.']'"
                                            :label="$setting->key"
                                            :value="$setting->payload"
                                            :hint="$setting->value_type === 'image' ? 'Path to an image, e.g. media/logo.png (upload in Media).' : null"
                                        />
                                    @endif
                                @endforeach
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-ui.button type="submit">Save settings</x-ui.button>
                </div>
            </form>
        @endif

        {{-- Add a new setting (handy before the seeder has run). --}}
        <x-ui.card class="mt-8 max-w-2xl">
            <h2 class="mb-4 text-lg font-semibold">Add a setting</h2>

            <form method="POST" action="{{ route('admin.settings.store') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-ui.input name="group" label="Group" required hint="e.g. branding, contact, social, seo" />
                <x-ui.input name="key" label="Key" required hint="e.g. primary_phone" />

                <x-ui.select
                    name="value_type"
                    label="Type"
                    :options="['string' => 'string', 'text' => 'text', 'image' => 'image']"
                    required
                />
                <x-ui.input name="payload" label="Value" />

                <div class="sm:col-span-2">
                    <x-ui.button type="submit" variant="secondary">Add setting</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
