<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Page;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSeeder extends Seeder
{
    use SeedsSafely;

    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about',
                'title_en' => 'About Us',
                'title_hi' => 'हमारे बारे में',
                'description_en' => 'Learn about GyanPath, our mission, and our bilingual competitive exam preparation platform.',
                'description_hi' => 'ज्ञानपथ, हमारे उद्देश्य और द्विभाषी प्रतियोगी परीक्षा तैयारी मंच के बारे में जानें।',
                'content_en' => "Our Mission\nGyanPath provides free, structured, bilingual (English and Hindi) study material, chapter-wise notes, and practice quizzes for Indian government and competitive examination aspirants.\n\nWhat We Cover\nWe organize syllabus-aligned content across Reasoning, Mathematics, General Knowledge, State GK (Uttar Pradesh GK, Bihar GK), English, Hindi, Computer Knowledge, and General Science.",
                'content_hi' => "हमारा उद्देश्य\nज्ञानपथ भारतीय सरकारी और प्रतियोगी परीक्षाओं की तैयारी कर रहे छात्रों के लिए निःशुल्क, व्यवस्थित और द्विभाषी (अंग्रेजी और हिंदी) अध्ययन सामग्री, अध्याय-वार नोट्स और अभ्यास क्विज़ प्रदान करता है।\n\nहम क्या कवर करते हैं\nहम तर्कशक्ति, गणित, सामान्य ज्ञान, राज्य सामान्य ज्ञान (उत्तर प्रदेश, बिहार), अंग्रेजी, हिंदी, कंप्यूटर ज्ञान और सामान्य विज्ञान की पाठ्यक्रम-आधारित सामग्री उपलब्ध कराते हैं।",
                'sort_order' => 1,
            ],
            [
                'slug' => 'contact',
                'title_en' => 'Contact Us',
                'title_hi' => 'संपर्क करें',
                'description_en' => 'Reach out to the GyanPath team for content corrections, feedback, or general inquiries.',
                'description_hi' => 'सामग्री सुधार, सुझाव या सामान्य प्रश्नों के लिए ज्ञानपथ टीम से संपर्क करें।',
                'content_en' => "Get in Touch\nIf you notice an error in any lesson, question, or translation, please report it so our editorial team can review and update the material promptly.\n\nEditorial Support\nWe welcome suggestions for new exam chapters, topic requests, and bilingual improvements from students and educators.",
                'content_hi' => "संपर्क में रहें\nयदि आपको किसी पाठ, प्रश्न या अनुवाद में कोई त्रुटि दिखाई दे, तो कृपया हमें सूचित करें ताकि हमारी संपादकीय टीम उसे शीघ्र सुधार सके।\n\nसंपादकीय सहायता\nहम छात्रों और शिक्षकों से नए अध्यायों, विषयों और द्विभाषी सुधार के सुझावों का स्वागत करते हैं।",
                'sort_order' => 2,
            ],
            [
                'slug' => 'privacy-policy',
                'title_en' => 'Privacy Policy',
                'title_hi' => 'गोपनीयता नीति',
                'description_en' => 'How GyanPath handles session preferences, cookies, and user privacy.',
                'description_hi' => 'ज्ञानपथ सेशन प्राथमिकताओं, कुकीज़ और उपयोगकर्ता गोपनीयता का प्रबंधन कैसे करता है।',
                'content_en' => "Information We Store\nGyanPath uses essential session cookies to remember your selected language (English or Hindi) and local browser storage for your light/dark theme preference.\n\nThird-Party Services\nIf advertising or analytics services are enabled in the future, this policy will be updated with clear disclosure and consent options.",
                'content_hi' => "हम कौन सी जानकारी सहेजते हैं\nज्ञानपथ आपकी चुनी गई भाषा (अंग्रेजी या हिंदी) को याद रखने के लिए आवश्यक सेशन कुकीज़ और लाइट/डार्क थीम के लिए लोकल ब्राउज़र स्टोरेज का उपयोग करता है।\n\nतृतीय-पक्ष सेवाएं\nयदि भविष्य में विज्ञापन या एनालिटिक्स सेवाएं सक्षम की जाती हैं, तो इस नीति को स्पष्ट जानकारी और सहमति विकल्पों के साथ अपडेट किया जाएगा।",
                'sort_order' => 3,
            ],
            [
                'slug' => 'terms',
                'title_en' => 'Terms and Conditions',
                'title_hi' => 'नियम और शर्तें',
                'description_en' => 'Terms of use for accessing GyanPath educational resources and practice quizzes.',
                'description_hi' => 'ज्ञानपथ के शैक्षणिक संसाधनों और अभ्यास क्विज़ के उपयोग की शर्तें।',
                'content_en' => "Acceptable Use\nAll study notes, MCQs, and quizzes on GyanPath are provided for personal educational preparation. Automated scraping or commercial redistribution without permission is prohibited.\n\nContent Updates\nSyllabus details and exam patterns may change over time; we periodically review and update lessons to keep them accurate.",
                'content_hi' => "स्वीकार्य उपयोग\nज्ञानपथ पर सभी अध्ययन नोट्स, एमसीक्यू और क्विज़ व्यक्तिगत शैक्षणिक तैयारी के लिए हैं। अनुमति के बिना स्वचालित स्क्रैपिंग या व्यावसायिक पुनर्वितरण वर्जित है।\n\nसामग्री अपडेट\nपाठ्यक्रम और परीक्षा पैटर्न समय-समय पर बदल सकते हैं; हम उन्हें सटीक बनाए रखने के लिए नियमित समीक्षा करते हैं।",
                'sort_order' => 4,
            ],
            [
                'slug' => 'disclaimer',
                'title_en' => 'Disclaimer',
                'title_hi' => 'अस्वीकरण',
                'description_en' => 'Educational disclaimer for GyanPath study materials and exam preparation.',
                'description_hi' => 'ज्ञानपथ अध्ययन सामग्री और परीक्षा तैयारी के लिए शैक्षणिक अस्वीकरण।',
                'content_en' => "Independent Educational Platform\nGyanPath is an independent educational resource and is not affiliated with any government body, examination commission (such as SSC, RRB, IBPS, UPPSC, UPSSSC, or BPSC), or official recruitment board.\n\nAccuracy Notice\nWhile we strive for accuracy across English and Hindi materials, aspirants should always verify official notifications, dates, and syllabi from the respective examination authority.",
                'content_hi' => "स्वतंत्र शैक्षणिक मंच\nज्ञानपथ एक स्वतंत्र शैक्षणिक संसाधन है और किसी भी सरकारी संस्था, परीक्षा आयोग (जैसे SSC, RRB, IBPS, UPPSC, UPSSSC या BPSC) या आधिकारिक भर्ती बोर्ड से संबद्ध नहीं है।\n\nसटीकता सूचना\nयद्यपि हम अंग्रेजी और हिंदी सामग्री को सटीक रखने का पूरा प्रयास करते हैं, अभ्यर्थियों को हमेशा आधिकारिक अधिसूचना, तिथियां और पाठ्यक्रम संबंधित परीक्षा प्राधिकरण से सत्यापित करने चाहिए।",
                'sort_order' => 5,
            ],
            [
                'slug' => 'editorial-policy',
                'title_en' => 'Editorial Policy',
                'title_hi' => 'संपादकीय नीति',
                'description_en' => 'How GyanPath authors, reviews, and maintains bilingual educational content.',
                'description_hi' => 'ज्ञानपथ द्विभाषी शैक्षणिक सामग्री कैसे तैयार, समीक्षा और अपडेट करता है।',
                'content_en' => "Content Standards\nEvery lesson and MCQ is structured around official exam syllabi, written in clear English and Hindi, and reviewed before publication (Draft -> Published).\n\nCorrections\nFactual or typographical issues reported by learners are verified against standard textbooks and official sources and updated promptly.",
                'content_hi' => "सामग्री मानक\nप्रत्येक पाठ और एमसीक्यू आधिकारिक परीक्षा पाठ्यक्रम के आधार पर स्पष्ट अंग्रेजी और हिंदी में लिखा जाता है और प्रकाशन (ड्राफ्ट -> प्रकाशित) से पहले उसकी समीक्षा की जाती है।\n\nसुधार\nछात्रों द्वारा बताई गई तथ्यात्मक या टाइपिंग त्रुटियों को मानक पुस्तकों और आधिकारिक स्रोतों से सत्यापित कर शीघ्र अपडेट किया जाता है।",
                'sort_order' => 6,
            ],
        ];

        $fillIfBlank = [
            'title_hi',
            'description_en',
            'description_hi',
            'content_en',
            'content_hi',
            'meta_title_en',
            'meta_title_hi',
            'meta_description_en',
            'meta_description_hi',
        ];

        DB::transaction(function () use ($pages, $fillIfBlank): void {
            foreach ($pages as $page) {
                $this->seedRecordSafely(
                    Page::class,
                    ['slug' => $page['slug']],
                    [
                        ...$page,
                        'meta_title_en' => $page['title_en'],
                        'meta_title_hi' => $page['title_hi'],
                        'meta_description_en' => $page['description_en'],
                        'meta_description_hi' => $page['description_hi'],
                        'status' => ContentStatus::Published->value,
                    ],
                    $fillIfBlank,
                );
            }
        });
    }
}
