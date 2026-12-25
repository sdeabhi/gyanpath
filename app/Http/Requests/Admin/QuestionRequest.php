<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'chapter_id' => ['nullable', 'integer', 'exists:chapters,id'],
            'topic_id' => ['nullable', 'integer', 'exists:topics,id'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'question_en' => ['required', 'string', 'max:2000'],
            'question_hi' => ['nullable', 'string', 'max:2000'],
            'explanation_en' => ['nullable', 'string', 'max:3000'],
            'explanation_hi' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(ContentStatus::values())],
        ];
    }
}
