<?php

use App\Enums\ContentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained('chapters')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_hi')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_hi')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_hi')->nullable();
            $table->string('meta_description_en', 500)->nullable();
            $table->string('meta_description_hi', 500)->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(15);
            $table->unsignedSmallInteger('total_marks')->default(10);
            $table->unsignedSmallInteger('passing_score')->default(4);
            $table->boolean('is_shuffled')->default(false);
            $table->string('status', 20)->default(ContentStatus::Draft->value)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['subject_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
