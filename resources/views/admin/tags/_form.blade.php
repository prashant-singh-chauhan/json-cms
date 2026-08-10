{{-- Shared tag fields. Expects $tag. --}}
<div class="grid gap-6">
    <x-ui.input name="name" label="Name" :value="$tag->name" required />
    <x-ui.input name="slug" label="Slug" :value="$tag->slug" hint="Auto-generated from the name if left blank." />
    <x-ui.select
        name="tag_group"
        label="Group"
        :options="['technology' => 'technology', 'industry' => 'industry']"
        :value="$tag->tag_group"
        required
    />
    <x-ui.media-field
        name="image"
        label="Image / logo"
        :value="$tag->image"
        hint="Optional logo shown in the tech-stack marquee. Storage path of an uploaded image."
    />
</div>
