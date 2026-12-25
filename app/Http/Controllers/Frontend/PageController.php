<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $page, NavigationService $navigation): View
    {
        $pages = [
            'about' => [
                'title' => 'About Us',
                'description' => 'Learn about GyanPath, our mission, and our bilingual competitive exam preparation platform.',
                'sections' => [
                    ['heading' => 'Our Mission', 'body' => 'GyanPath provides free, structured, bilingual (English and Hindi) study material, chapter-wise notes, and practice quizzes for Indian government and competitive examination aspirants.'],
                    ['heading' => 'What We Cover', 'body' => 'We organize syllabus-aligned content across Reasoning, Mathematics, General Knowledge, State GK (Uttar Pradesh GK, Bihar GK), English, Hindi, Computer Knowledge, and General Science.'],
                ],
            ],
            'contact' => [
                'title' => 'Contact Us',
                'description' => 'Reach out to the GyanPath team for content corrections, feedback, or general inquiries.',
                'sections' => [
                    ['heading' => 'Get in Touch', 'body' => 'If you notice an error in any lesson, question, or translation, please report it so our editorial team can review and update the material promptly.'],
                    ['heading' => 'Editorial Support', 'body' => 'We welcome suggestions for new exam chapters, topic requests, and bilingual improvements from students and educators.'],
                ],
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'description' => 'How GyanPath handles session preferences, cookies, and user privacy.',
                'sections' => [
                    ['heading' => 'Information We Store', 'body' => 'GyanPath uses essential session cookies to remember your selected language (English or Hindi) and local browser storage for your light/dark theme preference.'],
                    ['heading' => 'Third-Party Services', 'body' => 'If advertising or analytics services are enabled in the future, this policy will be updated with clear disclosure and consent options.'],
                ],
            ],
            'terms' => [
                'title' => 'Terms and Conditions',
                'description' => 'Terms of use for accessing GyanPath educational resources and practice quizzes.',
                'sections' => [
                    ['heading' => 'Acceptable Use', 'body' => 'All study notes, MCQs, and quizzes on GyanPath are provided for personal educational preparation. Automated scraping or commercial redistribution without permission is prohibited.'],
                    ['heading' => 'Content Updates', 'body' => 'Syllabus details and exam patterns may change over time; we periodically review and update lessons to keep them accurate.'],
                ],
            ],
            'disclaimer' => [
                'title' => 'Disclaimer',
                'description' => 'Educational disclaimer for GyanPath study materials and exam preparation.',
                'sections' => [
                    ['heading' => 'Independent Educational Platform', 'body' => 'GyanPath is an independent educational resource and is not affiliated with any government body, examination commission (such as SSC, RRB, IBPS, UPPSC, UPSSSC, or BPSC), or official recruitment board.'],
                    ['heading' => 'Accuracy Notice', 'body' => 'While we strive for accuracy across English and Hindi materials, aspirants should always verify official notifications, dates, and syllabi from the respective examination authority.'],
                ],
            ],
            'editorial-policy' => [
                'title' => 'Editorial Policy',
                'description' => 'How GyanPath authors, reviews, and maintains bilingual educational content.',
                'sections' => [
                    ['heading' => 'Content Standards', 'body' => 'Every lesson and MCQ is structured around official exam syllabi, written in clear English and Hindi, and reviewed before publication (Draft -> Published).'],
                    ['heading' => 'Corrections', 'body' => 'Factual or typographical issues reported by learners are verified against standard textbooks and official sources and updated promptly.'],
                ],
            ],
        ];

        abort_unless(array_key_exists($page, $pages), 404);

        $data = $pages[$page];
        $categories = $navigation->getPublishedNavigation();

        $seo = new SeoMeta(
            title: $data['title'],
            description: $data['description'],
        );

        return view('frontend.pages.show', [
            'pageTitle' => $data['title'],
            'pageDescription' => $data['description'],
            'sections' => $data['sections'],
            'categories' => $categories,
            'seo' => $seo,
        ]);
    }
}
