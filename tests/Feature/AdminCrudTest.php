<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_update_filter_and_delete_category(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Create Category');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name_en' => 'Defence Exams',
                'name_hi' => 'रक्षा परीक्षाएं',
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'defence-exams')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['q' => 'Defence', 'status' => 'published']))
            ->assertOk()
            ->assertSee('Defence Exams');

        $this->actingAs($admin)
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('Edit Category');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'slug' => 'defence-exams',
                'name_en' => 'Defence & Police Exams',
                'status' => ContentStatus::Draft->value,
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name_en' => 'Defence & Police Exams',
            'status' => ContentStatus::Draft->value,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_lesson_and_auto_set_published_at(): void
    {
        $admin = $this->adminUser();

        $category = Category::query()->create(['slug' => 'gk', 'name_en' => 'GK', 'status' => 'published']);
        $subject = Subject::query()->create(['category_id' => $category->id, 'slug' => 'polity', 'name_en' => 'Polity', 'status' => 'published']);
        $chapter = Chapter::query()->create(['subject_id' => $subject->id, 'slug' => 'preamble', 'title_en' => 'Preamble', 'status' => 'published']);
        $topic = Topic::query()->create(['chapter_id' => $chapter->id, 'slug' => 'intro', 'title_en' => 'Intro', 'status' => 'published']);

        $this->actingAs($admin)
            ->get(route('admin.lessons.create'))
            ->assertOk()
            ->assertSee('Create Lesson');

        $this->actingAs($admin)
            ->post(route('admin.lessons.store'), [
                'topic_id' => $topic->id,
                'content_type' => ContentType::Lesson->value,
                'title_en' => 'Indian Preamble Overview',
                'content_en' => 'We the people of India...',
                'reading_time_minutes' => 6,
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.lessons.index'));

        $lesson = Lesson::query()->where('slug', 'indian-preamble-overview')->firstOrFail();
        $this->assertNotNull($lesson->published_at);
        $this->assertSame($admin->id, $lesson->author_id);
    }

    public function test_admin_can_manage_questions_options_and_quizzes(): void
    {
        $admin = $this->adminUser();

        $category = Category::query()->create(['slug' => 'gs', 'name_en' => 'GS', 'status' => 'published']);
        $subject = Subject::query()->create(['category_id' => $category->id, 'slug' => 'history', 'name_en' => 'History', 'status' => 'published']);

        $this->actingAs($admin)
            ->post(route('admin.questions.store'), [
                'subject_id' => $subject->id,
                'difficulty' => 'easy',
                'question_en' => 'Who wrote Arthashastra?',
                'status' => ContentStatus::Published->value,
            ])
            ->assertRedirect(route('admin.questions.index'));

        $question = Question::query()->where('question_en', 'Who wrote Arthashastra?')->firstOrFail();
        $this->assertSame($admin->id, $question->created_by);

        $this->actingAs($admin)
            ->post(route('admin.question-options.store'), [
                'question_id' => $question->id,
                'option_en' => 'Chanakya (Kautilya)',
                'is_correct' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.question-options.index'));

        $option = QuestionOption::query()->where('question_id', $question->id)->firstOrFail();
        $this->assertTrue($option->is_correct);

        $this->actingAs($admin)
            ->put(route('admin.question-options.update', $option), [
                'question_id' => $question->id,
                'option_en' => 'Kautilya',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.question-options.index'));

        $this->assertFalse($option->fresh()->is_correct);

        $this->actingAs($admin)
            ->post(route('admin.quizzes.store'), [
                'subject_id' => $subject->id,
                'title_en' => 'Ancient India Quick Quiz',
                'duration_minutes' => 10,
                'total_marks' => 1,
                'passing_score' => 1,
                'is_shuffled' => '1',
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
                'questions' => [$question->id],
            ])
            ->assertRedirect(route('admin.quizzes.index'));

        $quiz = Quiz::query()->where('slug', 'ancient-india-quick-quiz')->firstOrFail();
        $this->assertNotNull($quiz->published_at);
        $this->assertTrue($quiz->is_shuffled);
        $this->assertTrue($quiz->questions->contains($question));
    }

    public function test_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor User',
                'email' => 'editor@gyanpath.test',
                'password' => 'SecretPass@123',
                'password_confirmation' => 'SecretPass@123',
                'role' => UserRole::Editor->value,
                'preferred_locale' => 'hi',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor = User::query()->where('email', 'editor@gyanpath.test')->firstOrFail();
        $originalPasswordHash = $editor->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $editor), [
                'name' => 'Senior Editor',
                'email' => 'editor@gyanpath.test',
                'password' => '',
                'password_confirmation' => '',
                'role' => UserRole::Editor->value,
                'preferred_locale' => 'en',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor->refresh();
        $this->assertSame('Senior Editor', $editor->name);
        $this->assertSame($originalPasswordHash, $editor->password);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }
}
