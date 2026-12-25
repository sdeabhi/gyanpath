<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'site_tagline', 'group' => 'branding', 'type' => 'text', 'value_en' => 'Bilingual Learning & Competitive Exam Preparation', 'value_hi' => 'द्विभाषी शिक्षा और प्रतियोगी परीक्षा तैयारी मंच'],
            ['key' => 'hero_headline', 'group' => 'branding', 'type' => 'text', 'value_en' => 'Learn Better. Prepare Smarter. Succeed Faster.', 'value_hi' => 'बेहतर सीखें। स्मार्ट तैयारी करें। तेजी से सफल हों।'],
            ['key' => 'hero_badge', 'group' => 'branding', 'type' => 'text', 'value_en' => 'SSC • Railway • Banking • UPSSSC • BPSC • Police', 'value_hi' => 'SSC • रेलवे • बैंकिंग • UPSSSC • BPSC • पुलिस'],
            ['key' => 'footer_about', 'group' => 'branding', 'type' => 'textarea', 'value_en' => 'GyanPath provides structured bilingual (English & Hindi) study materials, chapters, and practice quizzes for Indian competitive exams.', 'value_hi' => 'ज्ञानपथ भारतीय प्रतियोगी परीक्षाओं के लिए अंग्रेजी और हिंदी में व्यवस्थित अध्ययन सामग्री, अध्याय और अभ्यास क्विज़ प्रदान करता है।'],
            ['key' => 'contact_email', 'group' => 'branding', 'type' => 'email', 'value_en' => '', 'value_hi' => ''],
            ['key' => 'home_featured_subjects_count', 'group' => 'homepage', 'type' => 'integer', 'value_en' => '8', 'value_hi' => '8'],
            ['key' => 'home_recent_lessons_count', 'group' => 'homepage', 'type' => 'integer', 'value_en' => '4', 'value_hi' => '4'],
            ['key' => 'ads_enabled', 'group' => 'homepage', 'type' => 'boolean', 'value_en' => '1', 'value_hi' => '1'],
            ['key' => 'default_meta_description', 'group' => 'seo', 'type' => 'textarea', 'value_en' => 'Prepare for Indian government and competitive exams with structured English and Hindi lessons, chapters, and MCQs on GyanPath.', 'value_hi' => 'ज्ञानपथ पर अंग्रेजी और हिंदी में व्यवस्थित पाठ, अध्याय और एमसीक्यू के साथ भारतीय प्रतियोगी परीक्षाओं की तैयारी करें।'],
            ['key' => 'announcement_enabled', 'group' => 'announcement', 'type' => 'boolean', 'value_en' => '0', 'value_hi' => '0'],
            ['key' => 'announcement_text', 'group' => 'announcement', 'type' => 'text', 'value_en' => '', 'value_hi' => ''],
            ['key' => 'announcement_url', 'group' => 'announcement', 'type' => 'url', 'value_en' => '', 'value_hi' => ''],
        ];

        foreach ($defaults as $setting) {
            SiteSetting::query()->firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        SiteSetting::clearCache();
    }
}
