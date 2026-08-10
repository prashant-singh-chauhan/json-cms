{{-- Shared block fields for create + edit. Expects $page and $block. --}}
@php
    $meta = $block->exists ? ($block->block_meta_json ?: []) : [];

    // The shared fields (appearance + content image) are managed by their own inputs below,
    // so keep them out of the raw JSON editor to avoid two sources of truth.
    $managedKeys = ['background_color', 'text_color', 'accent_color', 'background_image', 'image', 'image_alt'];
    $contentMeta = collect($meta)->except($managedKeys)->all();

    // Pretty-print the remaining content meta for the JSON editor.
    $metaJson = old('block_meta_json', $block->exists
        ? json_encode($contentMeta ?: new stdClass, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        : '{}');

    $appearance = fn (string $key) => old("appearance.$key", $meta[$key] ?? '');

    // Block types that already have a partial — offered as suggestions.
    $knownTypes = collect(\Illuminate\Support\Facades\File::glob(resource_path('views/blocks/_*.blade.php')))
        ->map(fn ($path) => \Illuminate\Support\Str::of(basename($path, '.blade.php'))->after('_')->value())
        ->sort()
        ->values();

    $colorFields = [
        'background_color' => 'Background color',
        'text_color' => 'Text color',
        'accent_color' => 'Accent / button color',
    ];

    // Powers the inline description + "Insert example content" button.
    $registry = \App\Support\BlockRegistry::all();
@endphp

<div class="grid gap-6">
    <div>
        <x-ui.input
            name="block_type"
            label="Block type"
            :value="$block->block_type"
            required
            list="known-block-types"
            hint="Maps to resources/views/blocks/_{type}.blade.php. Unknown types are skipped on the frontend until their partial exists."
        />
        <datalist id="known-block-types">
            @foreach ($knownTypes as $type)
                <option value="{{ $type }}"></option>
            @endforeach
        </datalist>

        <p class="mt-2 text-sm">
            <span data-block-desc class="text-wr-body/70"></span>
            <a href="{{ route('admin.blocks.reference') }}" target="_blank" rel="noopener" class="font-medium text-wr-teal-dark hover:underline">See block reference ↗</a>
        </p>
    </div>

    <x-ui.input
        name="priority_weight"
        type="number"
        label="Weight"
        :value="$block->priority_weight ?? 0"
        required
        hint="Lower numbers render first."
    />

    <div>
        <div class="mb-1 flex items-center justify-between">
            <span class="block text-sm font-medium text-wr-navy">Content (JSON)</span>
            <button type="button" data-insert-example class="text-xs font-medium text-wr-teal-dark hover:underline">Insert example content</button>
        </div>
        <x-ui.textarea
            name="block_meta_json"
            :value="$metaJson"
            rows="12"
            class="font-mono text-xs"
            hint="The block's editable content. The content image and colors are set below."
        />
    </div>

    {{-- Content image — a picture shown inside the block (every block supports it). --}}
    <fieldset class="rounded-lg border border-wr-navy/15 p-4">
        <legend class="px-1 text-sm font-semibold text-wr-navy">Content image</legend>
        <p class="mb-4 text-sm text-wr-body/60">An image shown inside the block. Leave blank for none.</p>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-ui.media-field
                name="image"
                label="Image"
                :value="old('image', $meta['image'] ?? '')"
            />
            <x-ui.input
                name="image_alt"
                label="Alt text"
                :value="old('image_alt', $meta['image_alt'] ?? '')"
                hint="Describes the image for screen readers and SEO."
            />
        </div>
    </fieldset>

    {{-- Shared Appearance controls — apply to every block type. --}}
    <fieldset class="rounded-lg border border-wr-navy/15 p-4">
        <legend class="px-1 text-sm font-semibold text-wr-navy">Appearance</legend>
        <p class="mb-4 text-sm text-wr-body/60">Leave a field blank to keep the block's default look.</p>

        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ($colorFields as $key => $label)
                @php $value = $appearance($key); @endphp
                <div>
                    <label for="appearance_{{ $key }}" class="block text-sm font-medium text-wr-navy">{{ $label }}</label>
                    <div class="mt-1 flex items-center gap-2">
                        <input
                            type="color"
                            aria-label="{{ $label }} picker"
                            data-color-picker="appearance_{{ $key }}"
                            value="{{ $value ?: '#ffffff' }}"
                            class="h-9 w-10 shrink-0 cursor-pointer rounded border border-wr-navy/20 bg-white p-0.5"
                        >
                        <input
                            type="text"
                            name="appearance[{{ $key }}]"
                            id="appearance_{{ $key }}"
                            value="{{ $value }}"
                            placeholder="#RRGGBB"
                            pattern="^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$"
                            class="block w-full rounded-lg border-0 px-3 py-2 font-mono text-xs text-wr-body shadow-sm ring-1 ring-inset ring-wr-navy/20 placeholder:text-wr-body/40 focus:ring-2 focus:ring-inset focus:ring-wr-teal"
                        >
                        <button type="button" data-color-clear="appearance_{{ $key }}" class="shrink-0 text-xs text-wr-body/60 hover:text-red-600">Clear</button>
                    </div>
                    @error("appearance.$key")
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            <x-ui.media-field
                name="appearance[background_image]"
                label="Background image"
                :value="$appearance('background_image')"
                hint="Sits behind the block, under a dark overlay. Storage path of an uploaded image."
            />
        </div>
    </fieldset>

    <x-ui.checkbox
        name="is_active"
        label="Active"
        :checked="$block->is_active ?? true"
    />
</div>

@push('scripts')
    <script>
        window.wrBlockRegistry = @json($registry);

        // Runs after the deferred app.js module has exposed jQuery on window.
        document.addEventListener('DOMContentLoaded', function () {
            var $ = window.jQuery;
            if (! $) {
                return;
            }

            // Keep each native colour picker in sync with its hex text input.
            $('[data-color-picker]').on('input', function () {
                $('#' + $(this).data('color-picker')).val($(this).val());
            });
            $('[data-color-clear]').on('click', function () {
                $('#' + $(this).data('color-clear')).val('').trigger('change');
            });

            // Show the selected block type's description under the field.
            var $type = $('#block_type');
            function currentBlock() {
                return window.wrBlockRegistry[$type.val().trim()] || null;
            }
            function refreshHelp() {
                var block = currentBlock();
                $('[data-block-desc]').text(block ? block.description + ' ' : '');
            }
            $type.on('input change', refreshHelp);
            refreshHelp();

            // Fill the JSON editor with the block type's example content.
            $('[data-insert-example]').on('click', function () {
                var block = currentBlock();
                if (! block) {
                    alert('Pick a known block type first — see the block reference for the list.');
                    return;
                }
                var $meta = $('#block_meta_json');
                if ($meta.val().trim() && $meta.val().trim() !== '{}' && ! confirm('Replace the current content with the example?')) {
                    return;
                }
                $meta.val(JSON.stringify(block.example, null, 2));
            });
        });
    </script>
@endpush
