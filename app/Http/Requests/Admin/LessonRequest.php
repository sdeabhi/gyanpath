<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('title_en'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('title_en'))]);
        }
    }

    public function rules(): array
    {
        $lessonId = $this->route('lesson')?->id;

        return [
            'topic_id' => ['required', 'integer', 'exists:topics,id'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash:ascii', Rule::unique('lessons', 'slug')->ignore($lessonId)],
            'content_type' => ['required', Rule::in(ContentType::values())],
            'title_en' => ['required', 'string', 'max:255'],
            'title_hi' => ['nullable', 'string', 'max:255'],
            'summary_en' => ['nullable', 'string', 'max:1000'],
            'summary_hi' => ['nullable', 'string', 'max:1000'],
            'content_en' => ['nullable', 'string', 'max:200000'],
            'content_hi' => ['nullable', 'string', 'max:200000'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_hi' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_hi' => ['nullable', 'string', 'max:500'],
            'reading_time_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'status' => ['required', Rule::in(ContentStatus::values())],
            'sort_order' => ['required', 'integer', 'min:0'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
