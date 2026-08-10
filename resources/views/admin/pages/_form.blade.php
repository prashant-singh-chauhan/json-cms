{{-- Shared page fields for create + edit. Expects $page (may be a new model). --}}
<div class="grid gap-6">
    <x-ui.input
        name="title"
        label="Title"
        :value="$page->title"
        required
        hint="Shown in the admin and used as a fallback heading."
    />

    <x-ui.input
        name="page_identifier"
        label="Page identifier"
        :value="$page->page_identifier"
        hint="Stable key the site resolves against, e.g. home, about, privacy-policy. Auto-generated from the title if left blank."
        @if ($page->exists) readonly @endif
    />

    <x-ui.input
        name="meta_title"
        label="Meta title (SEO)"
        :value="$page->meta_title"
        hint="Falls back to the site default when left blank."
    />

    <x-ui.textarea
        name="meta_description"
        label="Meta description (SEO)"
        :value="$page->meta_description"
        rows="3"
    />

    <x-ui.checkbox
        name="is_active"
        label="Active"
        :checked="$page->is_active ?? true"
        hint="Inactive pages return 404 on the site but stay editable here."
    />
</div>
