<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TopicRequest extends FormRequest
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
        $topicId = $this->route('topic')?->id;
        $chapterId = $this->input('chapter_id');

        return [
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash:ascii',
                Rule::unique('topics', 'slug')
                    ->where(fn ($query) => $query->where('chapter_id', $chapterId))
                    ->ignore($topicId),
            ],
            'title_en' => ['required', 'string', 'max:255'],
            'title_hi' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_hi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(ContentStatus::values())],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
