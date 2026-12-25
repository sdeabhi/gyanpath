<?php

namespace App\Support;

class OpenApiSpecBuilder
{
    /**
     * Build the complete OpenAPI 3.0.3 specification for GyanPath APIs.
     *
     * @return array<string, mixed>
     */
    public function build(): array
    {
        return [
            'openapi' => '3.0.3',
            'info' => [
                'title' => config('app.name', 'GyanPath').' API',
                'version' => '1.0.0',
                'description' => 'OpenAPI 3.0.3 documentation for GyanPath Admin CRUD, Paginated JSON Table APIs, Authentication, and Utility endpoints. Send `Accept: application/json` on Admin index routes to receive standardized `{ data, meta, links }` paginated payloads powered by `App\Support\PaginationHelper`.',
            ],
            'servers' => [
                [
                    'url' => rtrim(url('/'), '/'),
                    'description' => 'Active Environment ('.strtoupper((string) config('app.env')).')',
                ],
            ],
            'tags' => [
                ['name' => 'Auth', 'description' => 'Session-based Admin Authentication'],
                ['name' => 'Categories', 'description' => 'Exam Category CRUD & Pagination'],
                ['name' => 'Subjects', 'description' => 'Subject CRUD & Pagination'],
                ['name' => 'Chapters', 'description' => 'Chapter CRUD & Pagination'],
                ['name' => 'Topics', 'description' => 'Topic CRUD & Pagination'],
                ['name' => 'Lessons', 'description' => 'Bilingual Lesson CRUD & Pagination'],
                ['name' => 'Tags', 'description' => 'Keyword Tag CRUD & Pagination'],
                ['name' => 'Questions', 'description' => 'MCQ Question Bank CRUD & Pagination'],
                ['name' => 'Question Options', 'description' => 'MCQ Option CRUD & Pagination'],
                ['name' => 'Quizzes', 'description' => 'Quiz & Mock Test CRUD & Pagination'],
                ['name' => 'Pages', 'description' => 'Trust & Policy Pages CRUD & Pagination'],
                ['name' => 'Settings', 'description' => 'Dynamic Site Settings API'],
                ['name' => 'Media', 'description' => 'Secure Image Upload & Media Library API'],
                ['name' => 'Users', 'description' => 'Admin & User Management CRUD'],
                ['name' => 'Utilities', 'description' => 'Health, Sitemap, and Locale Switching'],
            ],
            'security' => [
                ['sessionAuth' => []],
            ],
            'paths' => $this->paths(),
            'components' => [
                'securitySchemes' => [
                    'sessionAuth' => [
                        'type' => 'apiKey',
                        'in' => 'cookie',
                        'name' => (string) config('session.cookie', 'laravel-session'),
                        'description' => 'Authenticated Laravel session cookie obtained via POST /admin/login (with CSRF token).',
                    ],
                ],
                'parameters' => $this->sharedParameters(),
                'schemas' => $this->schemas(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedParameters(): array
    {
        return [
            'PageParam' => [
                'name' => 'page',
                'in' => 'query',
                'description' => 'Page number (1-indexed).',
                'schema' => ['type' => 'integer', 'minimum' => 1, 'default' => 1],
            ],
            'PerPageParam' => [
                'name' => 'per_page',
                'in' => 'query',
                'description' => 'Items per page (clamped between 1 and 100 by PaginationHelper).',
                'schema' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 100, 'default' => 15],
            ],
            'SearchParam' => [
                'name' => 'q',
                'in' => 'query',
                'description' => 'Case-insensitive search query across English/Hindi titles or slugs.',
                'schema' => ['type' => 'string', 'maxLength' => 120],
            ],
            'StatusParam' => [
                'name' => 'status',
                'in' => 'query',
                'description' => 'Filter records by content status.',
                'schema' => ['type' => 'string', 'enum' => ['draft', 'published', 'archived']],
            ],
            'SortParam' => [
                'name' => 'sort',
                'in' => 'query',
                'description' => 'Whitelisted column name to sort by (invalid values fall back to default sort).',
                'schema' => ['type' => 'string'],
            ],
            'DirectionParam' => [
                'name' => 'direction',
                'in' => 'query',
                'description' => 'Sort direction.',
                'schema' => ['type' => 'string', 'enum' => ['asc', 'desc']],
            ],
            'IdPathParam' => [
                'name' => 'id',
                'in' => 'path',
                'required' => true,
                'description' => 'Numeric resource ID.',
                'schema' => ['type' => 'integer', 'minimum' => 1],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function paths(): array
    {
        $paths = [
            '/up' => [
                'get' => [
                    'tags' => ['Utilities'],
                    'summary' => 'Application health check',
                    'security' => [],
                    'responses' => ['200' => ['description' => 'Application is healthy']],
                ],
            ],
            '/sitemap.xml' => [
                'get' => [
                    'tags' => ['Utilities'],
                    'summary' => 'Dynamic XML sitemap (categories, subjects, chapters, lessons, quizzes, trust pages)',
                    'security' => [],
                    'responses' => ['200' => ['description' => 'XML Sitemap']],
                ],
            ],
            '/locale/{locale}' => [
                'get' => [
                    'tags' => ['Utilities'],
                    'summary' => 'Switch active UI language (en / hi)',
                    'security' => [],
                    'parameters' => [
                        [
                            'name' => 'locale',
                            'in' => 'path',
                            'required' => true,
                            'schema' => ['type' => 'string', 'enum' => ['en', 'hi']],
                        ],
                    ],
                    'responses' => [
                        '302' => ['description' => 'Redirect back with locale stored in session'],
                        '404' => ['description' => 'Unsupported locale'],
                    ],
                ],
            ],
            '/admin/login' => [
                'post' => [
                    'tags' => ['Auth'],
                    'summary' => 'Authenticate admin user (rate-limited: 5/min)',
                    'security' => [],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => ['$ref' => '#/components/schemas/LoginRequest'],
                            ],
                        ],
                    ],
                    'responses' => [
                        '302' => ['description' => 'Authenticated and redirected to /admin'],
                        '422' => ['description' => 'Invalid credentials or validation error'],
                        '429' => ['description' => 'Too many login attempts'],
                    ],
                ],
            ],
            '/admin/logout' => [
                'post' => [
                    'tags' => ['Auth'],
                    'summary' => 'Log out current admin session',
                    'responses' => [
                        '302' => ['description' => 'Session invalidated, redirected to /admin/login'],
                    ],
                ],
            ],
        ];

        $resources = [
            ['path' => 'categories', 'tag' => 'Categories', 'schema' => 'CategoryInput', 'hasStatus' => true, 'filters' => []],
            ['path' => 'subjects', 'tag' => 'Subjects', 'schema' => 'SubjectInput', 'hasStatus' => true, 'filters' => [['name' => 'category_id', 'type' => 'integer']]],
            ['path' => 'chapters', 'tag' => 'Chapters', 'schema' => 'ChapterInput', 'hasStatus' => true, 'filters' => [['name' => 'subject_id', 'type' => 'integer']]],
            ['path' => 'topics', 'tag' => 'Topics', 'schema' => 'TopicInput', 'hasStatus' => true, 'filters' => [['name' => 'chapter_id', 'type' => 'integer']]],
            ['path' => 'lessons', 'tag' => 'Lessons', 'schema' => 'LessonInput', 'hasStatus' => true, 'filters' => [['name' => 'topic_id', 'type' => 'integer'], ['name' => 'content_type', 'type' => 'string', 'enum' => ['lesson', 'article', 'notes', 'practice', 'quiz']]]],
            ['path' => 'tags', 'tag' => 'Tags', 'schema' => 'TagInput', 'hasStatus' => false, 'filters' => []],
            ['path' => 'questions', 'tag' => 'Questions', 'schema' => 'QuestionInput', 'hasStatus' => true, 'filters' => [['name' => 'subject_id', 'type' => 'integer'], ['name' => 'chapter_id', 'type' => 'integer'], ['name' => 'topic_id', 'type' => 'integer'], ['name' => 'difficulty', 'type' => 'string', 'enum' => ['easy', 'medium', 'hard']]]],
            ['path' => 'question-options', 'tag' => 'Question Options', 'schema' => 'QuestionOptionInput', 'hasStatus' => false, 'filters' => [['name' => 'question_id', 'type' => 'integer'], ['name' => 'is_correct', 'type' => 'boolean']]],
            ['path' => 'quizzes', 'tag' => 'Quizzes', 'schema' => 'QuizInput', 'hasStatus' => true, 'filters' => [['name' => 'subject_id', 'type' => 'integer'], ['name' => 'chapter_id', 'type' => 'integer']]],
            ['path' => 'pages', 'tag' => 'Pages', 'schema' => 'PageInput', 'hasStatus' => true, 'filters' => []],
            ['path' => 'users', 'tag' => 'Users', 'schema' => 'UserInput', 'hasStatus' => false, 'filters' => [['name' => 'role', 'type' => 'string', 'enum' => ['admin', 'editor', 'student']], ['name' => 'is_active', 'type' => 'boolean']]],
        ];

        foreach ($resources as $res) {
            $base = "/admin/{$res['path']}";
            $item = "{$base}/{id}";
            $params = [
                ['$ref' => '#/components/parameters/PageParam'],
                ['$ref' => '#/components/parameters/PerPageParam'],
                ['$ref' => '#/components/parameters/SearchParam'],
            ];

            if ($res['hasStatus']) {
                $params[] = ['$ref' => '#/components/parameters/StatusParam'];
            }

            foreach ($res['filters'] as $filter) {
                $schema = ['type' => $filter['type']];
                if (isset($filter['enum'])) {
                    $schema['enum'] = $filter['enum'];
                }
                $params[] = [
                    'name' => $filter['name'],
                    'in' => 'query',
                    'schema' => $schema,
                ];
            }

            $params[] = ['$ref' => '#/components/parameters/SortParam'];
            $params[] = ['$ref' => '#/components/parameters/DirectionParam'];

            $paths[$base] = [
                'get' => [
                    'tags' => [$res['tag']],
                    'summary' => $res['path'] === 'lessons'
                        ? "List {$res['tag']} (omits heavy content_en/content_hi blobs; paginated JSON when Accept: application/json)"
                        : "List {$res['tag']} (paginated JSON when Accept: application/json)",
                    'parameters' => $params,
                    'responses' => [
                        '200' => [
                            'description' => 'Standardized paginated JSON response',
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/PaginatedResponse'],
                                ],
                            ],
                        ],
                        '401' => ['description' => 'Unauthenticated JSON response'],
                        '403' => ['description' => 'Authenticated user is not an active admin'],
                        '429' => ['description' => 'Rate limit exceeded (120/min)'],
                    ],
                ],
                'post' => [
                    'tags' => [$res['tag']],
                    'summary' => "Create a new {$res['tag']} record (201 JSON when Accept: application/json)",
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => ['$ref' => "#/components/schemas/{$res['schema']}"],
                            ],
                        ],
                    ],
                    'responses' => [
                        '201' => ['description' => 'Created JSON response { message, data }'],
                        '302' => ['description' => "Created and redirected to {$base} (HTML)"],
                        '401' => ['description' => 'Unauthenticated JSON response'],
                        '403' => ['description' => 'Authenticated user is not an active admin'],
                        '422' => ['description' => 'Validation error'],
                        '429' => ['description' => 'Rate limit exceeded (120/min)'],
                    ],
                ],
            ];

            $paths[$item] = [
                'put' => [
                    'tags' => [$res['tag']],
                    'summary' => "Update an existing {$res['tag']} record (200 JSON when Accept: application/json)",
                    'parameters' => [['$ref' => '#/components/parameters/IdPathParam']],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => ['$ref' => "#/components/schemas/{$res['schema']}"],
                            ],
                        ],
                    ],
                    'responses' => [
                        '200' => ['description' => 'Updated JSON response { message, data }'],
                        '302' => ['description' => "Updated and redirected to {$base} (HTML)"],
                        '401' => ['description' => 'Unauthenticated JSON response'],
                        '403' => ['description' => 'Authenticated user is not an active admin'],
                        '404' => ['description' => 'Record not found'],
                        '422' => ['description' => 'Validation error or self/last-admin guard rejection'],
                        '429' => ['description' => 'Rate limit exceeded (120/min)'],
                    ],
                ],
                'delete' => [
                    'tags' => [$res['tag']],
                    'summary' => "Delete an existing {$res['tag']} record (200 JSON when Accept: application/json)",
                    'parameters' => [['$ref' => '#/components/parameters/IdPathParam']],
                    'responses' => [
                        '200' => ['description' => 'Deleted JSON response { message }'],
                        '302' => ['description' => "Deleted and redirected to {$base} (HTML)"],
                        '401' => ['description' => 'Unauthenticated JSON response'],
                        '403' => ['description' => 'Authenticated user is not an active admin'],
                        '404' => ['description' => 'Record not found'],
                        '422' => ['description' => 'Operation rejected (self-delete or last active admin guard)'],
                        '429' => ['description' => 'Rate limit exceeded (120/min)'],
                    ],
                ],
            ];
        }

        $paths['/admin/settings'] = [
            'get' => [
                'tags' => ['Settings'],
                'summary' => 'Fetch all dynamic bilingual site settings',
                'responses' => [
                    '200' => ['description' => 'Settings object { data }'],
                    '401' => ['description' => 'Unauthenticated JSON response'],
                    '403' => ['description' => 'Authenticated user is not an active admin'],
                ],
            ],
            'put' => [
                'tags' => ['Settings'],
                'summary' => 'Update dynamic site settings and invalidate cache',
                'responses' => [
                    '200' => ['description' => 'Updated settings { message, data }'],
                    '401' => ['description' => 'Unauthenticated JSON response'],
                    '403' => ['description' => 'Authenticated user is not an active admin'],
                    '422' => ['description' => 'Validation error'],
                ],
            ],
        ];

        $paths['/admin/media'] = [
            'get' => [
                'tags' => ['Media'],
                'summary' => 'List uploaded media images',
                'responses' => [
                    '200' => ['description' => 'List of media files { data }'],
                    '401' => ['description' => 'Unauthenticated JSON response'],
                    '403' => ['description' => 'Authenticated user is not an active admin'],
                ],
            ],
            'post' => [
                'tags' => ['Media'],
                'summary' => 'Upload JPG/PNG/WebP image (max 2MB, rate-limited 30/min)',
                'responses' => [
                    '201' => ['description' => 'Uploaded media metadata { message, data }'],
                    '401' => ['description' => 'Unauthenticated JSON response'],
                    '403' => ['description' => 'Authenticated user is not an active admin'],
                    '422' => ['description' => 'Invalid file type, size, or dimensions'],
                    '429' => ['description' => 'Rate limit exceeded (30/min)'],
                ],
            ],
        ];

        $paths['/admin/media/{filename}'] = [
            'delete' => [
                'tags' => ['Media'],
                'summary' => 'Delete an uploaded media image by filename',
                'responses' => [
                    '200' => ['description' => 'Deleted { message }'],
                    '401' => ['description' => 'Unauthenticated JSON response'],
                    '403' => ['description' => 'Authenticated user is not an active admin'],
                    '404' => ['description' => 'Media file not found'],
                ],
            ],
        ];

        return $paths;
    }

    /**
     * @return array<string, mixed>
     */
    private function schemas(): array
    {
        $seoProps = [
            'meta_title_en' => ['type' => 'string', 'nullable' => true],
            'meta_title_hi' => ['type' => 'string', 'nullable' => true],
            'meta_description_en' => ['type' => 'string', 'nullable' => true],
            'meta_description_hi' => ['type' => 'string', 'nullable' => true],
        ];

        $statusProp = ['type' => 'string', 'enum' => ['draft', 'published', 'archived'], 'example' => 'published'];

        return [
            'PaginationMeta' => [
                'type' => 'object',
                'properties' => [
                    'current_page' => ['type' => 'integer', 'example' => 1],
                    'last_page' => ['type' => 'integer', 'example' => 3],
                    'per_page' => ['type' => 'integer', 'example' => 15],
                    'total' => ['type' => 'integer', 'example' => 42],
                    'from' => ['type' => 'integer', 'nullable' => true, 'example' => 1],
                    'to' => ['type' => 'integer', 'nullable' => true, 'example' => 15],
                    'has_more' => ['type' => 'boolean', 'example' => true],
                    'prev_page_url' => ['type' => 'string', 'nullable' => true],
                    'next_page_url' => ['type' => 'string', 'nullable' => true],
                ],
            ],
            'PaginationLinks' => [
                'type' => 'object',
                'properties' => [
                    'first' => ['type' => 'string'],
                    'prev' => ['type' => 'string', 'nullable' => true],
                    'next' => ['type' => 'string', 'nullable' => true],
                    'last' => ['type' => 'string'],
                ],
            ],
            'PaginatedResponse' => [
                'type' => 'object',
                'properties' => [
                    'data' => ['type' => 'array', 'items' => ['type' => 'object']],
                    'meta' => ['$ref' => '#/components/schemas/PaginationMeta'],
                    'links' => ['$ref' => '#/components/schemas/PaginationLinks'],
                ],
            ],
            'LoginRequest' => [
                'type' => 'object',
                'required' => ['email', 'password'],
                'properties' => [
                    'email' => ['type' => 'string', 'format' => 'email'],
                    'password' => ['type' => 'string', 'format' => 'password'],
                    'remember' => ['type' => 'boolean'],
                ],
            ],
            'CategoryInput' => [
                'type' => 'object',
                'required' => ['name_en', 'status', 'sort_order'],
                'properties' => array_merge([
                    'slug' => ['type' => 'string', 'example' => 'competitive-exams'],
                    'name_en' => ['type' => 'string'],
                    'name_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0, 'example' => 1],
                ], $seoProps),
            ],
            'SubjectInput' => [
                'type' => 'object',
                'required' => ['category_id', 'name_en', 'status', 'sort_order'],
                'properties' => array_merge([
                    'category_id' => ['type' => 'integer'],
                    'slug' => ['type' => 'string', 'example' => 'reasoning'],
                    'name_en' => ['type' => 'string'],
                    'name_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                ], $seoProps),
            ],
            'ChapterInput' => [
                'type' => 'object',
                'required' => ['subject_id', 'title_en', 'status', 'sort_order'],
                'properties' => array_merge([
                    'subject_id' => ['type' => 'integer'],
                    'slug' => ['type' => 'string'],
                    'title_en' => ['type' => 'string'],
                    'title_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                ], $seoProps),
            ],
            'TopicInput' => [
                'type' => 'object',
                'required' => ['chapter_id', 'title_en', 'status', 'sort_order'],
                'properties' => [
                    'chapter_id' => ['type' => 'integer'],
                    'slug' => ['type' => 'string'],
                    'title_en' => ['type' => 'string'],
                    'title_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                ],
            ],
            'LessonInput' => [
                'type' => 'object',
                'required' => ['topic_id', 'content_type', 'title_en', 'reading_time_minutes', 'status', 'sort_order'],
                'properties' => array_merge([
                    'topic_id' => ['type' => 'integer'],
                    'slug' => ['type' => 'string'],
                    'content_type' => ['type' => 'string', 'enum' => ['lesson', 'article', 'notes', 'practice', 'quiz']],
                    'title_en' => ['type' => 'string'],
                    'title_hi' => ['type' => 'string', 'nullable' => true],
                    'summary_en' => ['type' => 'string', 'nullable' => true],
                    'summary_hi' => ['type' => 'string', 'nullable' => true],
                    'content_en' => ['type' => 'string', 'nullable' => true],
                    'content_hi' => ['type' => 'string', 'nullable' => true],
                    'reading_time_minutes' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 300],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                    'tags' => ['type' => 'array', 'items' => ['type' => 'integer']],
                ], $seoProps),
            ],
            'TagInput' => [
                'type' => 'object',
                'required' => ['name_en'],
                'properties' => [
                    'slug' => ['type' => 'string'],
                    'name_en' => ['type' => 'string'],
                    'name_hi' => ['type' => 'string', 'nullable' => true],
                ],
            ],
            'QuestionInput' => [
                'type' => 'object',
                'required' => ['difficulty', 'question_en', 'status'],
                'properties' => [
                    'subject_id' => ['type' => 'integer', 'nullable' => true],
                    'chapter_id' => ['type' => 'integer', 'nullable' => true],
                    'topic_id' => ['type' => 'integer', 'nullable' => true],
                    'difficulty' => ['type' => 'string', 'enum' => ['easy', 'medium', 'hard']],
                    'question_en' => ['type' => 'string'],
                    'question_hi' => ['type' => 'string', 'nullable' => true],
                    'explanation_en' => ['type' => 'string', 'nullable' => true],
                    'explanation_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                ],
            ],
            'QuestionOptionInput' => [
                'type' => 'object',
                'required' => ['question_id', 'option_en', 'is_correct', 'sort_order'],
                'properties' => [
                    'question_id' => ['type' => 'integer'],
                    'option_en' => ['type' => 'string'],
                    'option_hi' => ['type' => 'string', 'nullable' => true],
                    'is_correct' => ['type' => 'boolean'],
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                ],
            ],
            'QuizInput' => [
                'type' => 'object',
                'required' => ['title_en', 'duration_minutes', 'total_marks', 'passing_score', 'is_shuffled', 'status', 'sort_order'],
                'properties' => array_merge([
                    'subject_id' => ['type' => 'integer', 'nullable' => true],
                    'chapter_id' => ['type' => 'integer', 'nullable' => true],
                    'slug' => ['type' => 'string'],
                    'title_en' => ['type' => 'string'],
                    'title_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'duration_minutes' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 300],
                    'total_marks' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 500],
                    'passing_score' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 500],
                    'is_shuffled' => ['type' => 'boolean'],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                    'questions' => ['type' => 'array', 'items' => ['type' => 'integer']],
                ], $seoProps),
            ],
            'PageInput' => [
                'type' => 'object',
                'required' => ['title_en', 'status', 'sort_order'],
                'properties' => array_merge([
                    'slug' => ['type' => 'string', 'example' => 'about'],
                    'title_en' => ['type' => 'string'],
                    'title_hi' => ['type' => 'string', 'nullable' => true],
                    'description_en' => ['type' => 'string', 'nullable' => true],
                    'description_hi' => ['type' => 'string', 'nullable' => true],
                    'content_en' => ['type' => 'string', 'nullable' => true],
                    'content_hi' => ['type' => 'string', 'nullable' => true],
                    'status' => $statusProp,
                    'sort_order' => ['type' => 'integer', 'minimum' => 0],
                ], $seoProps),
            ],
            'UserInput' => [
                'type' => 'object',
                'required' => ['name', 'email', 'role', 'preferred_locale', 'is_active'],
                'properties' => [
                    'name' => ['type' => 'string'],
                    'email' => ['type' => 'string', 'format' => 'email'],
                    'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 12, 'nullable' => true, 'description' => 'Min 12 chars with upper, lower, number, and symbol (required on create).'],
                    'password_confirmation' => ['type' => 'string', 'format' => 'password', 'nullable' => true],
                    'role' => ['type' => 'string', 'enum' => ['admin', 'editor', 'student']],
                    'preferred_locale' => ['type' => 'string', 'enum' => ['en', 'hi']],
                    'is_active' => ['type' => 'boolean'],
                ],
            ],
        ];
    }
}
