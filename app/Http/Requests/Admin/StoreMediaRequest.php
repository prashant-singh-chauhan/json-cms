<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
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
        return [
            // Images only, capped at 4 MB. `image` also blocks SVG (no inline-script risk).
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ];
    }
}
