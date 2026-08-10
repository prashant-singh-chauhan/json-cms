{{-- Shared post fields. Expects $post and $tagOptions (id => name). --}}
@php
    $publishedAt = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
    $selectedTags = collect(old('tags', $post->exists ? $post->tags->pluck('id')->all() : []))->map(fn ($v) => (int) $v)->all();
@endphp

<div class="grid gap-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="title" label="Title" :value="$post->title" required />
        <x-ui.input name="slug" label="Slug" :value="$post->slug" hint="Auto from title if blank." />
    </div>

    <x-ui.textarea name="excerpt" label="Excerpt" :value="$post->excerpt" rows="2" hint="Short summary for the blog index and meta description fallback." />
    <x-ui.textarea name="body" label="Body (HTML allowed)" :value="$post->body" rows="8" />
    <x-ui.input name="cover_image" label="Cover image path" :value="$post->cover_image" hint="Upload in Media, then paste the path." />

    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="published_at" type="datetime-local" label="Publish date" :value="$publishedAt" hint="Leave blank to keep as a draft. A future date schedules it." />
        <x-ui.checkbox name="is_active" label="Active" :checked="$post->is_active ?? true" hint="Uncheck to hide even after the publish date." />
    </div>

    <fieldset>
        <legend class="text-sm font-medium text-wr-navy">Tags</legend>
        <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
            @forelse ($tagOptions as $id => $name)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="tags[]" value="{{ $id }}" @checked(in_array((int) $id, $selectedTags, true))
                        class="size-4 rounded border-wr-navy/30 text-wr-teal focus:ring-wr-teal">
                    {{ $name }}
                </label>
            @empty
                <p class="text-sm text-wr-body/60">No tags yet — create some under Tags.</p>
            @endforelse
        </div>
    </fieldset>

    <x-ui.input name="meta_title" label="Meta title (SEO)" :value="$post->meta_title" />
    <x-ui.textarea name="meta_description" label="Meta description (SEO)" :value="$post->meta_description" rows="2" />
</div>
