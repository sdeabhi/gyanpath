<?php

use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\ChapterController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LessonController;
use App\Http\Controllers\Frontend\LocaleController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\QuizController;
use App\Http\Controllers\Frontend\RobotsController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
Route::get('/subjects/{subject:slug}', [SubjectController::class, 'show'])->name('subjects.show');
Route::get('/subjects/{subject:slug}/{chapter:slug}', [ChapterController::class, 'show'])->name('chapters.show');

Route::get('/lessons/{lesson:slug}', [LessonController::class, 'show'])->name('lessons.show');

Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/{quiz:slug}', [QuizController::class, 'show'])->name('quizzes.show');

Route::get('/search', SearchController::class)
    ->middleware('throttle:search')
    ->name('search');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/api/docs', [ApiDocsController::class, 'index'])->name('api.docs');
Route::get('/api/openapi.json', [ApiDocsController::class, 'spec'])->name('api.openapi');

Route::controller(PageController::class)->group(function (): void {
    Route::get('/about', 'show')->defaults('page', 'about')->name('pages.about');
    Route::get('/contact', 'show')->defaults('page', 'contact')->name('pages.contact');
    Route::get('/privacy-policy', 'show')->defaults('page', 'privacy-policy')->name('pages.privacy');
    Route::get('/terms', 'show')->defaults('page', 'terms')->name('pages.terms');
    Route::get('/disclaimer', 'show')->defaults('page', 'disclaimer')->name('pages.disclaimer');
    Route::get('/editorial-policy', 'show')->defaults('page', 'editorial-policy')->name('pages.editorial');

    Route::get('/{page}', 'show')
        ->where('page', '^(?!admin$|api$|categories$|subjects$|lessons$|quizzes$|search$|locale$|sitemap\.xml$|robots\.txt$|up$|storage$|build$)[A-Za-z0-9\-_]+$')
        ->name('pages.show');
});
