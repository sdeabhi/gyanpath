<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $updates = [
            'is_shuffled' => $this->boolean('is_shuffled'),
        ];

        if (blank($this->input('slug')) && filled($this->input('title_en'))) {
            $updates['slug'] = Str::slug((string) $this->input('title_en'));
        }

        $this->merge($updates);
    }

    public function rules(): array
    {
        $quizId = $this->route('quiz')?->id;

        return [
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'chapter_id' => ['nullable', 'integer', 'exists:chapters,id'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash:ascii', Rule::unique('quizzes', 'slug')->ignore($quizId)],
            'title_en' => ['required', 'string', 'max:255'],
            'title_hi' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_hi' => ['nullable', 'string', 'max:2000'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_hi' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_hi' => ['nullable', 'string', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'total_marks' => ['required', 'integer', 'min:1', 'max:500'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:500'],
            'is_shuffled' => ['required', 'boolean'],
            'status' => ['required', Rule::in(ContentStatus::values())],
            'sort_order' => ['required', 'integer', 'min:0'],
            'questions' => ['nullable', 'array'],
            'questions.*' => ['integer', 'exists:questions,id'],
        ];
    }
}
