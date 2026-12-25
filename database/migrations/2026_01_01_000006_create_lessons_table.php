<?php

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('content_type', 20)->default(ContentType::Lesson->value)->index();
            $table->string('title_en');
            $table->string('title_hi')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_hi')->nullable();
            $table->longText('content_en')->nullable();
            $table->longText('content_hi')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_hi')->nullable();
            $table->string('meta_description_en', 500)->nullable();
            $table->string('meta_description_hi', 500)->nullable();
            $table->unsignedSmallInteger('reading_time_minutes')->default(5);
            $table->string('status', 20)->default(ContentStatus::Draft->value)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['topic_id', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
