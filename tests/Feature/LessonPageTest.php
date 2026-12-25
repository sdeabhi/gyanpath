<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_lesson_page_renders_with_sidebar_pagination_and_mcq(): void
    {
        $category = Category::query()->create([
            'slug' => 'state-gk',
            'name_en' => 'State GK',
            'status' => ContentStatus::Published->value,
        ]);

        $subject = Subject::query()->create([
            'category_id' => $category->id,
            'slug' => 'uttar-pradesh-gk',
            'name_en' => 'Uttar Pradesh GK',
            'status' => ContentStatus::Published->value,
        ]);

        $chapter = Chapter::query()->create([
            'subject_id' => $subject->id,
            'slug' => 'history-of-up',
            'title_en' => 'History of UP',
            'status' => ContentStatus::Published->value,
            'sort_order' => 1,
        ]);

        $topic = Topic::query()->create([
            'chapter_id' => $chapter->id,
            'slug' => 'ancient-history',
            'title_en' => 'Ancient History',
            'status' => ContentStatus::Published->value,
            'sort_order' => 1,
        ]);

        $lesson1 = Lesson::query()->create([
            'topic_id' => $topic->id,
            'slug' => 'ancient-history-of-up',
            'content_type' => ContentType::Lesson->value,
            'title_en' => 'Ancient History of Uttar Pradesh',
            'summary_en' => 'Overview of Belan Valley, Alamgirpur, and Mahajanapadas.',
            'content_en' => 'Uttar Pradesh occupies a foundational place in ancient Indian civilization.',
            'status' => ContentStatus::Published->value,
            'sort_order' => 1,
        ]);

        $lesson2 = Lesson::query()->create([
            'topic_id' => $topic->id,
            'slug' => 'medieval-history-of-up',
            'content_type' => ContentType::Lesson->value,
            'title_en' => 'Medieval History of Uttar Pradesh',
            'status' => ContentStatus::Published->value,
            'sort_order' => 2,
        ]);

        $question = Question::query()->create([
            'subject_id' => $subject->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'question_en' => 'Which city was the capital of Vatsa Mahajanapada?',
            'status' => ContentStatus::Published->value,
        ]);

        QuestionOption::query()->create([
            'question_id' => $question->id,
            'option_en' => 'Kaushambi',
            'is_correct' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('lessons.show', $lesson1->slug))
            ->assertOk()
            ->assertSee('Ancient History of Uttar Pradesh')
            ->assertSee('Medieval History of Uttar Pradesh')
            ->assertSee('Quick Practice MCQ')
            ->assertSee('Kaushambi');
    }
}
