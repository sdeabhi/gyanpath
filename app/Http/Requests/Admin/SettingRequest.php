<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.site_tagline.value_en' => ['nullable', 'string', 'max:255'],
            'settings.site_tagline.value_hi' => ['nullable', 'string', 'max:255'],
            'settings.hero_headline.value_en' => ['nullable', 'string', 'max:255'],
            'settings.hero_headline.value_hi' => ['nullable', 'string', 'max:255'],
            'settings.hero_badge.value_en' => ['nullable', 'string', 'max:255'],
            'settings.hero_badge.value_hi' => ['nullable', 'string', 'max:255'],
            'settings.footer_about.value_en' => ['nullable', 'string', 'max:1000'],
            'settings.footer_about.value_hi' => ['nullable', 'string', 'max:1000'],
            'settings.contact_email.value_en' => ['nullable', 'email', 'max:255'],
            'settings.home_featured_subjects_count.value_en' => ['nullable', 'integer', 'min:1', 'max:24'],
            'settings.home_recent_lessons_count.value_en' => ['nullable', 'integer', 'min:1', 'max:20'],
            'settings.ads_enabled.value_en' => ['nullable', 'in:0,1'],
            'settings.default_meta_description.value_en' => ['nullable', 'string', 'max:500'],
            'settings.default_meta_description.value_hi' => ['nullable', 'string', 'max:500'],
            'settings.announcement_enabled.value_en' => ['nullable', 'in:0,1'],
            'settings.announcement_text.value_en' => ['nullable', 'string', 'max:300'],
            'settings.announcement_text.value_hi' => ['nullable', 'string', 'max:300'],
            'settings.announcement_url.value_en' => ['nullable', 'url:http,https', 'max:500'],
        ];
    }
}
