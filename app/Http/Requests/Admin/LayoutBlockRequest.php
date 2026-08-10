<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LayoutBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hex = 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/';

        return [
            // Block types map to a blocks/_{type}.blade.php partial — snake_case.
            'block_type' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/'],
            'priority_weight' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['boolean'],
            // Meta is edited as raw JSON in the fallback editor; must parse.
            'block_meta_json' => ['nullable', 'json'],
            // Shared "Appearance" fields, merged into the block meta on save.
            'appearance' => ['nullable', 'array'],
            'appearance.background_color' => ['nullable', 'string', $hex],
            'appearance.text_color' => ['nullable', 'string', $hex],
            'appearance.accent_color' => ['nullable', 'string', $hex],
            'appearance.background_image' => ['nullable', 'string', 'max:255'],
            // Shared "Content image" fields, also merged into the block meta.
            'image' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'block_type.regex' => 'The block type may only contain lowercase letters, numbers and underscores.',
            'block_meta_json.json' => 'The block content must be valid JSON.',
            'appearance.*.regex' => 'Colours must be a hex value like #0B1F3A.',
        ];
    }
}
