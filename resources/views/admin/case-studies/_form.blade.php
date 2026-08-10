{{-- Shared case-study fields. Expects $caseStudy and $tagOptions (id => name). --}}
@php
    $metricsJson = old('metrics_json', $caseStudy->exists ? json_encode($caseStudy->metrics_json ?: [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '[]');
    $selectedTags = collect(old('tags', $caseStudy->exists ? $caseStudy->tags->pluck('id')->all() : []))->map(fn ($v) => (int) $v)->all();
@endphp

<div class="grid gap-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="title" label="Title" :value="$caseStudy->title" required />
        <x-ui.input name="slug" label="Slug" :value="$caseStudy->slug" hint="Auto from title if blank." />
    </div>

    <x-ui.input name="client_name" label="Client name" :value="$caseStudy->client_name" />
    <x-ui.textarea name="summary" label="Summary" :value="$caseStudy->summary" rows="2" />
    <x-ui.textarea name="body" label="Body (HTML allowed)" :value="$caseStudy->body" rows="6" />
    <x-ui.input name="cover_image" label="Cover image path" :value="$caseStudy->cover_image" hint="e.g. media/project.jpg — upload in Media, then paste the path." />

    <x-ui.textarea name="metrics_json" label="Metrics (JSON)" :value="$metricsJson" rows="5" class="font-mono text-xs"
        hint='A list of results, e.g. [{"label":"Conversion","value":"+38%"}].' />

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

    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.checkbox name="is_featured" label="Featured" :checked="$caseStudy->is_featured ?? false" />
        <x-ui.checkbox name="is_active" label="Active" :checked="$caseStudy->is_active ?? true" />
    </div>

    <x-ui.input name="meta_title" label="Meta title (SEO)" :value="$caseStudy->meta_title" />
    <x-ui.textarea name="meta_description" label="Meta description (SEO)" :value="$caseStudy->meta_description" rows="2" />
</div>
