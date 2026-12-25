<?php

return [
    'name' => 'GyanPath',

    'locales' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
        ],
        'hi' => [
            'name' => 'Hindi',
            'native' => 'हिन्दी',
        ],
    ],

    'default_locale' => 'en',

    'pagination' => [
        'default' => 15,
        'min' => 1,
        'max' => 100,
        'options' => [10, 15, 25, 50, 100],
        'lessons' => 15,
        'quizzes' => 12,
        'search' => 15,
        'admin' => 15,
        'api' => 15,
    ],

    'admin_menu' => [
        [
            'group' => 'admin.groups.overview',
            'items' => [
                ['label' => 'admin.nav.dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
            ],
        ],
        [
            'group' => 'admin.groups.content',
            'items' => [
                ['label' => 'admin.nav.categories', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'folder'],
                ['label' => 'admin.nav.subjects', 'route' => 'admin.subjects.index', 'pattern' => 'admin.subjects.*', 'icon' => 'menu_book'],
                ['label' => 'admin.nav.chapters', 'route' => 'admin.chapters.index', 'pattern' => 'admin.chapters.*', 'icon' => 'auto_stories'],
                ['label' => 'admin.nav.topics', 'route' => 'admin.topics.index', 'pattern' => 'admin.topics.*', 'icon' => 'topic'],
                ['label' => 'admin.nav.lessons', 'route' => 'admin.lessons.index', 'pattern' => 'admin.lessons.*', 'icon' => 'article'],
                ['label' => 'admin.nav.tags', 'route' => 'admin.tags.index', 'pattern' => 'admin.tags.*', 'icon' => 'label'],
            ],
        ],
        [
            'group' => 'admin.groups.assessment',
            'items' => [
                ['label' => 'admin.nav.questions', 'route' => 'admin.questions.index', 'pattern' => 'admin.questions.*', 'icon' => 'help'],
                ['label' => 'admin.nav.question_options', 'route' => 'admin.question-options.index', 'pattern' => 'admin.question-options.*', 'icon' => 'checklist'],
                ['label' => 'admin.nav.quizzes', 'route' => 'admin.quizzes.index', 'pattern' => 'admin.quizzes.*', 'icon' => 'quiz'],
            ],
        ],
        [
            'group' => 'admin.groups.platform',
            'items' => [
                ['label' => 'admin.nav.users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group'],
                ['label' => 'admin.nav.pages', 'route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'icon' => 'description'],
                ['label' => 'admin.nav.seo', 'route' => 'admin.seo.index', 'pattern' => 'admin.seo.*', 'icon' => 'travel_explore'],
                ['label' => 'admin.nav.media', 'route' => 'admin.media.index', 'pattern' => 'admin.media.*', 'icon' => 'perm_media'],
                ['label' => 'admin.nav.localization', 'route' => 'admin.localization.index', 'pattern' => 'admin.localization.*', 'icon' => 'translate'],
                ['label' => 'admin.nav.settings', 'route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'settings'],
                ['label' => 'admin.nav.api_docs', 'route' => 'api.docs', 'pattern' => 'api.docs', 'icon' => 'code'],
            ],
        ],
    ],

    'initial_categories' => [
        [
            'slug' => 'competitive-exams',
            'name_en' => 'Competitive Exams',
            'name_hi' => 'प्रतियोगी परीक्षाएं',
            'description_en' => 'Core subjects for SSC, Railway, Banking, Police, and State PSC examinations.',
            'description_hi' => 'एसएससी, रेलवे, बैंकिंग, पुलिस और राज्य पीएससी परीक्षाओं के लिए मुख्य विषय।',
            'sort_order' => 1,
        ],
        [
            'slug' => 'state-gk',
            'name_en' => 'State GK',
            'name_hi' => 'राज्य सामान्य ज्ञान',
            'description_en' => 'State-specific general knowledge, history, culture, and current affairs.',
            'description_hi' => 'राज्य-विशेष सामान्य ज्ञान, इतिहास, संस्कृति और समसामयिकी।',
            'sort_order' => 2,
        ],
        [
            'slug' => 'general-studies',
            'name_en' => 'General Studies',
            'name_hi' => 'सामान्य अध्ययन',
            'description_en' => 'Foundational General Knowledge, Science, History, Geography, Polity, and Economics.',
            'description_hi' => 'सामान्य ज्ञान, विज्ञान, इतिहास, भूगोल, राजव्यवस्था और अर्थशास्त्र।',
            'sort_order' => 3,
        ],
        [
            'slug' => 'languages-and-tech',
            'name_en' => 'Languages & Computer',
            'name_hi' => 'भाषा और कंप्यूटर',
            'description_en' => 'English, Hindi, Computer Knowledge, and essential Abbreviations / Full Forms.',
            'description_hi' => 'अंग्रेजी, हिंदी, कंप्यूटर ज्ञान और महत्वपूर्ण फुल फॉर्म।',
            'sort_order' => 4,
        ],
    ],

    'initial_subjects' => [
        ['category_slug' => 'competitive-exams', 'slug' => 'reasoning', 'name_en' => 'Reasoning', 'name_hi' => 'तर्कशक्ति (Reasoning)', 'sort_order' => 1],
        ['category_slug' => 'state-gk', 'slug' => 'uttar-pradesh-gk', 'name_en' => 'Uttar Pradesh GK', 'name_hi' => 'उत्तर प्रदेश सामान्य ज्ञान', 'sort_order' => 2],
        ['category_slug' => 'state-gk', 'slug' => 'bihar-gk', 'name_en' => 'Bihar GK', 'name_hi' => 'बिहार सामान्य ज्ञान', 'sort_order' => 3],
        ['category_slug' => 'languages-and-tech', 'slug' => 'full-forms', 'name_en' => 'Full Forms', 'name_hi' => 'फुल फॉर्म (Full Forms)', 'sort_order' => 4],
        ['category_slug' => 'competitive-exams', 'slug' => 'mathematics', 'name_en' => 'Mathematics', 'name_hi' => 'गणित (Mathematics)', 'sort_order' => 5],
        ['category_slug' => 'languages-and-tech', 'slug' => 'english', 'name_en' => 'English', 'name_hi' => 'अंग्रेजी (English)', 'sort_order' => 6],
        ['category_slug' => 'languages-and-tech', 'slug' => 'hindi', 'name_en' => 'Hindi', 'name_hi' => 'हिंदी (Hindi)', 'sort_order' => 7],
        ['category_slug' => 'general-studies', 'slug' => 'general-knowledge', 'name_en' => 'General Knowledge', 'name_hi' => 'सामान्य ज्ञान', 'sort_order' => 8],
        ['category_slug' => 'languages-and-tech', 'slug' => 'computer-knowledge', 'name_en' => 'Computer Knowledge', 'name_hi' => 'कंप्यूटर ज्ञान', 'sort_order' => 9],
        ['category_slug' => 'general-studies', 'slug' => 'current-affairs', 'name_en' => 'Current Affairs', 'name_hi' => 'समसामयिकी (Current Affairs)', 'sort_order' => 10],
        ['category_slug' => 'general-studies', 'slug' => 'general-science', 'name_en' => 'General Science', 'name_hi' => 'सामान्य विज्ञान', 'sort_order' => 11],
        ['category_slug' => 'general-studies', 'slug' => 'history', 'name_en' => 'History', 'name_hi' => 'इतिहास (History)', 'sort_order' => 12],
        ['category_slug' => 'general-studies', 'slug' => 'geography', 'name_en' => 'Geography', 'name_hi' => 'भूगोल (Geography)', 'sort_order' => 13],
        ['category_slug' => 'general-studies', 'slug' => 'indian-constitution', 'name_en' => 'Indian Constitution', 'name_hi' => 'भारतीय संविधान', 'sort_order' => 14],
        ['category_slug' => 'general-studies', 'slug' => 'economics', 'name_en' => 'Economics', 'name_hi' => 'अर्थशास्त्र (Economics)', 'sort_order' => 15],
    ],
];
