<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageStructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The admin middleware already guards this route group.
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'page_identifier' => [
                'required',
                'string',
                'max:255',
                // Lowercase slug tokens; colon/slash allowed for fallback identifiers.
                'regex:/^[a-z0-9\-:\/]+$/',
                Rule::unique('page_structures', 'page_identifier')->ignore($this->route('page')),
            ],
            'title' => ['required', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $identifier = trim((string) $this->page_identifier);

        $this->merge([
            // Auto-derive the identifier from the title when left blank (matches how
            // tag/service slugs work). Explicit identifiers — incl. lp:/fallback keys —
            // are kept as typed.
            'page_identifier' => $identifier !== '' ? $identifier : Str::slug((string) $this->title),
            // An unchecked checkbox sends nothing; normalise to a real boolean.
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'page_identifier.regex' => 'The identifier may only contain lowercase letters, numbers, hyphens, colons and slashes.',
        ];
    }
}
