<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('name_en'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('name_en'))]);
        }
    }

    public function rules(): array
    {
        $tagId = $this->route('tag')?->id;

        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash:ascii', Rule::unique('tags', 'slug')->ignore($tagId)],
            'name_en' => ['required', 'string', 'max:255'],
            'name_hi' => ['nullable', 'string', 'max:255'],
        ];
    }
}
