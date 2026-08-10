<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NavigationItemRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'routing_slug' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:navigation_items,id'],
            'priority_weight' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'priority_weight' => $this->priority_weight ?? 0,
            'parent_id' => $this->parent_id ?: null,
        ]);
    }
}
