{{-- Shared service fields. Expects $service and $parents (id => title). --}}
<div class="grid gap-6">
    <x-ui.select
        name="parent_id"
        label="Parent service"
        :options="$parents"
        :value="$service->parent_id"
        placeholder="— None (this is a top-level service) —"
        hint="Leave blank for a top-level service; pick a parent for a sub-service."
    />

    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="title" label="Title" :value="$service->title" required />
        <x-ui.input name="slug" label="Slug" :value="$service->slug" hint="Auto-generated from the title if left blank." />
    </div>

    <x-ui.input name="category" label="Category" :value="$service->category" />

    <x-ui.textarea name="short_pitch" label="Short pitch" :value="$service->short_pitch" rows="2" />
    <x-ui.textarea name="body" label="Body (HTML allowed)" :value="$service->body" rows="6" />

    <div class="grid gap-6 sm:grid-cols-3">
        <x-ui.input name="priority_weight" type="number" label="Weight" :value="$service->priority_weight ?? 0" required />
        <x-ui.checkbox name="is_featured" label="Featured" :checked="$service->is_featured ?? false" />
        <x-ui.checkbox name="is_active" label="Active" :checked="$service->is_active ?? true" />
    </div>

    <x-ui.input name="meta_title" label="Meta title (SEO)" :value="$service->meta_title" />
    <x-ui.textarea name="meta_description" label="Meta description (SEO)" :value="$service->meta_description" rows="2" />
</div>
