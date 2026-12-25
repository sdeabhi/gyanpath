<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionOptionController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.submit');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'admin', 'throttle:admin-api'])->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('subjects', SubjectController::class)->except(['show']);
    Route::resource('chapters', ChapterController::class)->except(['show']);
    Route::resource('topics', TopicController::class)->except(['show']);
    Route::resource('lessons', LessonController::class)->except(['show']);
    Route::resource('tags', TagController::class)->except(['show']);

    Route::resource('questions', QuestionController::class)->except(['show']);
    Route::resource('question-options', QuestionOptionController::class)
        ->parameters(['question-options' => 'questionOption'])
        ->except(['show']);
    Route::resource('quizzes', QuizController::class)->except(['show']);
    Route::resource('pages', PageController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);

    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media', [MediaController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('media.store');
    Route::delete('/media/{filename}', [MediaController::class, 'destroy'])->name('media.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::controller(ModuleController::class)->group(function (): void {
        Route::get('/seo', 'seo')->name('seo.index');
        Route::get('/localization', 'localization')->name('localization.index');
    });
});
