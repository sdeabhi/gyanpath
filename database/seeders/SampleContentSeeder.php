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
use App\Models\Tag;
use App\Models\Topic;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;

class SampleContentSeeder extends Seeder
{
    use SeedsSafely;

    public function run(): void
    {
        $tagIds = $this->seedTags([
            ['slug' => 'ssc-cgl', 'name_en' => 'SSC CGL', 'name_hi' => 'एसएससी सीजीएल'],
            ['slug' => 'ssc-chsl', 'name_en' => 'SSC CHSL', 'name_hi' => 'एसएससी सीएचएसएल'],
            ['slug' => 'ssc-mts', 'name_en' => 'SSC MTS', 'name_hi' => 'एसएससी एमटीएस'],
            ['slug' => 'rrb-ntpc', 'name_en' => 'RRB NTPC', 'name_hi' => 'आरआरबी एनटीपीसी'],
            ['slug' => 'rrb-group-d', 'name_en' => 'RRB Group D', 'name_hi' => 'आरआरबी ग्रुप डी'],
            ['slug' => 'ibps-po', 'name_en' => 'IBPS PO', 'name_hi' => 'आईबीपीएस पीओ'],
            ['slug' => 'up-police-constable', 'name_en' => 'UP Police Constable', 'name_hi' => 'यूपी पुलिस कांस्टेबल'],
            ['slug' => 'upsssc-pet', 'name_en' => 'UPSSSC PET', 'name_hi' => 'यूपीएसएसएससी पीईटी'],
            ['slug' => 'uppsc', 'name_en' => 'UPPSC', 'name_hi' => 'यूपीपीएससी'],
            ['slug' => 'up-gk', 'name_en' => 'UP GK', 'name_hi' => 'यूपी जीके'],
            ['slug' => 'verbal-reasoning', 'name_en' => 'Verbal Reasoning', 'name_hi' => 'वर्बल रीजनिंग'],
            ['slug' => 'non-verbal-reasoning', 'name_en' => 'Non-Verbal Reasoning', 'name_hi' => 'नॉन-वर्बल रीजनिंग'],
            ['slug' => 'logical-reasoning', 'name_en' => 'Logical Reasoning', 'name_hi' => 'तार्किक रीजनिंग'],
            ['slug' => 'short-tricks', 'name_en' => 'Short Tricks', 'name_hi' => 'शॉर्ट ट्रिक्स'],
            ['slug' => 'previous-year-questions', 'name_en' => 'Previous Year Questions', 'name_hi' => 'पिछले वर्ष के प्रश्न'],
            ['slug' => 'bilingual-notes', 'name_en' => 'Bilingual Notes', 'name_hi' => 'द्विभाषी नोट्स'],
        ]);

        $this->seedReasoning($tagIds);
        $this->seedUttarPradeshGk($tagIds);
    }

    /**
     * @param  array<string, int>  $tagIds
     */
    private function seedReasoning(array $tagIds): void
    {
        $subject = Subject::query()->where('slug', 'reasoning')->first();
        if (! $subject) {
            return;
        }

        $questionMap = $this->seedChaptersAndLessons($subject->id, $this->reasoningCurriculum(), $tagIds);

        $chapterIds = Chapter::query()
            ->where('subject_id', $subject->id)
            ->pluck('id', 'slug');

        $quizzes = [
            [
                'slug' => 'ssc-reasoning-coding-decoding-speed-test',
                'chapter_id' => $chapterIds->get('coding-decoding-letter-patterns'),
                'title_en' => 'Coding-Decoding Speed Test (SSC CGL & CHSL)',
                'title_hi' => 'कोडिंग-डिकोडिंग स्पीड टेस्ट (एसएससी सीजीएल व सीएचएसएल)',
                'description_en' => 'Timed bilingual quiz on letter shifting, opposite letter pairs, number coding, and Chinese substitution coding.',
                'description_hi' => 'अक्षर शिफ्टिंग, विपरीत अक्षर जोड़े, संख्या कोडिंग और चाइनीज प्रतिस्थापन कोडिंग पर समयबद्ध द्विभाषी क्विज़।',
                'meta_title_en' => 'Coding-Decoding MCQ Quiz with Solutions (EN/HI) | GyanPath',
                'meta_title_hi' => 'कोडिंग-डिकोडिंग एमसीक्यू क्विज़ और हल | ज्ञानपथ',
                'duration_minutes' => 10,
                'passing_score' => 3,
                'sort_order' => 1,
                'keys' => ['cd_cat_dog', 'cd_opposite_f', 'cd_shift_map', 'cd_sum_bat', 'cd_chinese_morning'],
            ],
            [
                'slug' => 'reasoning-analogy-classification-series-quiz',
                'chapter_id' => $chapterIds->get('analogy-similarity'),
                'title_en' => 'Analogy, Classification & Number Series Practice Set',
                'title_hi' => 'सादृश्यता, वर्गीकरण और संख्या श्रृंखला अभ्यास सेट',
                'description_en' => 'High-frequency SSC & Railway RRB NTPC questions on word analogy, letter gaps, odd-one-out, and missing series terms.',
                'description_hi' => 'एसएससी और रेलवे आरआरबी एनटीपीसी के लिए शब्द सादृश्यता, अक्षर अंतर, विषम छांटना और संख्या श्रृंखला प्रश्न।',
                'meta_title_en' => 'Analogy & Number Series Quiz for SSC & RRB NTPC | GyanPath',
                'meta_title_hi' => 'सादृश्यता और संख्या श्रृंखला क्विज़ | ज्ञानपथ',
                'duration_minutes' => 12,
                'passing_score' => 4,
                'sort_order' => 2,
                'keys' => ['an_doctor', 'an_letter_gap', 'cl_cube', 'cl_prime', 'ns_n_plus_one', 'ns_gp_3'],
            ],
            [
                'slug' => 'up-police-reasoning-practice-set',
                'chapter_id' => null,
                'title_en' => 'UP Police & SSC GD Reasoning Practice Set',
                'title_hi' => 'यूपी पुलिस और एसएससी जीडी रीजनिंग अभ्यास सेट',
                'description_en' => 'Exam-focused mixed Reasoning MCQs covering Blood Relations, Direction, Venn Diagrams, BODMAS, Inequalities, Matrix, and Counting Triangles.',
                'description_hi' => 'रक्त संबंध, दिशा, वेन आरेख, बोडमास, असमानता, मैट्रिक्स और त्रिभुज गिनती पर आधारित अभ्यास प्रश्न।',
                'meta_title_en' => 'UP Police Reasoning Practice Set & Bilingual MCQs | GyanPath',
                'meta_title_hi' => 'यूपी पुलिस रीजनिंग प्रैक्टिस सेट और एमसीक्यू | ज्ञानपथ',
                'duration_minutes' => 15,
                'passing_score' => 5,
                'sort_order' => 3,
                'keys' => ['br_photo_uncle', 'dd_pythagoras', 'vd_india_up', 'mo_bodmas_11', 'mo_symbol_26', 'in_gt_d', 'mx_56', 'ct_10'],
            ],
            [
                'slug' => 'ssc-reasoning-mixed-mock-test',
                'chapter_id' => null,
                'title_en' => 'SSC CGL Full Reasoning Mixed Mock Test',
                'title_hi' => 'एसएससी सीजीएल पूर्ण रीजनिंग मिश्रित मॉक टेस्ट',
                'description_en' => 'Comprehensive bilingual mock covering Coding, Series, Blood Relations, Direction, Syllogism, Ranking, Clock, Calendar, Dice, and Math Operations.',
                'description_hi' => 'कोडिंग, श्रृंखला, रक्त संबंध, दिशा, न्याय निगमन, क्रम, घड़ी, कैलेंडर, पासा और गणितीय संक्रियाओं पर आधारित पूर्ण मॉक टेस्ट।',
                'meta_title_en' => 'SSC CGL Reasoning Mixed Mock Test Online Free | GyanPath',
                'meta_title_hi' => 'एसएससी सीजीएल रीजनिंग मिश्रित मॉक टेस्ट ऑनलाइन | ज्ञानपथ',
                'duration_minutes' => 25,
                'passing_score' => 9,
                'sort_order' => 4,
                'keys' => [
                    'cd_cat_dog',
                    'cd_shift_map',
                    'cd_chinese_morning',
                    'an_letter_gap',
                    'cl_cube',
                    'ns_n_plus_one',
                    'br_photo_uncle',
                    'dd_pythagoras',
                    'sy_pens_books',
                    'vd_india_up',
                    'rk_total_29',
                    'ck_angle_330',
                    'ca_leap_2000',
                    'dc_standard_2',
                    'mo_bodmas_11',
                    'ct_10',
                ],
            ],
        ];

        $this->seedQuizzes($subject->id, $quizzes, $questionMap);
    }

    /**
     * @param  array<string, int>  $tagIds
     */
    private function seedUttarPradeshGk(array $tagIds): void
    {
        $subject = Subject::query()->where('slug', 'uttar-pradesh-gk')->first();
        if (! $subject) {
            return;
        }

        $curriculum = [
            [
                'slug' => 'history-of-uttar-pradesh',
                'title_en' => 'History of Uttar Pradesh',
                'title_hi' => 'उत्तर प्रदेश का इतिहास',
                'description_en' => 'Prehistoric Belan Valley, Koldihwa rice evidence, Indus Valley site Alamgirpur, and 8 Mahajanapadas in UP.',
                'description_hi' => 'बेलन घाटी, कोल्डीहवा चावल साक्ष्य, आलमगीरपुर और उत्तर प्रदेश के 8 महाजनपद।',
                'topics' => [
                    [
                        'slug' => 'ancient-history-of-up',
                        'title_en' => 'Ancient History of UP',
                        'title_hi' => 'उत्तर प्रदेश का प्राचीन इतिहास',
                        'lesson_slug' => 'ancient-history-of-uttar-pradesh',
                        'lesson_title_en' => 'Ancient History of Uttar Pradesh: Belan Valley to Mahajanapadas',
                        'lesson_title_hi' => 'उत्तर प्रदेश का प्राचीन इतिहास: बेलन घाटी से महाजनपद तक',
                        'summary_en' => 'Key UPPSC & UP Police facts covering Belan Valley, Koldihwa, Alamgirpur, Sarnath, Kushinagar, and 8 of 16 Mahajanapadas.',
                        'summary_hi' => 'बेलन घाटी, कोल्डीहवा, आलमगीरपुर, सारनाथ, कुशीनगर और 16 में से 8 महाजनपदों के प्रमुख तथ्य।',
                        'meta_title_en' => 'Ancient History of Uttar Pradesh — UP GK Notes (EN/HI) | GyanPath',
                        'meta_title_hi' => 'उत्तर प्रदेश का प्राचीन इतिहास — यूपी जीके नोट्स | ज्ञानपथ',
                        'reading_time_minutes' => 10,
                        'tags' => ['up-gk', 'uppsc', 'upsssc-pet', 'up-police-constable', 'bilingual-notes'],
                        'content_en' => "1. Prehistoric & Indus Valley Sites in UP\n- Belan Valley (Prayagraj): Paleolithic, Mesolithic, and Neolithic settlements.\n- Koldihwa: Earliest known archaeological evidence of rice cultivation.\n- Alamgirpur (Meerut, Hindon River): Easternmost boundary of the Indus Valley Civilization.\n\n2. Eight Mahajanapadas in Present-Day Uttar Pradesh\nAccording to the Buddhist text Anguttara Nikaya, 8 of the 16 Mahajanapadas were in UP:\n- Kashi (Capital: Varanasi)\n- Kosala (Capital: Shravasti / Ayodhya)\n- Vatsa (Capital: Kaushambi)\n- Malla (Capital: Kushinagar / Pava)\n- Shurasena (Capital: Mathura)\n- Panchala (Capital: Ahichhatra / Kampilya)\n- Chedi (Capital: Shuktimati)\n- Kuru (Capital: Indraprastha)\n\n3. Important Buddhist Sites\nGautam Buddha delivered his first sermon at Sarnath (Varanasi) and attained Mahaparinirvana at Kushinagar.",
                        'content_hi' => "1. उत्तर प्रदेश के प्रागैतिहासिक और सिंधु घाटी स्थल\n- बेलन घाटी (प्रयागराज): पुरापाषाण, मध्यपाषाण और नवपाषाणकालीन साक्ष्य।\n- कोल्डीहवा: चावल की खेती के प्राचीनतम पुरातात्विक साक्ष्य।\n- आलमगीरपुर (मेरठ, हिंडन नदी): सिंधु घाटी सभ्यता की सबसे पूर्वी सीमा।\n\n2. उत्तर प्रदेश में 8 महाजनपद\nबौद्ध ग्रंथ अंगुत्तर निकाय के अनुसार 16 में से 8 महाजनपद वर्तमान यूपी में थे:\n- काशी (वाराणसी), कोशल (श्रावस्ती/अयोध्या), वत्स (कौशाम्बी), मल्ल (कुशीनगर), शूरसेन (मथुरा), पांचाल (अहिच्छत्र), चेदि (शुक्तिमती), कुरु (इंद्रप्रस्थ)।\n\n3. प्रमुख बौद्ध स्थल\nगौतम बुद्ध ने अपना प्रथम उपदेश सारनाथ (वाराणसी) में दिया और कुशीनगर में महापरिनिर्वाण प्राप्त किया।",
                        'questions' => [
                            [
                                'key' => 'up_vatsa_capital',
                                'difficulty' => 'easy',
                                'question_en' => 'Which city was the capital of the Vatsa Mahajanapada?',
                                'question_hi' => 'वत्स महाजनपद की राजधानी कौन-सी थी?',
                                'explanation_en' => 'Kaushambi (near Prayagraj) was the capital of the Vatsa Mahajanapada.',
                                'explanation_hi' => 'कौशाम्बी (प्रयागराज के निकट) वत्स महाजनपद की राजधानी थी।',
                                'options' => [
                                    ['en' => 'Shravasti', 'hi' => 'श्रावस्ती', 'correct' => false],
                                    ['en' => 'Kaushambi', 'hi' => 'कौशाम्बी', 'correct' => true],
                                    ['en' => 'Mathura', 'hi' => 'मथुरा', 'correct' => false],
                                    ['en' => 'Ahichhatra', 'hi' => 'अहिच्छत्र', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'geography-and-rivers-of-up',
                'title_en' => 'Geography & Rivers of Uttar Pradesh',
                'title_hi' => 'उत्तर प्रदेश का भूगोल और नदियां',
                'description_en' => 'Major river systems including Ganga, Yamuna, Gomti, Ghaghara, and Betwa, plus Triveni Sangam facts.',
                'description_hi' => 'गंगा, यमुना, गोमती, घाघरा और बेतवा सहित प्रमुख नदी तंत्र और त्रिवेणी संगम के तथ्य।',
                'topics' => [
                    [
                        'slug' => 'major-rivers-of-up',
                        'title_en' => 'Major Rivers & Sangam',
                        'title_hi' => 'प्रमुख नदियां और संगम',
                        'lesson_slug' => 'rivers-of-uttar-pradesh-ganga-yamuna-gomti',
                        'lesson_title_en' => 'Major Rivers of Uttar Pradesh: Ganga, Yamuna & Tributaries',
                        'lesson_title_hi' => 'उत्तर प्रदेश की प्रमुख नदियां: गंगा, यमुना और सहायक नदियां',
                        'summary_en' => 'Entry districts, cities on river banks, and confluence points frequently asked in UPSSSC PET and UP Police exams.',
                        'summary_hi' => 'यूपीएसएसएससी पीईटी और यूपी पुलिस में पूछे जाने वाले प्रवेश जिले, नदी किनारे बसे शहर और संगम स्थल।',
                        'meta_title_en' => 'Rivers of Uttar Pradesh — Ganga, Yamuna, Gomti Notes | GyanPath',
                        'meta_title_hi' => 'उत्तर प्रदेश की नदियां — गंगा, यमुना और गोमती नोट्स | ज्ञानपथ',
                        'reading_time_minutes' => 8,
                        'tags' => ['up-gk', 'uppsc', 'upsssc-pet', 'bilingual-notes'],
                        'content_en' => "1. Ganga River in UP\n- Enters UP through Bijnor district and exits via Ballia.\n- Major cities: Kanpur, Prayagraj, Varanasi, Mirzapur.\n\n2. Yamuna River in UP\n- Enters UP through Saharanpur district.\n- Major cities: Mathura, Agra, Etawah, Prayagraj.\n\n3. Gomti River\n- Originates from Fulhar Lake (Pilibhit) — plain-origin river.\n- Major cities: Lucknow, Sultanpur, Jaunpur.\n\n4. Triveni Sangam\nPrayagraj is situated at the confluence of the Ganga, Yamuna, and mythical Saraswati rivers.",
                        'content_hi' => "1. उत्तर प्रदेश में गंगा नदी\n- बिजनौर जिले से प्रवेश और बलिया से निकास।\n- प्रमुख शहर: कानपुर, प्रयागराज, वाराणसी, मिर्जापुर।\n\n2. उत्तर प्रदेश में यमुना नदी\n- सहारनपुर जिले से प्रवेश।\n- प्रमुख शहर: मथुरा, आगरा, इटावा, प्रयागराज।\n\n3. गोमती नदी\n- उद्गम: फुलहर झील (पीलीभीत)।\n- प्रमुख शहर: लखनऊ, सुल्तानपुर, जौनपुर।\n\n4. त्रिवेणी संगम\nप्रयागराज गंगा, यमुना और पौराणिक सरस्वती नदियों के संगम पर स्थित है।",
                        'questions' => [
                            [
                                'key' => 'up_sangam_city',
                                'difficulty' => 'easy',
                                'question_en' => 'Which city in Uttar Pradesh is situated at the Triveni Sangam of the Ganga, Yamuna, and Saraswati?',
                                'question_hi' => 'उत्तर प्रदेश का कौन-सा शहर गंगा, यमुना और सरस्वती के त्रिवेणी संगम पर स्थित है?',
                                'explanation_en' => 'Prayagraj is famous for the Triveni Sangam and the Kumbh/Maha Kumbh Mela.',
                                'explanation_hi' => 'प्रयागराज त्रिवेणी संगम और कुंभ/महाकुंभ मेले के लिए प्रसिद्ध है।',
                                'options' => [
                                    ['en' => 'Kanpur', 'hi' => 'कानपुर', 'correct' => false],
                                    ['en' => 'Varanasi', 'hi' => 'वाराणसी', 'correct' => false],
                                    ['en' => 'Prayagraj', 'hi' => 'प्रयागराज', 'correct' => true],
                                    ['en' => 'Ayodhya', 'hi' => 'अयोध्या', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $this->seedChaptersAndLessons($subject->id, $curriculum, $tagIds);
    }

    /**
     * @param  array<int, array<string, mixed>>  $chaptersData
     * @param  array<string, int>  $tagIds
     * @return array<string, int>
     */
    private function seedChaptersAndLessons(int $subjectId, array $chaptersData, array $tagIds): array
    {
        $questionMap = [];

        /** @var array<string, string> $canonicalChapterByTopic */
        $canonicalChapterByTopic = [
            'letter-shifting' => 'coding-decoding-letter-patterns',
            'number-coding' => 'coding-decoding-letter-patterns',
            'chinese-substitution-coding' => 'coding-decoding-letter-patterns',
            'word-analogy' => 'analogy-similarity',
            'classification-odd-one-out' => 'classification-odd-one-out',
            'number-series' => 'number-series',
            'family-tree-basics' => 'blood-relations',
            'direction-distance' => 'direction-sense-distance',
            'syllogism-rules' => 'syllogism',
            'logical-venn-diagrams' => 'logical-venn-diagrams',
            'statement-assumptions-arguments' => 'statement-and-assumptions',
            'order-and-ranking' => 'order-and-ranking',
            'seating-arrangement' => 'seating-arrangement',
            'clock-tricks' => 'clock',
            'calendar-odd-days' => 'calendar',
            'mirror-and-dice' => 'dice-and-cubes',
            'paper-folding-water-images' => 'mirror-and-water-images',
            'bodmas-symbol-substitution' => 'mathematical-operations-bodmas',
            'coded-inequalities-rules' => 'inequalities',
            'missing-number-matrix-puzzles' => 'missing-number-matrix',
            'counting-triangles-and-cubes' => 'counting-of-figures',
        ];

        $existingChapters = Chapter::query()
            ->where('subject_id', $subjectId)
            ->pluck('id', 'slug');

        foreach ($chaptersData as $chIndex => $chData) {
            $fallbackChapter = null;

            foreach ($chData['topics'] as $tIndex => $tData) {
                $canonicalSlug = $canonicalChapterByTopic[$tData['slug']] ?? null;
                $chapterId = $canonicalSlug ? $existingChapters->get($canonicalSlug) : null;

                if (! $chapterId) {
                    if (! $fallbackChapter) {
                        /** @var Chapter $fallbackChapter */
                        $fallbackChapter = $this->seedRecordSafely(
                            Chapter::class,
                            ['subject_id' => $subjectId, 'slug' => $chData['slug']],
                            [
                                'title_en' => $chData['title_en'],
                                'title_hi' => $chData['title_hi'],
                                'description_en' => $chData['description_en'],
                                'description_hi' => $chData['description_hi'],
                                'meta_title_en' => $chData['title_en'].' — Complete Notes | GyanPath',
                                'meta_title_hi' => $chData['title_hi'].' — संपूर्ण नोट्स | ज्ञानपथ',
                                'meta_description_en' => $chData['description_en'],
                                'meta_description_hi' => $chData['description_hi'],
                                'status' => ContentStatus::Published->value,
                                'sort_order' => $chIndex + 1,
                            ],
                            ['title_hi', 'description_en', 'description_hi', 'meta_title_en', 'meta_title_hi', 'meta_description_en', 'meta_description_hi'],
                        )['model'];
                    }

                    $chapterId = $fallbackChapter->id;
                }

                /** @var Topic $topic */
                $topic = $this->seedRecordSafely(
                    Topic::class,
                    ['chapter_id' => $chapterId, 'slug' => $tData['slug']],
                    [
                        'title_en' => $tData['title_en'],
                        'title_hi' => $tData['title_hi'],
                        'description_en' => $tData['summary_en'],
                        'description_hi' => $tData['summary_hi'],
                        'status' => ContentStatus::Published->value,
                        'sort_order' => $tIndex + 1,
                    ],
                    ['title_hi', 'description_en', 'description_hi'],
                )['model'];

                /** @var Lesson $lesson */
                $lesson = $this->seedRecordSafely(
                    Lesson::class,
                    ['slug' => $tData['lesson_slug']],
                    [
                        'topic_id' => $topic->id,
                        'content_type' => ContentType::Lesson->value,
                        'title_en' => $tData['lesson_title_en'],
                        'title_hi' => $tData['lesson_title_hi'],
                        'summary_en' => $tData['summary_en'],
                        'summary_hi' => $tData['summary_hi'],
                        'content_en' => $tData['content_en'],
                        'content_hi' => $tData['content_hi'],
                        'meta_title_en' => $tData['meta_title_en'] ?? ($tData['lesson_title_en'].' | GyanPath'),
                        'meta_title_hi' => $tData['meta_title_hi'] ?? ($tData['lesson_title_hi'].' | ज्ञानपथ'),
                        'meta_description_en' => $tData['summary_en'],
                        'meta_description_hi' => $tData['summary_hi'],
                        'reading_time_minutes' => $tData['reading_time_minutes'],
                        'status' => ContentStatus::Published->value,
                        'sort_order' => 1,
                        'published_at' => now(),
                    ],
                    ['title_hi', 'summary_en', 'summary_hi', 'content_en', 'content_hi', 'meta_title_en', 'meta_title_hi', 'meta_description_en', 'meta_description_hi'],
                )['model'];

                $lessonTagIds = collect($tData['tags'] ?? [])
                    ->map(fn (string $slug) => $tagIds[$slug] ?? null)
                    ->filter()
                    ->values()
                    ->all();

                if (! empty($lessonTagIds)) {
                    $lesson->tags()->syncWithoutDetaching($lessonTagIds);
                }

                foreach ($tData['questions'] ?? [] as $qData) {
                    $question = $this->upsertQuestion($subjectId, $chapterId, $topic->id, $qData);
                    $questionMap[$qData['key']] = $question->id;
                }
            }
        }

        return $questionMap;
    }

    /**
     * @param  array<int, array<string, mixed>>  $quizzes
     * @param  array<string, int>  $questionMap
     */
    private function seedQuizzes(int $subjectId, array $quizzes, array $questionMap): void
    {
        foreach ($quizzes as $quizData) {
            $ids = collect($quizData['keys'])
                ->map(fn (string $key) => $questionMap[$key] ?? null)
                ->filter()
                ->values();

            /** @var Quiz $quiz */
            $quiz = $this->seedRecordSafely(
                Quiz::class,
                ['slug' => $quizData['slug']],
                [
                    'subject_id' => $subjectId,
                    'chapter_id' => $quizData['chapter_id'],
                    'title_en' => $quizData['title_en'],
                    'title_hi' => $quizData['title_hi'],
                    'description_en' => $quizData['description_en'],
                    'description_hi' => $quizData['description_hi'],
                    'meta_title_en' => $quizData['meta_title_en'],
                    'meta_title_hi' => $quizData['meta_title_hi'],
                    'meta_description_en' => $quizData['description_en'],
                    'meta_description_hi' => $quizData['description_hi'],
                    'duration_minutes' => $quizData['duration_minutes'],
                    'total_marks' => $ids->count(),
                    'passing_score' => $quizData['passing_score'],
                    'is_shuffled' => false,
                    'status' => ContentStatus::Published->value,
                    'sort_order' => $quizData['sort_order'],
                    'published_at' => now(),
                ],
                ['title_hi', 'description_en', 'description_hi', 'meta_title_en', 'meta_title_hi', 'meta_description_en', 'meta_description_hi'],
            )['model'];

            $syncData = [];
            foreach ($ids as $index => $questionId) {
                $syncData[$questionId] = ['marks' => 1, 'sort_order' => $index + 1];
            }

            $quiz->questions()->syncWithoutDetaching($syncData);
        }
    }

    /**
     * @param  array<int, array{slug: string, name_en: string, name_hi: string}>  $items
     * @return array<string, int>
     */
    private function seedTags(array $items): array
    {
        $ids = [];

        foreach ($items as $item) {
            /** @var Tag $tag */
            $tag = $this->seedRecordSafely(
                Tag::class,
                ['slug' => $item['slug']],
                ['name_en' => $item['name_en'], 'name_hi' => $item['name_hi']],
                ['name_hi'],
            )['model'];
            $ids[$item['slug']] = $tag->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, mixed>  $qData
     */
    private function upsertQuestion(int $subjectId, int $chapterId, int $topicId, array $qData): Question
    {
        /** @var Question $question */
        $question = $this->seedRecordSafely(
            Question::class,
            ['topic_id' => $topicId, 'question_en' => $qData['question_en']],
            [
                'subject_id' => $subjectId,
                'chapter_id' => $chapterId,
                'difficulty' => $qData['difficulty'] ?? 'medium',
                'question_hi' => $qData['question_hi'],
                'explanation_en' => $qData['explanation_en'],
                'explanation_hi' => $qData['explanation_hi'],
                'status' => ContentStatus::Published->value,
            ],
            ['question_hi', 'explanation_en', 'explanation_hi'],
        )['model'];

        foreach ($qData['options'] as $index => $opt) {
            $this->seedRecordSafely(
                QuestionOption::class,
                ['question_id' => $question->id, 'sort_order' => $index + 1],
                [
                    'option_en' => $opt['en'],
                    'option_hi' => $opt['hi'],
                    'is_correct' => $opt['correct'],
                ],
                ['option_hi'],
            );
        }

        return $question;
    }

    /**
     * Complete SEO-rich bilingual Reasoning curriculum (8 chapters, 20 topics/lessons, 32 verified MCQs).
     *
     * @return array<int, array<string, mixed>>
     */
    private function reasoningCurriculum(): array
    {
        return [
            [
                'slug' => 'coding-decoding-letter-patterns',
                'title_en' => 'Coding-Decoding & Letter Patterns',
                'title_hi' => 'कोडिंग-डिकोडिंग और अक्षर पैटर्न',
                'description_en' => 'Alphabetical positions, EJOTY rule, opposite letter pairs, shift ciphers, number coding, and Chinese substitution coding for SSC & Railway exams.',
                'description_hi' => 'एसएससी और रेलवे परीक्षाओं के लिए वर्णमाला स्थान, EJOTY नियम, विपरीत जोड़े, शिफ्ट कोडिंग, संख्या कोडिंग और चाइनीज प्रतिस्थापन कोडिंग।',
                'topics' => [
                    [
                        'slug' => 'letter-shifting',
                        'title_en' => 'Letter Shifting & Alphabet Positions',
                        'title_hi' => 'अक्षर शिफ्टिंग और वर्णमाला स्थान',
                        'lesson_slug' => 'reasoning-letter-shifting-basics',
                        'lesson_title_en' => 'Letter Shifting & Opposite Letter Pairs (EJOTY Trick)',
                        'lesson_title_hi' => 'अक्षर शिफ्टिंग और विपरीत अक्षर जोड़े (EJOTY ट्रिक)',
                        'meta_title_en' => 'Letter Shifting & EJOTY Trick — Coding-Decoding Notes | GyanPath',
                        'meta_title_hi' => 'अक्षर शिफ्टिंग और EJOTY ट्रिक — कोडिंग-डिकोडिंग नोट्स | ज्ञानपथ',
                        'summary_en' => 'Master the EJOTY shortcut, forward/backward shifts, and opposite pairs (sum = 27) to solve letter-coding questions in SSC CGL, CHSL & RRB NTPC.',
                        'summary_hi' => 'EJOTY शॉर्टकट, आगे/पीछे की शिफ्ट और विपरीत जोड़ों (योग = 27) की मदद से अक्षर कोडिंग प्रश्न सेकंडों में हल करें।',
                        'reading_time_minutes' => 8,
                        'tags' => ['ssc-cgl', 'ssc-chsl', 'rrb-ntpc', 'up-police-constable', 'verbal-reasoning', 'short-tricks'],
                        'content_en' => "1. Memorize Alphabet Positions with EJOTY\nE = 5, J = 10, O = 15, T = 20, Y = 25\nEvery other letter is just 1 or 2 steps away (e.g., G = 7, M = 13, R = 18, W = 23).\n\n2. Reverse / Opposite Letter Pairs (Sum = 27)\nA ↔ Z (1+26), B ↔ Y (2+25), C ↔ X (3+24), D ↔ W (4+23), E ↔ V (5+22), F ↔ U (6+21), G ↔ T (7+20), H ↔ S (8+19), I ↔ R (9+18), J ↔ Q (10+17), K ↔ P (11+16), L ↔ O (12+15), M ↔ N (13+14).\n\n3. Common Shifting Patterns\n- Constant Forward Shift: CAT (+1 each) → DBU\n- Constant Backward Shift: DOG (-2 each) → BME\n- Alternating Shift: +1, -1, +2, -2\n- Reverse & Shift: Reverse the word first, then apply the shift.\n\n4. Solved Example\nIf PEN is coded as RGP, find MAP.\nP(16)+2 = R(18), E(5)+2 = G(7), N(14)+2 = P(16) → OCR.",
                        'content_hi' => "1. EJOTY नियम से वर्णमाला के स्थान याद करें\nE = 5, J = 10, O = 15, T = 20, Y = 25\n\n2. विपरीत अक्षर जोड़े (योग = 27)\nA ↔ Z, B ↔ Y, C ↔ X, D ↔ W, E ↔ V, F ↔ U, G ↔ T, H ↔ S, I ↔ R, J ↔ Q, K ↔ P, L ↔ O, M ↔ N।\n\n3. सामान्य शिफ्टिंग पैटर्न\n- समान आगे शिफ्ट: CAT (+1) → DBU\n- समान पीछे शिफ्ट: DOG (-2) → BME\n- एकांतर शिफ्ट: +1, -1, +2, -2\n\n4. उदाहरण: यदि PEN → RGP (+2), तो MAP (+2) → OCR।",
                        'questions' => [
                            [
                                'key' => 'cd_opposite_f',
                                'difficulty' => 'easy',
                                'question_en' => 'In the English alphabet, which letter is opposite to F (sum of positions = 27)?',
                                'question_hi' => 'अंग्रेजी वर्णमाला में अक्षर F के विपरीत कौन-सा अक्षर है (योग = 27)?',
                                'explanation_en' => 'F is the 6th letter. 27 − 6 = 21, and the 21st letter is U.',
                                'explanation_hi' => 'F छठा अक्षर है। 27 − 6 = 21, और 21वां अक्षर U है।',
                                'options' => [
                                    ['en' => 'T', 'hi' => 'T', 'correct' => false],
                                    ['en' => 'U', 'hi' => 'U', 'correct' => true],
                                    ['en' => 'V', 'hi' => 'V', 'correct' => false],
                                    ['en' => 'S', 'hi' => 'S', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'cd_shift_map',
                                'difficulty' => 'easy',
                                'question_en' => 'If PEN is coded as RGP, how is MAP coded in the same language?',
                                'question_hi' => 'यदि किसी कूट भाषा में PEN को RGP लिखा जाता है, तो MAP को कैसे लिखा जाएगा?',
                                'explanation_en' => 'Each letter is shifted forward by +2: M+2=O, A+2=C, P+2=R → OCR.',
                                'explanation_hi' => 'प्रत्येक अक्षर में +2 की शिफ्ट है: M+2=O, A+2=C, P+2=R → OCR।',
                                'options' => [
                                    ['en' => 'NBQ', 'hi' => 'NBQ', 'correct' => false],
                                    ['en' => 'OCR', 'hi' => 'OCR', 'correct' => true],
                                    ['en' => 'OBR', 'hi' => 'OBR', 'correct' => false],
                                    ['en' => 'PDS', 'hi' => 'PDS', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'number-coding',
                        'title_en' => 'Number & Direct Substitution Coding',
                        'title_hi' => 'संख्या और प्रत्यक्ष प्रतिस्थापन कोडिंग',
                        'lesson_slug' => 'reasoning-number-coding-rules',
                        'lesson_title_en' => 'Number Coding Rules & Place-Value Sums',
                        'lesson_title_hi' => 'संख्या कोडिंग नियम और स्थान-मान योग',
                        'meta_title_en' => 'Number Coding Short Tricks & Questions (SSC/RRB) | GyanPath',
                        'meta_title_hi' => 'संख्या कोडिंग शॉर्ट ट्रिक्स और प्रश्न | ज्ञानपथ',
                        'summary_en' => 'Learn direct letter-to-number conversion, position sums, reverse values, and word substitution patterns.',
                        'summary_hi' => 'अक्षर से संख्या रूपांतरण, स्थान योग, विपरीत मान और शब्द प्रतिस्थापन पैटर्न सीखें।',
                        'reading_time_minutes' => 7,
                        'tags' => ['ssc-cgl', 'ssc-mts', 'rrb-group-d', 'verbal-reasoning', 'bilingual-notes'],
                        'content_en' => "1. Direct Place-Value Concatenation: CAT → C(3), A(1), T(20) → 3120.\n2. Sum of Place Values: BAT = 2 + 1 + 20 = 23.\n3. Reverse Value Sum: Replace each letter by (27 − position).\n4. Substitution Coding: First find the real answer, then return what it is called in the question.",
                        'content_hi' => "1. प्रत्यक्ष स्थान-मान कोडिंग: CAT → C(3), A(1), T(20) → 3120।\n2. स्थान-मानों का योग: BAT = 2 + 1 + 20 = 23।\n3. विपरीत मान योग: (27 − क्रम) का प्रयोग करें।\n4. प्रतिस्थापन कोडिंग: पहले वास्तविक उत्तर सोचें, फिर उसका दिया गया नया नाम चुनें।",
                        'questions' => [
                            [
                                'key' => 'cd_cat_dog',
                                'difficulty' => 'easy',
                                'question_en' => 'If CAT is coded as 3120, what is the code for DOG?',
                                'question_hi' => 'यदि CAT को 3120 लिखा जाता है, तो DOG का कोड क्या होगा?',
                                'explanation_en' => 'Each letter is replaced by its alphabetical position: D=4, O=15, G=7 → 4157.',
                                'explanation_hi' => 'प्रत्येक अक्षर को उसके वर्णमाला क्रम से बदला गया है: D=4, O=15, G=7 → 4157।',
                                'options' => [
                                    ['en' => '4157', 'hi' => '4157', 'correct' => true],
                                    ['en' => '4167', 'hi' => '4167', 'correct' => false],
                                    ['en' => '3157', 'hi' => '3157', 'correct' => false],
                                    ['en' => '4158', 'hi' => '4158', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'cd_sum_bat',
                                'difficulty' => 'easy',
                                'question_en' => 'If BAT = 23, what is the value of CAT using the same rule?',
                                'question_hi' => 'यदि BAT = 23 है, तो उसी नियम से CAT का मान क्या होगा?',
                                'explanation_en' => 'BAT = 2 + 1 + 20 = 23. Therefore CAT = 3 + 1 + 20 = 24.',
                                'explanation_hi' => 'BAT = 2 + 1 + 20 = 23। अतः CAT = 3 + 1 + 20 = 24।',
                                'options' => [
                                    ['en' => '22', 'hi' => '22', 'correct' => false],
                                    ['en' => '24', 'hi' => '24', 'correct' => true],
                                    ['en' => '25', 'hi' => '25', 'correct' => false],
                                    ['en' => '26', 'hi' => '26', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'chinese-substitution-coding',
                        'title_en' => 'Message / Chinese Coding',
                        'title_hi' => 'संदेश / चाइनीज कोडिंग',
                        'lesson_slug' => 'reasoning-chinese-message-coding-tricks',
                        'lesson_title_en' => 'Chinese (Message) Coding Tricks for Banking & SSC',
                        'lesson_title_hi' => 'बैंकिंग और एसएससी के लिए चाइनीज (संदेश) कोडिंग ट्रिक्स',
                        'meta_title_en' => 'Chinese Coding Reasoning Tricks (IBPS PO & SSC) | GyanPath',
                        'meta_title_hi' => 'चाइनीज कोडिंग रीजनिंग ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Find common words and common codes across multiple sentences to eliminate candidates quickly.',
                        'summary_hi' => 'वाक्यों में सामान्य शब्दों और सामान्य कोड का मिलान कर सही उत्तर तुरंत निकालें।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ibps-po', 'ssc-cgl', 'verbal-reasoning', 'short-tricks'],
                        'content_en' => "In Message (Chinese) Coding, compare two sentences at a time:\n- Example: 'good morning' = '5 2' and 'good night' = '5 9'\n- Common word: 'good' ↔ Common code: '5'\n- Remaining word in sentence 1: 'morning' = '2'\n- Remaining word in sentence 2: 'night' = '9'",
                        'content_hi' => "संदेश (चाइनीज) कोडिंग में एक बार में दो वाक्यों की तुलना करें:\n- उदाहरण: 'good morning' = '5 2' और 'good night' = '5 9'\n- सामान्य शब्द: 'good' ↔ सामान्य कोड: '5'\n- अतः 'morning' = '2' और 'night' = '9'।",
                        'questions' => [
                            [
                                'key' => 'cd_chinese_morning',
                                'difficulty' => 'easy',
                                'question_en' => 'If "good morning" is coded as "5 2" and "good night" is coded as "5 9", what is the code for "morning"?',
                                'question_hi' => 'यदि "good morning" को "5 2" और "good night" को "5 9" लिखा जाता है, तो "morning" का कोड क्या है?',
                                'explanation_en' => '"good" is common in both sentences and "5" is common in both codes. Therefore "morning" = 2.',
                                'explanation_hi' => 'दोनों में "good" और "5" उभयनिष्ठ हैं, अतः "morning" का कोड 2 है।',
                                'options' => [
                                    ['en' => '5', 'hi' => '5', 'correct' => false],
                                    ['en' => '2', 'hi' => '2', 'correct' => true],
                                    ['en' => '9', 'hi' => '9', 'correct' => false],
                                    ['en' => 'Cannot be determined', 'hi' => 'निर्धारित नहीं किया जा सकता', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'analogy-classification-series',
                'title_en' => 'Analogy, Classification & Number Series',
                'title_hi' => 'सादृश्यता, वर्गीकरण और संख्या श्रृंखला',
                'description_en' => 'Word relationships, letter gaps, odd-one-out priority rules, prime/square/cube checks, and missing number series patterns.',
                'description_hi' => 'शब्द संबंध, अक्षर अंतर, विषम छांटने के नियम, अभाज्य/वर्ग/घन जांच और लुप्त संख्या श्रृंखला पैटर्न।',
                'topics' => [
                    [
                        'slug' => 'word-analogy',
                        'title_en' => 'Word & Letter Analogy',
                        'title_hi' => 'शब्द और अक्षर सादृश्यता',
                        'lesson_slug' => 'reasoning-word-analogy-guide',
                        'lesson_title_en' => 'Word & Letter Analogy Relationships Guide',
                        'lesson_title_hi' => 'शब्द और अक्षर सादृश्यता के प्रमुख संबंध',
                        'meta_title_en' => 'Word & Letter Analogy Notes for SSC & Railway | GyanPath',
                        'meta_title_hi' => 'शब्द और अक्षर सादृश्यता नोट्स | ज्ञानपथ',
                        'summary_en' => 'Identify worker-workplace, country-capital, unit-quantity, synonym/antonym, and letter-gap analogies quickly.',
                        'summary_hi' => 'कार्यकर्ता-कार्यस्थल, देश-राजधानी, मात्रक-राशि और अक्षर-अंतर सादृश्यता को तेजी से पहचानें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'ssc-chsl', 'rrb-ntpc', 'verbal-reasoning'],
                        'content_en' => "High-Frequency Relationships:\n- Worker : Workplace → Doctor : Hospital :: Teacher : School\n- Tool : Action → Knife : Cut :: Pen : Write\n- Quantity : Unit → Current : Ampere :: Pressure : Pascal\n- Country : Capital → India : New Delhi :: Japan : Tokyo\n\nLetter Analogy Example:\nBDF : HJL :: CEG : ? → (+6 each letter) → IKM.",
                        'content_hi' => "प्रमुख संबंध:\n- कार्यकर्ता : कार्यस्थल → डॉक्टर : अस्पताल :: शिक्षक : विद्यालय\n- उपकरण : कार्य → चाकू : काटना :: कलम : लिखना\n- राशि : मात्रक → विद्युत धारा : एम्पियर :: दाब : पास्कल\n\nअक्षर सादृश्यता: BDF : HJL :: CEG : ? → (+6) → IKM।",
                        'questions' => [
                            [
                                'key' => 'an_doctor',
                                'difficulty' => 'easy',
                                'question_en' => 'Select the related word: Doctor : Hospital :: Teacher : ?',
                                'question_hi' => 'संबंधित शब्द चुनिए: डॉक्टर : अस्पताल :: शिक्षक : ?',
                                'explanation_en' => 'A Doctor works in a Hospital; similarly, a Teacher works in a School.',
                                'explanation_hi' => 'डॉक्टर अस्पताल में काम करता है; इसी प्रकार शिक्षक विद्यालय में कार्य करता है।',
                                'options' => [
                                    ['en' => 'Book', 'hi' => 'पुस्तक', 'correct' => false],
                                    ['en' => 'School', 'hi' => 'विद्यालय', 'correct' => true],
                                    ['en' => 'Pen', 'hi' => 'कलम', 'correct' => false],
                                    ['en' => 'Exam', 'hi' => 'परीक्षा', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'an_letter_gap',
                                'difficulty' => 'medium',
                                'question_en' => 'Complete the analogy: BDF : HJL :: CEG : ?',
                                'question_hi' => 'सादृश्यता पूर्ण कीजिए: BDF : HJL :: CEG : ?',
                                'explanation_en' => 'Each letter increases by +6: C+6=I, E+6=K, G+6=M → IKM.',
                                'explanation_hi' => 'प्रत्येक अक्षर में +6 की वृद्धि है: C+6=I, E+6=K, G+6=M → IKM।',
                                'options' => [
                                    ['en' => 'IJL', 'hi' => 'IJL', 'correct' => false],
                                    ['en' => 'IKM', 'hi' => 'IKM', 'correct' => true],
                                    ['en' => 'ILN', 'hi' => 'ILN', 'correct' => false],
                                    ['en' => 'HKN', 'hi' => 'HKN', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'classification-odd-one-out',
                        'title_en' => 'Odd One Out (Classification)',
                        'title_hi' => 'विषम छांटना (वर्गीकरण)',
                        'lesson_slug' => 'reasoning-classification-odd-one-out',
                        'lesson_title_en' => 'Classification & Odd-One-Out Priority Rules',
                        'lesson_title_hi' => 'वर्गीकरण और विषम चुनने के प्राथमिकता नियम',
                        'meta_title_en' => 'Odd One Out (Classification) Rules & MCQs | GyanPath',
                        'meta_title_hi' => 'विषम छांटना (वर्गीकरण) नियम और प्रश्न | ज्ञानपथ',
                        'summary_en' => 'Apply prime, cube/square, divisibility, and digit-sum checks in priority order.',
                        'summary_hi' => 'अभाज्य, घन/वर्ग, विभाज्यता और अंक-योग की प्राथमिकता से विषम विकल्प चुनें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-mts', 'rrb-group-d', 'verbal-reasoning', 'short-tricks'],
                        'content_en' => "Priority Order for Number Classification:\n1. Prime vs Composite numbers\n2. Perfect Squares & Cubes\n3. Divisibility rules (3, 7, 9, 11)\n4. Digit sum\n5. Even vs Odd (check last)",
                        'content_hi' => "संख्या वर्गीकरण प्राथमिकता क्रम:\n1. अभाज्य बनाम भाज्य\n2. पूर्ण वर्ग और पूर्ण घन\n3. विभाज्यता नियम\n4. अंकों का योग\n5. सम बनाम विषम (अंत में जांचें)।",
                        'questions' => [
                            [
                                'key' => 'cl_cube',
                                'difficulty' => 'easy',
                                'question_en' => 'Find the odd number out: 27, 64, 125, 144',
                                'question_hi' => 'विषम संख्या चुनिए: 27, 64, 125, 144',
                                'explanation_en' => '27 (3³), 64 (4³), and 125 (5³) are perfect cubes; 144 (12²) is only a square.',
                                'explanation_hi' => '27, 64 और 125 पूर्ण घन हैं; 144 केवल पूर्ण वर्ग है।',
                                'options' => [
                                    ['en' => '27', 'hi' => '27', 'correct' => false],
                                    ['en' => '64', 'hi' => '64', 'correct' => false],
                                    ['en' => '125', 'hi' => '125', 'correct' => false],
                                    ['en' => '144', 'hi' => '144', 'correct' => true],
                                ],
                            ],
                            [
                                'key' => 'cl_prime',
                                'difficulty' => 'easy',
                                'question_en' => 'Find the odd number out: 11, 13, 17, 21',
                                'question_hi' => 'विषम संख्या चुनिए: 11, 13, 17, 21',
                                'explanation_en' => '11, 13, and 17 are prime numbers; 21 (3×7) is composite.',
                                'explanation_hi' => '11, 13 और 17 अभाज्य संख्याएं हैं; 21 भाज्य है।',
                                'options' => [
                                    ['en' => '11', 'hi' => '11', 'correct' => false],
                                    ['en' => '13', 'hi' => '13', 'correct' => false],
                                    ['en' => '17', 'hi' => '17', 'correct' => false],
                                    ['en' => '21', 'hi' => '21', 'correct' => true],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'number-series',
                        'title_en' => 'Number & Missing Term Series',
                        'title_hi' => 'संख्या और लुप्त पद श्रृंखला',
                        'lesson_slug' => 'reasoning-number-series-patterns',
                        'lesson_title_en' => 'Number Series Patterns & Difference Shortcuts',
                        'lesson_title_hi' => 'संख्या श्रृंखला पैटर्न और अंतर शॉर्टकट',
                        'meta_title_en' => 'Number Series Tricks for SSC, Banking & RRB | GyanPath',
                        'meta_title_hi' => 'संख्या श्रृंखला ट्रिक्स और अभ्यास प्रश्न | ज्ञानपथ',
                        'summary_en' => 'Recognize AP differences, GP ratios, squares/cubes, and alternating wave patterns.',
                        'summary_hi' => 'अंतर, गुणोत्तर अनुपात, वर्ग/घन और एकांतर श्रृंखला पैटर्न तुरंत पहचानें।',
                        'reading_time_minutes' => 9,
                        'tags' => ['ssc-cgl', 'ibps-po', 'rrb-ntpc', 'verbal-reasoning', 'short-tricks'],
                        'content_en' => "- Slow growth → Check differences (2, 6, 12, 20, 30, ? → +4,+6,+8,+10,+12 → 42).\n- Fast growth → Check multiplication (3, 9, 27, 81, ? → ×3 → 243).\n- Wave pattern → Split odd and even positions.\n- Memorize squares 1–30 and cubes 1–15.",
                        'content_hi' => "- धीमी वृद्धि → अंतर निकालें (2, 6, 12, 20, 30, ? → 42)।\n- तेज वृद्धि → गुणा पैटर्न जांचें (3, 9, 27, 81, ? → 243)।\n- उतार-चढ़ाव → दो एकांतर श्रृंखलाएं अलग करें।\n- 1–30 के वर्ग और 1–15 के घन याद रखें।",
                        'questions' => [
                            [
                                'key' => 'ns_n_plus_one',
                                'difficulty' => 'easy',
                                'question_en' => 'Find the missing number: 2, 6, 12, 20, 30, ?',
                                'question_hi' => 'लुप्त संख्या ज्ञात कीजिए: 2, 6, 12, 20, 30, ?',
                                'explanation_en' => 'Differences increase by 2: +4, +6, +8, +10, +12. So 30 + 12 = 42.',
                                'explanation_hi' => 'अंतर 2 से बढ़ रहा है: +4, +6, +8, +10, +12। अतः 30 + 12 = 42।',
                                'options' => [
                                    ['en' => '40', 'hi' => '40', 'correct' => false],
                                    ['en' => '42', 'hi' => '42', 'correct' => true],
                                    ['en' => '44', 'hi' => '44', 'correct' => false],
                                    ['en' => '48', 'hi' => '48', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'ns_gp_3',
                                'difficulty' => 'easy',
                                'question_en' => 'What comes next in the series: 3, 9, 27, 81, ?',
                                'question_hi' => 'श्रृंखला में अगला पद क्या होगा: 3, 9, 27, 81, ?',
                                'explanation_en' => 'Each term is multiplied by 3: 81 × 3 = 243.',
                                'explanation_hi' => 'प्रत्येक पद ×3 है: 81 × 3 = 243।',
                                'options' => [
                                    ['en' => '162', 'hi' => '162', 'correct' => false],
                                    ['en' => '216', 'hi' => '216', 'correct' => false],
                                    ['en' => '243', 'hi' => '243', 'correct' => true],
                                    ['en' => '270', 'hi' => '270', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'blood-relations-direction-sense',
                'title_en' => 'Blood Relations & Direction Sense',
                'title_hi' => 'रक्त संबंध और दिशा ज्ञान',
                'description_en' => 'Family tree diagrams, pointing-to-photo questions, turns, shadow directions, and Pythagoras shortest distance problems.',
                'description_hi' => 'पारिवारिक वृक्ष आरेख, चित्र संकेत प्रश्न, मोड़, छाया दिशा और पाइथागोरस न्यूनतम दूरी प्रश्न।',
                'topics' => [
                    [
                        'slug' => 'family-tree-basics',
                        'title_en' => 'Family Tree Basics',
                        'title_hi' => 'पारिवारिक वृक्ष मूल बातें',
                        'lesson_slug' => 'reasoning-blood-relations-family-tree',
                        'lesson_title_en' => 'Blood Relations & Family Tree Diagram Method',
                        'lesson_title_hi' => 'रक्त संबंध और पारिवारिक वृक्ष आरेख विधि',
                        'meta_title_en' => 'Blood Relations Reasoning Tricks & Examples | GyanPath',
                        'meta_title_hi' => 'रक्त संबंध रीजनिंग ट्रिक्स और उदाहरण | ज्ञानपथ',
                        'summary_en' => 'Draw clean generation trees using standard gender and marriage symbols without guessing genders from names.',
                        'summary_hi' => 'मानक लिंग और संबंध प्रतीकों के साथ साफ पीढ़ी-आरेख बनाना सीखें।',
                        'reading_time_minutes' => 8,
                        'tags' => ['ssc-cgl', 'ibps-po', 'up-police-constable', 'verbal-reasoning'],
                        'content_en' => "Symbols: Male (+), Female (-), Couple (═), Siblings (—), Parent→Child (↓).\nGolden Rule: Never assume gender from a name alone.\nFor pointing questions, always begin decoding from the word 'MY'.",
                        'content_hi' => "प्रतीक: पुरुष (+), महिला (-), दंपती (═), भाई-बहन (—), माता-पिता→संतान (↓)।\nनाम से कभी भी लिंग का अनुमान न लगाएं। संकेत वाले प्रश्नों में हमेशा 'मेरे/मेरी' से शुरुआत करें।",
                        'questions' => [
                            [
                                'key' => 'br_photo_uncle',
                                'difficulty' => 'medium',
                                'question_en' => 'Pointing to a man, Riya says, "He is the only son of my mother\'s father." How is that man related to Riya?',
                                'question_hi' => 'एक व्यक्ति की ओर इशारा करते हुए रिया ने कहा, "वह मेरी माँ के पिता का इकलौता पुत्र है।" वह व्यक्ति रिया से कैसे संबंधित है?',
                                'explanation_en' => 'Riya\'s mother\'s father is her maternal grandfather; his only son is her Maternal Uncle.',
                                'explanation_hi' => 'रिया की माँ के पिता नाना हैं और उनका इकलौता पुत्र मामा (Maternal Uncle) है।',
                                'options' => [
                                    ['en' => 'Father', 'hi' => 'पिता', 'correct' => false],
                                    ['en' => 'Maternal Uncle', 'hi' => 'मामा', 'correct' => true],
                                    ['en' => 'Brother', 'hi' => 'भाई', 'correct' => false],
                                    ['en' => 'Grandfather', 'hi' => 'दादा/नाना', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'br_father',
                                'difficulty' => 'easy',
                                'question_en' => 'A is the father of B, and B is the sister of C. How is A related to C?',
                                'question_hi' => 'A, B का पिता है और B, C की बहन है। A का C से क्या संबंध है?',
                                'explanation_en' => 'Since B and C are siblings and A is B\'s father, A is also C\'s father.',
                                'explanation_hi' => 'B और C भाई-बहन हैं, अतः A, C के भी पिता हैं।',
                                'options' => [
                                    ['en' => 'Father', 'hi' => 'पिता', 'correct' => true],
                                    ['en' => 'Uncle', 'hi' => 'चाचा', 'correct' => false],
                                    ['en' => 'Brother', 'hi' => 'भाई', 'correct' => false],
                                    ['en' => 'Cannot be determined', 'hi' => 'निर्धारित नहीं किया जा सकता', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'direction-distance',
                        'title_en' => 'Direction, Turns & Shortest Distance',
                        'title_hi' => 'दिशा, मोड़ और न्यूनतम दूरी',
                        'lesson_slug' => 'reasoning-direction-and-distance',
                        'lesson_title_en' => 'Direction Sense, Shadow Rules & Pythagoras Triplets',
                        'lesson_title_hi' => 'दिशा ज्ञान, छाया नियम और पाइथागोरस त्रिक',
                        'meta_title_en' => 'Direction & Distance Reasoning Tricks (SSC/RRB) | GyanPath',
                        'meta_title_hi' => 'दिशा और दूरी रीजनिंग ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Master right/left 90° turns, Pythagoras triplets (3-4-5, 5-12-13), and sunrise/sunset shadows.',
                        'summary_hi' => 'दाएं/बाएं 90° मोड़, पाइथागोरस त्रिक और सूर्योदय/सूर्यास्त छाया नियम सीखें।',
                        'reading_time_minutes' => 7,
                        'tags' => ['ssc-cgl', 'rrb-ntpc', 'up-police-constable', 'short-tricks'],
                        'content_en' => "Right turn = 90° Clockwise. Left turn = 90° Anti-clockwise.\nPythagoras Triplets: (3,4,5), (5,12,13), (8,15,17), (7,24,25).\nSunrise: Shadow falls West. Sunset: Shadow falls East.",
                        'content_hi' => "दायां मोड़ = 90° दक्षिणावर्त। बायां मोड़ = 90° वामावर्त।\nत्रिक: (3,4,5), (5,12,13), (8,15,17)।\nसूर्योदय पर छाया पश्चिम में और सूर्यास्त पर पूर्व में पड़ती है।",
                        'questions' => [
                            [
                                'key' => 'dd_pythagoras',
                                'difficulty' => 'easy',
                                'question_en' => 'A person walks 3 km North and then turns right and walks 4 km. What is the shortest distance from the starting point?',
                                'question_hi' => 'एक व्यक्ति 3 किमी उत्तर दिशा में चलता है और फिर दाएं मुड़कर 4 किमी चलता है। प्रारंभिक बिंदु से न्यूनतम दूरी क्या है?',
                                'explanation_en' => '√(3² + 4²) = √25 = 5 km.',
                                'explanation_hi' => '√(3² + 4²) = √25 = 5 किमी।',
                                'options' => [
                                    ['en' => '5 km', 'hi' => '5 किमी', 'correct' => true],
                                    ['en' => '6 km', 'hi' => '6 किमी', 'correct' => false],
                                    ['en' => '7 km', 'hi' => '7 किमी', 'correct' => false],
                                    ['en' => '4.5 km', 'hi' => '4.5 किमी', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'dd_turns',
                                'difficulty' => 'easy',
                                'question_en' => 'You are facing East. Turn 90° clockwise, then turn 180°. Which direction are you facing now?',
                                'question_hi' => 'आपका मुख पूर्व की ओर है। 90° दक्षिणावर्त मुड़ें और फिर 180° मुड़ें। अब आपका मुख किस दिशा में है?',
                                'explanation_en' => 'East + 90° clockwise = South. South turned 180° = North.',
                                'explanation_hi' => 'पूर्व + 90° दक्षिणावर्त = दक्षिण; 180° मुड़ने पर उत्तर।',
                                'options' => [
                                    ['en' => 'West', 'hi' => 'पश्चिम', 'correct' => false],
                                    ['en' => 'South', 'hi' => 'दक्षिण', 'correct' => false],
                                    ['en' => 'North', 'hi' => 'उत्तर', 'correct' => true],
                                    ['en' => 'East', 'hi' => 'पूर्व', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'syllogism-venn-diagrams',
                'title_en' => 'Syllogism, Venn Diagrams & Logical Reasoning',
                'title_hi' => 'न्याय निगमन, वेन आरेख और तार्किक रीजनिंग',
                'description_en' => 'All, Some, No, and Some Not deductions, logical Venn diagrams, and statement-assumption evaluation.',
                'description_hi' => 'सभी, कुछ, कोई नहीं निष्कर्ष, तार्किक वेन आरेख और कथन-पूर्वधारणा विश्लेषण।',
                'topics' => [
                    [
                        'slug' => 'syllogism-rules',
                        'title_en' => 'Syllogism Rules',
                        'title_hi' => 'न्याय निगमन के नियम',
                        'lesson_slug' => 'reasoning-syllogism-venn-basics',
                        'lesson_title_en' => 'Syllogism: All, Some, No & Definite Conclusions',
                        'lesson_title_hi' => 'न्याय निगमन: सभी, कुछ, कोई नहीं और निश्चित निष्कर्ष',
                        'meta_title_en' => 'Syllogism Reasoning Rules & Venn Method | GyanPath',
                        'meta_title_hi' => 'न्याय निगमन रीजनिंग नियम और वेन विधि | ज्ञानपथ',
                        'summary_en' => 'Test definite conclusions reliably using minimal-overlap Venn diagrams.',
                        'summary_hi' => 'न्यूनतम ओवरलैप वाले वेन आरेखों से निश्चित निष्कर्षों की सटीक जांच करें।',
                        'reading_time_minutes' => 9,
                        'tags' => ['ssc-cgl', 'ibps-po', 'logical-reasoning', 'previous-year-questions'],
                        'content_en' => "Treat every statement as 100% TRUE.\n- All A are B → 'Some B are A' is definitely TRUE.\n- Some A are B → 'Some B are A' is definitely TRUE.\n- No A is B → 'No B is A' is definitely TRUE.\nA definite conclusion holds true in EVERY valid Venn diagram.",
                        'content_hi' => "प्रत्येक कथन को 100% सत्य मानें।\n- सभी A, B हैं → 'कुछ B, A हैं' सत्य है।\n- कुछ A, B हैं → 'कुछ B, A हैं' सत्य है।\n- कोई A, B नहीं है → 'कोई B, A नहीं है' सत्य है।",
                        'questions' => [
                            [
                                'key' => 'sy_pens_books',
                                'difficulty' => 'medium',
                                'question_en' => 'Statements: All pens are books. Some books are pencils. Conclusions: I. Some pencils are books. II. All pens are pencils.',
                                'question_hi' => 'कथन: सभी कलम किताबें हैं। कुछ किताबें पेंसिल हैं। निष्कर्ष: I. कुछ पेंसिल किताबें हैं। II. सभी कलम पेंसिल हैं।',
                                'explanation_en' => 'Conclusion I is the direct converse of "Some books are pencils"; Conclusion II has no definite link.',
                                'explanation_hi' => 'निष्कर्ष I सीधा प्रतिलोम है; निष्कर्ष II का कोई निश्चित संबंध नहीं है।',
                                'options' => [
                                    ['en' => 'Only Conclusion I follows', 'hi' => 'केवल निष्कर्ष I अनुसरण करता है', 'correct' => true],
                                    ['en' => 'Only Conclusion II follows', 'hi' => 'केवल निष्कर्ष II अनुसरण करता है', 'correct' => false],
                                    ['en' => 'Both follow', 'hi' => 'दोनों अनुसरण करते हैं', 'correct' => false],
                                    ['en' => 'Neither follows', 'hi' => 'कोई भी अनुसरण नहीं करता', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'sy_dogs_cats',
                                'difficulty' => 'medium',
                                'question_en' => 'Statements: No dog is a cat. All cats are animals. Which conclusion definitely follows?',
                                'question_hi' => 'कथन: कोई कुत्ता बिल्ली नहीं है। सभी बिल्लियाँ जानवर हैं। कौन-सा निष्कर्ष निश्चित रूप से सत्य है?',
                                'explanation_en' => 'The animals that are cats cannot be dogs, so some animals are definitely not dogs.',
                                'explanation_hi' => 'जो जानवर बिल्लियाँ हैं वे कुत्ते नहीं हो सकते, अतः कुछ जानवर कुत्ते नहीं हैं।',
                                'options' => [
                                    ['en' => 'All animals are cats', 'hi' => 'सभी जानवर बिल्लियाँ हैं', 'correct' => false],
                                    ['en' => 'Some animals are not dogs', 'hi' => 'कुछ जानवर कुत्ते नहीं हैं', 'correct' => true],
                                    ['en' => 'All dogs are animals', 'hi' => 'सभी कुत्ते जानवर हैं', 'correct' => false],
                                    ['en' => 'No animal is a dog', 'hi' => 'कोई जानवर कुत्ता नहीं है', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'logical-venn-diagrams',
                        'title_en' => 'Logical Venn Diagrams',
                        'title_hi' => 'तार्किक वेन आरेख',
                        'lesson_slug' => 'reasoning-logical-venn-diagrams',
                        'lesson_title_en' => 'Logical Venn Diagrams — Set Relationships',
                        'lesson_title_hi' => 'तार्किक वेन आरेख — समुच्चय संबंध',
                        'meta_title_en' => 'Logical Venn Diagram Reasoning Examples | GyanPath',
                        'meta_title_hi' => 'तार्किक वेन आरेख उदाहरण और प्रश्न | ज्ञानपथ',
                        'summary_en' => 'Classify groups into concentric inclusion, partial overlap, or disjoint circles.',
                        'summary_hi' => 'शब्दों को संकेंद्री समावेशन, आंशिक ओवरलैप या अलग वृत्तों में पहचानें।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ssc-cgl', 'rrb-ntpc', 'up-police-constable', 'logical-reasoning'],
                        'content_en' => "1. Concentric circles (A ⊂ B ⊂ C) → Lucknow, UP, India.\n2. Disjoint circles → Dog, Cat, Cow.\n3. Partial overlap → Students, Athletes, Singers.",
                        'content_hi' => "1. संकेंद्री वृत्त → लखनऊ, यूपी, भारत।\n2. अलग वृत्त → कुत्ता, बिल्ली, गाय।\n3. आंशिक ओवरलैप → छात्र, खिलाड़ी, गायक।",
                        'questions' => [
                            [
                                'key' => 'vd_india_up',
                                'difficulty' => 'easy',
                                'question_en' => 'Which Venn diagram best represents India, Uttar Pradesh, and Lucknow?',
                                'question_hi' => 'भारत, उत्तर प्रदेश और लखनऊ को कौन-सा वेन आरेख सबसे अच्छा दर्शाता है?',
                                'explanation_en' => 'Lucknow ⊂ Uttar Pradesh ⊂ India → three concentric circles.',
                                'explanation_hi' => 'लखनऊ ⊂ उत्तर प्रदेश ⊂ भारत → तीन संकेंद्री वृत्त।',
                                'options' => [
                                    ['en' => 'Three concentric circles', 'hi' => 'तीन संकेंद्री वृत्त', 'correct' => true],
                                    ['en' => 'Three disjoint circles', 'hi' => 'तीन अलग-अलग वृत्त', 'correct' => false],
                                    ['en' => 'Three overlapping circles', 'hi' => 'तीन ओवरलैप वृत्त', 'correct' => false],
                                    ['en' => 'Two separate circles inside one', 'hi' => 'एक वृत्त में दो अलग वृत्त', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'statement-assumptions-arguments',
                        'title_en' => 'Statement & Assumptions',
                        'title_hi' => 'कथन और पूर्वधारणाएं',
                        'lesson_slug' => 'reasoning-statement-and-assumptions',
                        'lesson_title_en' => 'Statement & Assumptions Rules for Banking & UP Police',
                        'lesson_title_hi' => 'बैंकिंग और यूपी पुलिस के लिए कथन और पूर्वधारणा के नियम',
                        'meta_title_en' => 'Statement & Assumptions Logical Reasoning | GyanPath',
                        'meta_title_hi' => 'कथन और पूर्वधारणा तार्किक रीजनिंग नोट्स | ज्ञानपथ',
                        'summary_en' => 'Spot implicit assumptions taken for granted by the speaker without adding outside opinions.',
                        'summary_hi' => 'बाहरी राय जोड़े बिना वक्ता की अंतर्निहित पूर्वधारणा को सही पहचानें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ibps-po', 'up-police-constable', 'logical-reasoning'],
                        'content_en' => "An assumption is an unstated fact the author takes for granted when making a statement.\nAvoid assumptions with extreme words like 'only', 'all', 'definitely', or 'never' unless the statement supports them.",
                        'content_hi' => "पूर्वधारणा वह अप्रत्यक्ष तथ्य है जिसे वक्ता कथन कहते समय स्वाभाविक रूप से सत्य मानता है। 'केवल', 'सभी', 'निश्चित' जैसे चरम शब्दों से बचें।",
                        'questions' => [
                            [
                                'key' => 'st_pure_water',
                                'difficulty' => 'easy',
                                'question_en' => 'Statement: "Drink pure water to stay healthy." Which assumption is implicit?',
                                'question_hi' => 'कथन: "स्वस्थ रहने के लिए शुद्ध पानी पिएं।" कौन-सी पूर्वधारणा निहित है?',
                                'explanation_en' => 'The advice directly assumes pure water helps maintain good health.',
                                'explanation_hi' => 'यह सलाह सीधे मानती है कि शुद्ध पानी अच्छे स्वास्थ्य को बनाए रखने में मदद करता है।',
                                'options' => [
                                    ['en' => 'Pure water helps maintain good health', 'hi' => 'शुद्ध पानी स्वास्थ्य बनाए रखने में मदद करता है', 'correct' => true],
                                    ['en' => 'Nobody drinks pure water', 'hi' => 'कोई भी शुद्ध पानी नहीं पीता', 'correct' => false],
                                    ['en' => 'Only water can cure every disease', 'hi' => 'केवल पानी हर बीमारी ठीक करता है', 'correct' => false],
                                    ['en' => 'All tap water is free', 'hi' => 'सभी नल का पानी मुफ्त है', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'seating-order-ranking',
                'title_en' => 'Seating Arrangement, Order & Ranking',
                'title_hi' => 'बैठक व्यवस्था, क्रम और रैंकिंग',
                'description_en' => 'Row total/position formulas, overlap rules, linear lines, and circular puzzles for SSC & Banking.',
                'description_hi' => 'पंक्ति योग/स्थान सूत्र, ओवरलैप नियम, रैखिक और वृत्ताकार पहेलियां।',
                'topics' => [
                    [
                        'slug' => 'order-and-ranking',
                        'title_en' => 'Order & Ranking Formulas',
                        'title_hi' => 'क्रम और रैंकिंग सूत्र',
                        'lesson_slug' => 'reasoning-order-and-ranking-formulas',
                        'lesson_title_en' => 'Order & Ranking Essential Formulas & Tricks',
                        'lesson_title_hi' => 'क्रम और रैंकिंग के आवश्यक सूत्र और ट्रिक्स',
                        'meta_title_en' => 'Order & Ranking Formulas — Reasoning Notes | GyanPath',
                        'meta_title_hi' => 'क्रम और रैंकिंग सूत्र — रीजनिंग नोट्स | ज्ञानपथ',
                        'summary_en' => 'Solve row count and rank-from-opposite-end problems in one line.',
                        'summary_hi' => 'एक ही सूत्र से पंक्ति की कुल संख्या और विपरीत सिरे से स्थान निकालें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'rrb-ntpc', 'up-police-constable', 'short-tricks'],
                        'content_en' => "Total = Left + Right − 1\nPosition from Right = Total − Left + 1",
                        'content_hi' => "कुल = बायां + दायां − 1\nदाएं से स्थान = कुल − बायां + 1",
                        'questions' => [
                            [
                                'key' => 'rk_total_29',
                                'difficulty' => 'easy',
                                'question_en' => 'Ravi is 12th from the left end and 18th from the right end of a row. How many people are in the row?',
                                'question_hi' => 'रवि पंक्ति में बाएं से 12वें और दाएं से 18वें स्थान पर है। कुल कितने लोग हैं?',
                                'explanation_en' => 'Total = 12 + 18 − 1 = 29.',
                                'explanation_hi' => 'कुल = 12 + 18 − 1 = 29।',
                                'options' => [
                                    ['en' => '28', 'hi' => '28', 'correct' => false],
                                    ['en' => '29', 'hi' => '29', 'correct' => true],
                                    ['en' => '30', 'hi' => '30', 'correct' => false],
                                    ['en' => '31', 'hi' => '31', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'rk_bottom_26',
                                'difficulty' => 'easy',
                                'question_en' => 'In a class of 40 students, Neha is 15th from the top. What is her rank from the bottom?',
                                'question_hi' => '40 छात्रों में नेहा ऊपर से 15वीं है। नीचे से उसका स्थान क्या है?',
                                'explanation_en' => '40 − 15 + 1 = 26th.',
                                'explanation_hi' => '40 − 15 + 1 = 26वां।',
                                'options' => [
                                    ['en' => '24th', 'hi' => '24वां', 'correct' => false],
                                    ['en' => '25th', 'hi' => '25वां', 'correct' => false],
                                    ['en' => '26th', 'hi' => '26वां', 'correct' => true],
                                    ['en' => '27th', 'hi' => '27वां', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'seating-arrangement',
                        'title_en' => 'Linear & Circular Seating',
                        'title_hi' => 'रैखिक और वृत्ताकार बैठक व्यवस्था',
                        'lesson_slug' => 'reasoning-seating-arrangement-basics',
                        'lesson_title_en' => 'Seating Arrangement Strategy for Linear & Circular Rows',
                        'lesson_title_hi' => 'रैखिक और वृत्ताकार बैठक व्यवस्था हल करने की रणनीति',
                        'meta_title_en' => 'Seating Arrangement Reasoning Tricks | GyanPath',
                        'meta_title_hi' => 'बैठक व्यवस्था रीजनिंग ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Anchor definite clues first and apply facing-direction left/right rules cleanly.',
                        'summary_hi' => 'पहले निश्चित संकेत रखें और दिशा के बाएं/दाएं नियम स्पष्ट रखें।',
                        'reading_time_minutes' => 8,
                        'tags' => ['ibps-po', 'ssc-cgl', 'rrb-ntpc', 'logical-reasoning'],
                        'content_en' => "Facing North: normal left/right. Facing South: reversed left/right.\nCircular facing center: Left = Clockwise, Right = Anti-clockwise.",
                        'content_hi' => "उत्तर मुख: सामान्य बायां/दायां। दक्षिण मुख: उलटा।\nवृत्त में केंद्र की ओर मुख: बायां = दक्षिणावर्त, दायां = वामावर्त।",
                        'questions' => [
                            [
                                'key' => 'sa_middle_b',
                                'difficulty' => 'easy',
                                'question_en' => 'Five friends A, B, C, D, E sit facing North. D is extreme left, E is extreme right, A is immediately left of B, C is immediately right of B. Who is in the middle?',
                                'question_hi' => 'पांच मित्र A, B, C, D, E उत्तर की ओर बैठे हैं। D सबसे बाएं, E सबसे दाएं, A, B के ठीक बाएं और C, B के ठीक दाएं है। बीच में कौन है?',
                                'explanation_en' => 'Order from left to right: D, A, B, C, E → B is in the middle.',
                                'explanation_hi' => 'क्रम: D, A, B, C, E → बीच में B है।',
                                'options' => [
                                    ['en' => 'A', 'hi' => 'A', 'correct' => false],
                                    ['en' => 'B', 'hi' => 'B', 'correct' => true],
                                    ['en' => 'C', 'hi' => 'C', 'correct' => false],
                                    ['en' => 'D', 'hi' => 'D', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'clock-calendar-non-verbal',
                'title_en' => 'Clock, Calendar & Non-Verbal Reasoning',
                'title_hi' => 'घड़ी, कैलेंडर और नॉन-वर्बल रीजनिंग',
                'description_en' => 'Clock hand angle formula, mirror/water image rules, leap year odd days, and standard dice opposite faces.',
                'description_hi' => 'घड़ी के कोण, दर्पण/जल प्रतिबिंब नियम, लीप वर्ष विषम दिन और मानक पासा विपरीत फलक।',
                'topics' => [
                    [
                        'slug' => 'clock-tricks',
                        'title_en' => 'Clock Angle & Mirror Time',
                        'title_hi' => 'घड़ी कोण और दर्पण समय',
                        'lesson_slug' => 'reasoning-clock-angle-mirror-tricks',
                        'lesson_title_en' => 'Clock Angles & Mirror Time Formula (|30H − 5.5M|)',
                        'lesson_title_hi' => 'घड़ी के कोण और दर्पण समय सूत्र (|30H − 5.5M|)',
                        'meta_title_en' => 'Clock Angle & Mirror Image Tricks | GyanPath',
                        'meta_title_hi' => 'घड़ी कोण और दर्पण समय ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Compute hand angles with |30H − 5.5M| and mirror images with 11:60 − time.',
                        'summary_hi' => '|30H − 5.5M| से कोण और 11:60 − समय से दर्पण समय निकालें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'rrb-ntpc', 'up-police-constable', 'short-tricks'],
                        'content_en' => "Angle = |30H − 5.5M|\nMirror Time = 11:60 − given time (or 23:60 − given time).",
                        'content_hi' => "कोण = |30H − 5.5M|\nदर्पण समय = 11:60 − दिया गया समय।",
                        'questions' => [
                            [
                                'key' => 'ck_angle_330',
                                'difficulty' => 'medium',
                                'question_en' => 'What is the smaller angle between the hour and minute hands at 3:30?',
                                'question_hi' => '3:30 बजे घड़ी की सुइयों के बीच छोटा कोण क्या होगा?',
                                'explanation_en' => '|30×3 − 5.5×30| = |90 − 165| = 75°.',
                                'explanation_hi' => '|90 − 165| = 75°।',
                                'options' => [
                                    ['en' => '60°', 'hi' => '60°', 'correct' => false],
                                    ['en' => '75°', 'hi' => '75°', 'correct' => true],
                                    ['en' => '90°', 'hi' => '90°', 'correct' => false],
                                    ['en' => '105°', 'hi' => '105°', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'ck_mirror_420',
                                'difficulty' => 'easy',
                                'question_en' => 'If a clock shows 4:20, what time appears in a vertical mirror?',
                                'question_hi' => 'यदि घड़ी में 4:20 बजे हैं, तो दर्पण में क्या समय होगा?',
                                'explanation_en' => '11:60 − 4:20 = 7:40.',
                                'explanation_hi' => '11:60 − 4:20 = 7:40।',
                                'options' => [
                                    ['en' => '7:40', 'hi' => '7:40', 'correct' => true],
                                    ['en' => '8:40', 'hi' => '8:40', 'correct' => false],
                                    ['en' => '7:20', 'hi' => '7:20', 'correct' => false],
                                    ['en' => '6:40', 'hi' => '6:40', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'calendar-odd-days',
                        'title_en' => 'Calendar Odd Days & Leap Years',
                        'title_hi' => 'कैलेंडर विषम दिन और लीप वर्ष',
                        'lesson_slug' => 'reasoning-calendar-leap-year-rules',
                        'lesson_title_en' => 'Leap Years & Odd Days Rules for Competitive Exams',
                        'lesson_title_hi' => 'प्रतियोगी परीक्षाओं के लिए लीप वर्ष और विषम दिन के नियम',
                        'meta_title_en' => 'Calendar Leap Year & Odd Days Tricks | GyanPath',
                        'meta_title_hi' => 'कैलेंडर लीप वर्ष और विषम दिन ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Distinguish ordinary years from leap century years (÷400 rule) and count odd days.',
                        'summary_hi' => 'सामान्य और लीप शताब्दी वर्ष (÷400 नियम) पहचानें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'rrb-ntpc', 'up-police-constable'],
                        'content_en' => "Non-century leap year: divisible by 4.\nCentury leap year: divisible by 400 (2000 ✓, 1900 ✗, 2100 ✗).\nOdd days: Ordinary = 1, Leap = 2.",
                        'content_hi' => "शताब्दी वर्ष को लीप होने के लिए 400 से विभाज्य होना चाहिए (2000 ✓, 1900 ✗)।\nविषम दिन: सामान्य = 1, लीप = 2।",
                        'questions' => [
                            [
                                'key' => 'ca_leap_2000',
                                'difficulty' => 'easy',
                                'question_en' => 'Which of the following is a leap year?',
                                'question_hi' => 'निम्नलिखित में से कौन-सा लीप वर्ष है?',
                                'explanation_en' => 'Only 2000 is divisible by 400.',
                                'explanation_hi' => 'केवल 2000 ही 400 से विभाज्य है।',
                                'options' => [
                                    ['en' => '1900', 'hi' => '1900', 'correct' => false],
                                    ['en' => '2000', 'hi' => '2000', 'correct' => true],
                                    ['en' => '2100', 'hi' => '2100', 'correct' => false],
                                    ['en' => '2023', 'hi' => '2023', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'mirror-and-dice',
                        'title_en' => 'Standard Dice Rules',
                        'title_hi' => 'मानक पासा नियम',
                        'lesson_slug' => 'reasoning-dice-and-mirror-images',
                        'lesson_title_en' => 'Standard vs Ordinary Dice Opposite Face Tricks',
                        'lesson_title_hi' => 'मानक बनाम साधारण पासा विपरीत फलक ट्रिक्स',
                        'meta_title_en' => 'Dice Reasoning Tricks (SSC & Railway) | GyanPath',
                        'meta_title_hi' => 'पासा रीजनिंग ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Use opposite-sum = 7 for standard dice and the one-common-face rotation rule for ordinary dice.',
                        'summary_hi' => 'मानक पासे में विपरीत योग 7 और साधारण पासे में घूर्णन नियम का उपयोग करें।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ssc-cgl', 'ssc-mts', 'rrb-group-d', 'non-verbal-reasoning'],
                        'content_en' => 'Standard dice opposite faces always sum to 7: 1↔6, 2↔5, 3↔4.',
                        'content_hi' => 'मानक पासे में विपरीत फलकों का योग हमेशा 7 होता है: 1↔6, 2↔5, 3↔4।',
                        'questions' => [
                            [
                                'key' => 'dc_standard_2',
                                'difficulty' => 'easy',
                                'question_en' => 'On a standard dice, which number is opposite to 2?',
                                'question_hi' => 'मानक पासे पर 2 के विपरीत कौन-सी संख्या होती है?',
                                'explanation_en' => '7 − 2 = 5.',
                                'explanation_hi' => '7 − 2 = 5।',
                                'options' => [
                                    ['en' => '3', 'hi' => '3', 'correct' => false],
                                    ['en' => '4', 'hi' => '4', 'correct' => false],
                                    ['en' => '5', 'hi' => '5', 'correct' => true],
                                    ['en' => '6', 'hi' => '6', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'paper-folding-water-images',
                        'title_en' => 'Mirror & Water Images',
                        'title_hi' => 'दर्पण और जल प्रतिबिंब',
                        'lesson_slug' => 'reasoning-mirror-and-water-image-rules',
                        'lesson_title_en' => 'Mirror vs Water Image Transformation Rules',
                        'lesson_title_hi' => 'दर्पण बनाम जल प्रतिबिंब परिवर्तन नियम',
                        'meta_title_en' => 'Mirror & Water Image Non-Verbal Reasoning | GyanPath',
                        'meta_title_hi' => 'दर्पण और जल प्रतिबिंब नॉन-वर्बल रीजनिंग | ज्ञानपथ',
                        'summary_en' => 'Remember the exact axis flip rule: mirror flips Left↔Right, water flips Top↔Bottom.',
                        'summary_hi' => 'दर्पण में बायां↔दायां और जल प्रतिबिंब में ऊपर↔नीचे बदलता है।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ssc-chsl', 'up-police-constable', 'non-verbal-reasoning', 'short-tricks'],
                        'content_en' => "- Vertical Mirror Image: Left ↔ Right flip; Top and Bottom stay unchanged.\n- Water Image (Horizontal): Top ↔ Bottom flip; Left and Right stay unchanged.",
                        'content_hi' => "- दर्पण प्रतिबिंब: बायां ↔ दायां बदलता है; ऊपर और नीचे वही रहते हैं।\n- जल प्रतिबिंब: ऊपर ↔ नीचे बदलता है; बायां और दायां वही रहते हैं।",
                        'questions' => [
                            [
                                'key' => 'wi_axis_flip',
                                'difficulty' => 'easy',
                                'question_en' => 'In a water image of a figure, how do its parts change?',
                                'question_hi' => 'किसी आकृति के जल प्रतिबिंब में उसके भाग कैसे बदलते हैं?',
                                'explanation_en' => 'A water image acts like a horizontal mirror: Top ↔ Bottom flips while Left ↔ Right stays unchanged.',
                                'explanation_hi' => 'जल प्रतिबिंब में ऊपर ↔ नीचे बदलता है जबकि बायां ↔ दायां वही रहता है।',
                                'options' => [
                                    ['en' => 'Top and Bottom flip; Left and Right stay unchanged', 'hi' => 'ऊपर और नीचे बदलते हैं; बायां और दायां वही रहते हैं', 'correct' => true],
                                    ['en' => 'Left and Right flip; Top and Bottom stay unchanged', 'hi' => 'बायां और दायां बदलते हैं; ऊपर और नीचे वही रहते हैं', 'correct' => false],
                                    ['en' => 'Everything rotates 90 degrees clockwise', 'hi' => 'सब 90° दक्षिणावर्त घूमता है', 'correct' => false],
                                    ['en' => 'Nothing changes', 'hi' => 'कुछ नहीं बदलता', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'mathematical-operations-inequalities',
                'title_en' => 'Mathematical Operations & Inequalities',
                'title_hi' => 'गणितीय संक्रियाएं और असमानताएं',
                'description_en' => 'BODMAS symbol substitution rules and coded inequality shortcuts (>, <, =, ≥, ≤) for SSC, Railway, and Banking.',
                'description_hi' => 'एसएससी, रेलवे और बैंकिंग के लिए BODMAS चिह्न प्रतिस्थापन नियम और कोडित असमानता शॉर्टकट।',
                'topics' => [
                    [
                        'slug' => 'bodmas-symbol-substitution',
                        'title_en' => 'BODMAS Symbol Substitution',
                        'title_hi' => 'BODMAS चिह्न प्रतिस्थापन',
                        'lesson_slug' => 'reasoning-mathematical-operations-bodmas',
                        'lesson_title_en' => 'Mathematical Operations & BODMAS Rule Shortcuts',
                        'lesson_title_hi' => 'गणितीय संक्रियाएं और BODMAS नियम शॉर्टकट',
                        'meta_title_en' => 'Mathematical Operations BODMAS Reasoning | GyanPath',
                        'meta_title_hi' => 'गणितीय संक्रियाएं BODMAS रीजनिंग नोट्स | ज्ञानपथ',
                        'summary_en' => 'Replace symbols first, then evaluate strictly in BODMAS order (Brackets, Orders, Division, Multiplication, Addition, Subtraction).',
                        'summary_hi' => 'पहले चिह्न बदलें, फिर सख्ती से BODMAS क्रम में हल करें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'ssc-chsl', 'rrb-ntpc', 'short-tricks'],
                        'content_en' => "Step 1: Replace every symbol or letter with its real operator.\nStep 2: Apply BODMAS strictly:\nBrackets → Orders → Division → Multiplication → Addition → Subtraction.\n\nExample: If + means ×, − means ÷, × means +, evaluate 8 + 3 − 4 × 5:\n8 × 3 ÷ 4 + 5 = 24 ÷ 4 + 5 = 6 + 5 = 11.",
                        'content_hi' => "चरण 1: पहले सभी चिह्नों/अक्षरों को वास्तविक संक्रिया से बदलें।\nचरण 2: BODMAS क्रम का सख्ती से पालन करें।\n\nउदाहरण: यदि + = ×, − = ÷, × = +, तो 8 + 3 − 4 × 5 = 8 × 3 ÷ 4 + 5 = 6 + 5 = 11।",
                        'questions' => [
                            [
                                'key' => 'mo_bodmas_11',
                                'difficulty' => 'easy',
                                'question_en' => 'If "+" means "×", "−" means "÷", and "×" means "+", what is the value of 8 + 3 − 4 × 5?',
                                'question_hi' => 'यदि "+" का अर्थ "×", "−" का अर्थ "÷" और "×" का अर्थ "+" हो, तो 8 + 3 − 4 × 5 का मान क्या होगा?',
                                'explanation_en' => '8 × 3 ÷ 4 + 5 = 24 ÷ 4 + 5 = 6 + 5 = 11.',
                                'explanation_hi' => '8 × 3 ÷ 4 + 5 = 6 + 5 = 11।',
                                'options' => [
                                    ['en' => '9', 'hi' => '9', 'correct' => false],
                                    ['en' => '11', 'hi' => '11', 'correct' => true],
                                    ['en' => '14', 'hi' => '14', 'correct' => false],
                                    ['en' => '19', 'hi' => '19', 'correct' => false],
                                ],
                            ],
                            [
                                'key' => 'mo_symbol_26',
                                'difficulty' => 'easy',
                                'question_en' => 'If P means +, Q means −, and R means ×, find the value of 12 R 2 P 8 Q 6.',
                                'question_hi' => 'यदि P का अर्थ +, Q का अर्थ − और R का अर्थ × है, तो 12 R 2 P 8 Q 6 का मान ज्ञात कीजिए।',
                                'explanation_en' => '12 × 2 + 8 − 6 = 24 + 8 − 6 = 26.',
                                'explanation_hi' => '12 × 2 + 8 − 6 = 24 + 8 − 6 = 26।',
                                'options' => [
                                    ['en' => '22', 'hi' => '22', 'correct' => false],
                                    ['en' => '24', 'hi' => '24', 'correct' => false],
                                    ['en' => '26', 'hi' => '26', 'correct' => true],
                                    ['en' => '30', 'hi' => '30', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'coded-inequalities-rules',
                        'title_en' => 'Coded Inequalities',
                        'title_hi' => 'कोडित असमानताएं',
                        'lesson_slug' => 'reasoning-coded-inequalities-shortcuts',
                        'lesson_title_en' => 'Inequalities Reasoning Priority Rules (>, ≥, =)',
                        'lesson_title_hi' => 'असमानता रीजनिंग प्राथमिकता नियम (>, ≥, =)',
                        'meta_title_en' => 'Coded Inequalities Shortcuts for IBPS & SSC | GyanPath',
                        'meta_title_hi' => 'कोडित असमानता शॉर्टकट | ज्ञानपथ',
                        'summary_en' => 'Remember the single priority order: strict symbol (>) beats (≥) and (=) when facing the same direction.',
                        'summary_hi' => 'एक ही दिशा होने पर > की प्राथमिकता ≥ और = से अधिक होती है।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ibps-po', 'ssc-cgl', 'logical-reasoning', 'short-tricks'],
                        'content_en' => "Same-Direction Priority Rule:\n> > ≥ > =\nIf symbols point in OPPOSITE directions (e.g., A > B < C), no definite relation exists between A and C.",
                        'content_hi' => "समान दिशा प्राथमिकता:\n> > ≥ > =\nयदि चिह्न विपरीत दिशा में हों (जैसे A > B < C), तो कोई निश्चित संबंध नहीं होता।",
                        'questions' => [
                            [
                                'key' => 'in_gt_d',
                                'difficulty' => 'easy',
                                'question_en' => 'Given the statement A > B ≥ C = D, which conclusion is definitely true?',
                                'question_hi' => 'यदि कथन A > B ≥ C = D दिया गया हो, तो कौन-सा निष्कर्ष निश्चित रूप से सत्य है?',
                                'explanation_en' => 'All symbols point right and the strict ">" is present, so A > D is definitely true.',
                                'explanation_hi' => 'सभी चिह्न एक ही दिशा में हैं और ">" मौजूद है, अतः A > D सत्य है।',
                                'options' => [
                                    ['en' => 'A > D', 'hi' => 'A > D', 'correct' => true],
                                    ['en' => 'A < D', 'hi' => 'A < D', 'correct' => false],
                                    ['en' => 'B < D', 'hi' => 'B < D', 'correct' => false],
                                    ['en' => 'A = D', 'hi' => 'A = D', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'missing-numbers-cubes-counting',
                'title_en' => 'Missing Numbers & Counting Figures',
                'title_hi' => 'लुप्त संख्याएं और आकृतियों की गणना',
                'description_en' => 'Grid/matrix missing number puzzles and fast triangle/square counting formulas for SSC & Railway.',
                'description_hi' => 'मैट्रिक्स लुप्त संख्या पहेलियां और त्रिभुज/वर्ग गिनने के त्वरित सूत्र।',
                'topics' => [
                    [
                        'slug' => 'missing-number-matrix-puzzles',
                        'title_en' => 'Missing Number Matrix Puzzles',
                        'title_hi' => 'लुप्त संख्या मैट्रिक्स पहेलियां',
                        'lesson_slug' => 'reasoning-missing-number-matrix-tricks',
                        'lesson_title_en' => 'Missing Number Matrix & Grid Puzzle Patterns',
                        'lesson_title_hi' => 'लुप्त संख्या मैट्रिक्स और ग्रिड पहेली पैटर्न',
                        'meta_title_en' => 'Missing Number Matrix Reasoning Tricks | GyanPath',
                        'meta_title_hi' => 'लुप्त संख्या मैट्रिक्स रीजनिंग ट्रिक्स | ज्ञानपथ',
                        'summary_en' => 'Check rows and columns toward the largest number for sum, product, and square-sum relationships.',
                        'summary_hi' => 'सबसे बड़ी संख्या की दिशा में योग, गुणा और वर्ग-योग संबंध जांचें।',
                        'reading_time_minutes' => 6,
                        'tags' => ['ssc-cgl', 'ssc-mts', 'rrb-ntpc', 'previous-year-questions'],
                        'content_en' => "Always move toward the row or column containing the largest number.\nCommon rules: (Col 1 × Col 2 = Col 3), (Col 1² + Col 2² = Col 3), or row sums equal a constant.",
                        'content_hi' => 'हमेशा सबसे बड़ी संख्या वाली पंक्ति या स्तंभ की दिशा में नियम खोजें। सामान्य नियम: गुणा, वर्गों का योग या स्थिर पंक्ति योग।',
                        'questions' => [
                            [
                                'key' => 'mx_56',
                                'difficulty' => 'easy',
                                'question_en' => 'Find the missing number in the pattern: (3, 4 → 12), (5, 6 → 30), (7, 8 → ?)',
                                'question_hi' => 'पैटर्न में लुप्त संख्या ज्ञात कीजिए: (3, 4 → 12), (5, 6 → 30), (7, 8 → ?)',
                                'explanation_en' => 'Each result is the product of the first two numbers: 7 × 8 = 56.',
                                'explanation_hi' => 'परिणाम पहली दो संख्याओं का गुणनफल है: 7 × 8 = 56।',
                                'options' => [
                                    ['en' => '48', 'hi' => '48', 'correct' => false],
                                    ['en' => '54', 'hi' => '54', 'correct' => false],
                                    ['en' => '56', 'hi' => '56', 'correct' => true],
                                    ['en' => '64', 'hi' => '64', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'counting-triangles-and-cubes',
                        'title_en' => 'Counting Triangles Formula',
                        'title_hi' => 'त्रिभुज गिनने का सूत्र',
                        'lesson_slug' => 'reasoning-counting-triangles-short-tricks',
                        'lesson_title_en' => 'Counting Figures: Fast Triangle Formula n(n+1)/2',
                        'lesson_title_hi' => 'आकृति गणना: त्रिभुज गिनने का त्वरित सूत्र n(n+1)/2',
                        'meta_title_en' => 'Counting Triangles Short Tricks (SSC & RRB) | GyanPath',
                        'meta_title_hi' => 'त्रिभुज गिनने की शॉर्ट ट्रिक | ज्ञानपथ',
                        'summary_en' => 'Count base segments in divided triangles using n(n+1)/2 instead of manual counting.',
                        'summary_hi' => 'हाथ से गिनने के बजाय n(n+1)/2 सूत्र से त्रिभुजों की सटीक संख्या निकालें।',
                        'reading_time_minutes' => 5,
                        'tags' => ['ssc-cgl', 'ssc-chsl', 'rrb-group-d', 'non-verbal-reasoning', 'short-tricks'],
                        'content_en' => "Formula: When a triangle is divided from its apex to its base into n smaller parts:\nTotal Triangles = n × (n + 1) / 2\nExample for n = 4: 4 × 5 / 2 = 10 triangles.",
                        'content_hi' => "जब किसी त्रिभुज को शीर्ष से आधार तक n भागों में बांटा जाए:\nकुल त्रिभुज = n(n + 1) / 2\nउदाहरण (n = 4): 4 × 5 / 2 = 10 त्रिभुज।",
                        'questions' => [
                            [
                                'key' => 'ct_10',
                                'difficulty' => 'easy',
                                'question_en' => 'A triangle is divided by lines from its top vertex to its base into 4 equal parts. How many total triangles are formed?',
                                'question_hi' => 'एक त्रिभुज को उसके शीर्ष से आधार तक रेखाओं द्वारा 4 भागों में बांटा गया है। कुल कितने त्रिभुज बनेंगे?',
                                'explanation_en' => 'Total triangles = n(n+1)/2 = 4×5/2 = 10.',
                                'explanation_hi' => 'कुल त्रिभुज = 4×5/2 = 10।',
                                'options' => [
                                    ['en' => '8', 'hi' => '8', 'correct' => false],
                                    ['en' => '9', 'hi' => '9', 'correct' => false],
                                    ['en' => '10', 'hi' => '10', 'correct' => true],
                                    ['en' => '12', 'hi' => '12', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
