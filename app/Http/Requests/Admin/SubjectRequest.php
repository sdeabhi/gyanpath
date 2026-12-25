<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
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
        $subjectId = $this->route('subject')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash:ascii', Rule::unique('subjects', 'slug')->ignore($subjectId)],
            'name_en' => ['required', 'string', 'max:255'],
            'name_hi' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_hi' => ['nullable', 'string', 'max:2000'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_hi' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_hi' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(ContentStatus::values())],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
