<?php

namespace App\Services\Quiz;

use App\Models\Quiz;
use App\Support\PaginationHelper;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class QuizService
{
    public function getPublishedQuizzes(?int $perPage = null, ?Request $request = null): LengthAwarePaginator
    {
        $query = Quiz::query()
            ->published()
            ->ordered()
            ->with(['subject'])
            ->withCount('questions');

        return PaginationHelper::paginate($query, $request, 'quizzes', $perPage);
    }
}
