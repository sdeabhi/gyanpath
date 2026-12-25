<?php

namespace Tests\Unit;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Tag;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_educational_hierarchy_and_quiz_relationships_work(): void
    {
        $category = Category::query()->create([
            'slug' => 'general-studies',
            'name_en' => 'General Studies',
            'name_hi' => 'सामान्य अध्ययन',
            'status' => ContentStatus::Published->value,
        ]);

        $subject = Subject::query()->create([
            'category_id' => $category->id,
            'slug' => 'indian-constitution',
            'name_en' => 'Indian Constitution',
            'status' => ContentStatus::Published->value,
        ]);

        $chapter = Chapter::query()->create([
            'subject_id' => $subject->id,
            'slug' => 'preamble',
            'title_en' => 'Preamble',
            'status' => ContentStatus::Published->value,
        ]);

        $topic = Topic::query()->create([
            'chapter_id' => $chapter->id,
            'slug' => 'key-terms',
            'title_en' => 'Key Terms',
            'status' => ContentStatus::Published->value,
        ]);

        $lesson = Lesson::query()->create([
            'topic_id' => $topic->id,
            'slug' => 'sovereign-socialist-secular',
            'content_type' => ContentType::Lesson->value,
            'title_en' => 'Sovereign, Socialist, Secular',
            'status' => ContentStatus::Published->value,
        ]);

        $tag = Tag::query()->create([
            'slug' => 'polity',
            'name_en' => 'Polity',
        ]);
        $lesson->tags()->attach($tag);

        $question = Question::query()->create([
            'subject_id' => $subject->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'question_en' => 'Which amendment added Socialist and Secular to the Preamble?',
            'status' => ContentStatus::Published->value,
        ]);

        $option = QuestionOption::query()->create([
            'question_id' => $question->id,
            'option_en' => '42nd Amendment',
            'is_correct' => true,
            'sort_order' => 1,
        ]);

        $quiz = Quiz::query()->create([
            'subject_id' => $subject->id,
            'chapter_id' => $chapter->id,
            'slug' => 'preamble-quiz',
            'title_en' => 'Preamble Quiz',
            'status' => ContentStatus::Published->value,
        ]);
        $quiz->questions()->attach($question->id, ['marks' => 1, 'sort_order' => 1]);

        $this->assertTrue($category->subjects->contains($subject));
        $this->assertTrue($subject->chapters->contains($chapter));
        $this->assertTrue($chapter->topics->contains($topic));
        $this->assertTrue($topic->lessons->contains($lesson));
        $this->assertTrue($lesson->tags->contains($tag));
        $this->assertTrue($question->options->contains($option));
        $this->assertTrue($quiz->questions->contains($question));
    }
}
