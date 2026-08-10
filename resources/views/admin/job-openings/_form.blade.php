{{-- Shared job-opening fields. Expects $jobOpening. --}}
<div class="grid gap-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="title" label="Title" :value="$jobOpening->title" required />
        <x-ui.input name="slug" label="Slug" :value="$jobOpening->slug" hint="Auto from title if blank." />
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <x-ui.input name="location" label="Location" :value="$jobOpening->location" hint="e.g. New Delhi / Remote" />
        <x-ui.input name="employment_type" label="Employment type" :value="$jobOpening->employment_type" hint="e.g. Full-time" />
    </div>

    <x-ui.textarea name="description" label="Description (HTML allowed)" :value="$jobOpening->description" rows="8" />

    <x-ui.checkbox name="is_active" label="Active" :checked="$jobOpening->is_active ?? true" />
</div>
