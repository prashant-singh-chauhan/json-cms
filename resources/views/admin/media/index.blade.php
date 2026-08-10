@extends('layouts.admin')

@section('title', 'Media')

@section('content')
    <x-admin.page title="Media library" subtitle="Upload images, then reference their path from settings and blocks.">
        {{-- Upload --}}
        <x-ui.card class="mb-8 max-w-2xl">
            <h2 class="mb-4 text-lg font-semibold">Upload an image</h2>

            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="grid gap-5">
                @csrf
                <div>
                    <label for="file" class="block text-sm font-medium text-wr-navy">Image file <span class="text-red-600">*</span></label>
                    <input type="file" name="file" id="file" accept="image/*" required
                        class="mt-1 block w-full text-sm text-wr-body file:mr-4 file:rounded-lg file:border-0 file:bg-wr-navy file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-wr-navy/90">
                    @error('file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <x-ui.input name="alt_text" label="Alt text" hint="Describe the image for screen readers and SEO." />

                <div><x-ui.button type="submit">Upload</x-ui.button></div>
            </form>
        </x-ui.card>

        {{-- Library --}}
        @if ($media->isEmpty())
            <x-ui.card padding="p-8" class="text-center text-sm text-wr-body/60">No images uploaded yet.</x-ui.card>
        @else
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($media as $item)
                    <x-ui.card padding="p-3" class="flex flex-col gap-3">
                        <div class="aspect-video overflow-hidden rounded-lg bg-wr-bg">
                            <img src="{{ $item->url }}" alt="{{ $item->alt_text }}" loading="lazy" class="size-full object-cover">
                        </div>

                        <p class="truncate text-xs font-medium text-wr-navy" title="{{ $item->original_name }}">{{ $item->original_name }}</p>

                        {{-- Copy-able path for pasting into settings / block JSON. --}}
                        <input type="text" readonly value="{{ $item->path }}" aria-label="Image path"
                            class="w-full rounded border-0 bg-wr-bg px-2 py-1 text-xs text-wr-body/70 ring-1 ring-inset ring-wr-navy/10"
                            onclick="this.select()">

                        <form method="POST" action="{{ route('admin.media.update', $item) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="alt_text" value="{{ $item->alt_text }}" placeholder="Alt text"
                                class="min-w-0 flex-1 rounded border-0 px-2 py-1 text-xs ring-1 ring-inset ring-wr-navy/20 focus:ring-2 focus:ring-wr-teal">
                            <button type="submit" class="shrink-0 text-xs font-medium text-wr-teal-dark hover:underline">Save</button>
                        </form>

                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}">
                            @csrf @method('DELETE')
                            <button type="submit" data-confirm="Delete this image?" class="text-xs font-medium text-red-600 hover:underline">Delete</button>
                        </form>
                    </x-ui.card>
                @endforeach
            </div>

            <div class="mt-6">{{ $media->links() }}</div>
        @endif
    </x-admin.page>
@endsection
