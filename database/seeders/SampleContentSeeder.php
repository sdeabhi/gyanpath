<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedReasoning();
        $this->seedUttarPradeshGk();
    }

    private function seedReasoning(): void
    {
        $subject = Subject::query()->where('slug', 'reasoning')->first();
        if (! $subject) {
            return;
        }

        $subject->update([
            'description_en' => 'Master Verbal, Non-Verbal, and Analytical Reasoning step by step for SSC CGL, CHSL, Railway RRB NTPC, UP Police, and Banking examinations.',
            'description_hi' => 'एसएससी सीजीएल, सीएचएसएल, रेलवे आरआरबी एनटीपीसी, यूपी पुलिस और बैंकिंग परीक्षाओं के लिए वर्बल और नॉन-वर्बल रीजनिंग।',
        ]);

        $chaptersData = [
            [
                'slug' => 'coding-decoding-letter-patterns',
                'title_en' => 'Coding-Decoding & Letter Patterns',
                'title_hi' => 'कोडिंग-डिकोडिंग और अक्षर पैटर्न',
                'description_en' => 'Alphabetical positions, reverse pairs, shift ciphers, and substitution coding asked in SSC & Railway.',
                'description_hi' => 'एसएससी और रेलवे में पूछे जाने वाले वर्णमाला स्थान, विपरीत जोड़े और शिफ्ट कोडिंग।',
                'sort_order' => 1,
                'topics' => [
                    ['slug' => 'letter-shifting', 'title_en' => 'Letter Shifting', 'title_hi' => 'अक्षर शिफ्टिंग', 'lesson_slug' => 'reasoning-letter-shifting-basics'],
                    ['slug' => 'number-coding', 'title_en' => 'Number Coding', 'title_hi' => 'संख्या कोडिंग', 'lesson_slug' => 'reasoning-number-coding-rules'],
                ],
            ],
            [
                'slug' => 'analogy-classification-series',
                'title_en' => 'Analogy, Classification & Number Series',
                'title_hi' => 'सादृश्यता, वर्गीकरण और संख्या श्रृंखला',
                'description_en' => 'Word relationships, odd-one-out rules, prime/square differences, and missing number patterns.',
                'description_hi' => 'शब्द संबंध, विषम छांटना, अभाज्य/वर्ग अंतर और लुप्त संख्या पैटर्न।',
                'sort_order' => 2,
                'topics' => [
                    ['slug' => 'word-analogy', 'title_en' => 'Word Analogy', 'title_hi' => 'शब्द सादृश्यता', 'lesson_slug' => 'reasoning-word-analogy-guide'],
                    ['slug' => 'number-series', 'title_en' => 'Number Series', 'title_hi' => 'संख्या श्रृंखला', 'lesson_slug' => 'reasoning-number-series-patterns'],
                ],
            ],
            [
                'slug' => 'blood-relations-direction-sense',
                'title_en' => 'Blood Relations & Direction Sense',
                'title_hi' => 'रक्त संबंध और दिशा ज्ञान',
                'description_en' => 'Family tree diagrams, coded relation symbols, shadow directions, and Pythagoras distance problems.',
                'description_hi' => 'पारिवारिक वृक्ष आरेख, कोडित संबंध प्रतीक और दिशा-दूरी प्रश्न।',
                'sort_order' => 3,
                'topics' => [
                    ['slug' => 'family-tree-basics', 'title_en' => 'Family Tree Basics', 'title_hi' => 'पारिवारिक वृक्ष मूल बातें', 'lesson_slug' => 'reasoning-blood-relations-family-tree'],
                ],
            ],
        ];

        $firstTopic = null;

        foreach ($chaptersData as $chData) {
            $chapter = Chapter::query()->updateOrCreate(
                ['subject_id' => $subject->id, 'slug' => $chData['slug']],
                [
                    'title_en' => $chData['title_en'],
                    'title_hi' => $chData['title_hi'],
                    'description_en' => $chData['description_en'],
                    'description_hi' => $chData['description_hi'],
                    'status' => ContentStatus::Published->value,
                    'sort_order' => $chData['sort_order'],
                ]
            );

            foreach ($chData['topics'] as $index => $tData) {
                $topic = Topic::query()->updateOrCreate(
                    ['chapter_id' => $chapter->id, 'slug' => $tData['slug']],
                    [
                        'title_en' => $tData['title_en'],
                        'title_hi' => $tData['title_hi'],
                        'status' => ContentStatus::Published->value,
                        'sort_order' => $index + 1,
                    ]
                );

                $firstTopic ??= $topic;

                Lesson::query()->updateOrCreate(
                    ['slug' => $tData['lesson_slug']],
                    [
                        'topic_id' => $topic->id,
                        'content_type' => ContentType::Lesson->value,
                        'title_en' => $tData['title_en'] . ' — Core Concepts',
                        'title_hi' => $tData['title_hi'] . ' — मुख्य अवधारणाएं',
                        'summary_en' => 'Essential rules, solved examples, and exam shortcuts for ' . $tData['title_en'] . '.',
                        'summary_hi' => $tData['title_hi'] . ' के लिए महत्वपूर्ण नियम, हल किए गए उदाहरण और परीक्षा शॉर्टकट।',
                        'content_en' => "Remember the EJOTY rule (E=5, J=10, O=15, T=20, Y=25) to recall English alphabet positions in seconds.\n\nAlways check forward shift (+1, +2, +3), backward shift (-1, -2, -3), and opposite letter pairs (A-Z, B-Y, C-X) before attempting complex patterns.",
                        'content_hi' => "अंग्रेजी वर्णमाला के स्थान याद रखने के लिए EJOTY नियम (E=5, J=10, O=15, T=20, Y=25) का उपयोग करें।\n\nजटिल पैटर्न से पहले हमेशा आगे की शिफ्ट (+1, +2), पीछे की शिफ्ट (-1, -2) और विपरीत अक्षर जोड़े (A-Z, B-Y) जांचें।",
                        'reading_time_minutes' => 8,
                        'status' => ContentStatus::Published->value,
                        'sort_order' => $index + 1,
                        'published_at' => now(),
                    ]
                );
            }
        }

        if ($firstTopic) {
            $question = Question::query()->updateOrCreate(
                ['topic_id' => $firstTopic->id, 'question_en' => 'If CAT is coded as 3120, what is the code for DOG?'],
                [
                    'subject_id' => $subject->id,
                    'chapter_id' => $firstTopic->chapter_id,
                    'question_hi' => 'यदि CAT को 3120 लिखा जाता है, तो DOG का कोड क्या होगा?',
                    'explanation_en' => 'Each letter is replaced by its alphabetical position: D=4, O=15, G=7 -> 4157.',
                    'explanation_hi' => 'प्रत्येक अक्षर को उसके वर्णमाला क्रम से बदला गया है: D=4, O=15, G=7 -> 4157।',
                    'status' => ContentStatus::Published->value,
                ]
            );

            $options = [
                ['option_en' => '4157', 'option_hi' => '4157', 'is_correct' => true, 'sort_order' => 1],
                ['option_en' => '4167', 'option_hi' => '4167', 'is_correct' => false, 'sort_order' => 2],
                ['option_en' => '3157', 'option_hi' => '3157', 'is_correct' => false, 'sort_order' => 3],
                ['option_en' => '4158', 'option_hi' => '4158', 'is_correct' => false, 'sort_order' => 4],
            ];

            foreach ($options as $opt) {
                QuestionOption::query()->updateOrCreate(
                    ['question_id' => $question->id, 'sort_order' => $opt['sort_order']],
                    $opt
                );
            }

            $quiz = Quiz::query()->updateOrCreate(
                ['slug' => 'ssc-reasoning-coding-quiz'],
                [
                    'subject_id' => $subject->id,
                    'chapter_id' => $firstTopic->chapter_id,
                    'title_en' => 'SSC Reasoning Coding-Decoding Quiz',
                    'title_hi' => 'एसएससी रीजनिंग कोडिंग-डिकोडिंग क्विज़',
                    'description_en' => 'Quick practice test on alphabetical coding and letter shifting.',
                    'description_hi' => 'वर्णमाला कोडिंग और अक्षर शिफ्टिंग पर त्वरित अभ्यास परीक्षा।',
                    'duration_minutes' => 10,
                    'total_marks' => 1,
                    'passing_score' => 1,
                    'status' => ContentStatus::Published->value,
                    'sort_order' => 1,
                    'published_at' => now(),
                ]
            );

            $quiz->questions()->syncWithoutDetaching([$question->id => ['marks' => 1, 'sort_order' => 1]]);
        }
    }

    private function seedUttarPradeshGk(): void
    {
        $subject = Subject::query()->where('slug', 'uttar-pradesh-gk')->first();
        if (! $subject) {
            return;
        }

        $subject->update([
            'description_en' => 'Complete History, Geography, Districts, Economy, and Culture of Uttar Pradesh for UPPSC, UPSSSC PET, and UP Police.',
            'description_hi' => 'यूपीपीएससी, यूपीएसएसएससी पीईटी और यूपी पुलिस के लिए उत्तर प्रदेश का संपूर्ण इतिहास, भूगोल, जिले और संस्कृति।',
        ]);

        $chapter = Chapter::query()->updateOrCreate(
            ['subject_id' => $subject->id, 'slug' => 'history-of-uttar-pradesh'],
            [
                'title_en' => 'History of Uttar Pradesh',
                'title_hi' => 'उत्तर प्रदेश का इतिहास',
                'description_en' => 'Prehistoric Belan Valley, Indus Valley site Alamgirpur, and 8 Mahajanapadas in UP.',
                'description_hi' => 'बेलन घाटी, आलमगीरपुर और उत्तर प्रदेश के 8 महाजनपद।',
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
            ]
        );

        $topic = Topic::query()->updateOrCreate(
            ['chapter_id' => $chapter->id, 'slug' => 'ancient-history-of-up'],
            [
                'title_en' => 'Ancient History',
                'title_hi' => 'प्राचीन इतिहास',
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
            ]
        );

        Lesson::query()->updateOrCreate(
            ['slug' => 'ancient-history-of-uttar-pradesh'],
            [
                'topic_id' => $topic->id,
                'content_type' => ContentType::Lesson->value,
                'title_en' => 'Ancient History of Uttar Pradesh',
                'title_hi' => 'उत्तर प्रदेश का प्राचीन इतिहास',
                'summary_en' => 'From Paleolithic settlements in Belan Valley and Alamgirpur to 8 out of 16 Mahajanapadas.',
                'summary_hi' => 'बेलन घाटी और आलमगीरपुर से लेकर 16 में से 8 महाजनपदों तक का इतिहास।',
                'content_en' => "Early human evidence in Uttar Pradesh comes from the Belan Valley (Prayagraj) and Koldihwa, known for the earliest evidence of rice cultivation.\n\nAlamgirpur (Meerut) on the Hindon River marked the easternmost boundary of the Indus Valley Civilization.\n\nAccording to the Buddhist text Anguttara Nikaya, 8 of the 16 Mahajanapadas—including Kashi (Varanasi), Kosala (Shravasti/Ayodhya), Vatsa (Kaushambi), Malla (Kushinagar), and Shurasena (Mathura)—were located in present-day Uttar Pradesh.",
                'content_hi' => "उत्तर प्रदेश में प्रारंभिक मानव साक्ष्य बेलन घाटी (प्रयागराज) और कोल्डीहवा से मिलते हैं, जो चावल की खेती के प्राचीनतम साक्ष्य के लिए प्रसिद्ध है।\n\nहिंडन नदी पर स्थित आलमगीरपुर (मेरठ) सिंधु घाटी सभ्यता की सबसे पूर्वी सीमा थी।\n\nबौद्ध ग्रंथ अंगुत्तर निकाय के अनुसार 16 महाजनपदों में से 8 महाजनपद (काशी, कोशल, वत्स, मल्ल, शूरसेन आदि) वर्तमान उत्तर प्रदेश में स्थित थे।",
                'reading_time_minutes' => 10,
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
                'published_at' => now(),
            ]
        );
    }
}
