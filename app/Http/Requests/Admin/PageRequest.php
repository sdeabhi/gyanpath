<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    private const RESERVED_SLUGS = [
        'admin',
        'api',
        'build',
        'categories',
        'lessons',
        'locale',
        'login',
        'logout',
        'quizzes',
        'robots',
        'search',
        'sitemap',
        'storage',
        'subjects',
        'up',
    ];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $slug = filled($this->input('slug'))
            ? (string) $this->input('slug')
            : (string) $this->input('title_en');

        if ($slug !== '') {
            $this->merge(['slug' => Str::slug($slug)]);
        }
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id;

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash:ascii',
                Rule::notIn(self::RESERVED_SLUGS),
                Rule::unique('pages', 'slug')->ignore($pageId),
            ],
            'title_en' => ['required', 'string', 'max:255'],
            'title_hi' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_hi' => ['nullable', 'string', 'max:500'],
            'content_en' => ['nullable', 'string', 'max:200000'],
            'content_hi' => ['nullable', 'string', 'max:200000'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_hi' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_hi' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(ContentStatus::values())],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
