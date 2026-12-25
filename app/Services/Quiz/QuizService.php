<?php

namespace App\Services\Quiz;

use App\Models\Quiz;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class QuizService
{
    public function getPublishedQuizzes(int $perPage = 12): LengthAwarePaginator
    {
        return Quiz::query()
            ->published()
            ->ordered()
            ->with(['subject'])
            ->withCount('questions')
            ->paginate($perPage);
    }
}
