<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/gallery/{id}', [MainController::class, 'gallery'])->name('gallery');

Route::get('/signin', [AuthController::class, 'create'])->name('signin');

Route::post('/signin', [AuthController::class, 'registration']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')//проверяет, вошёл ли пользователь в аккаунт
    ->name('logout');

Route::resource('articles', ArticleController::class)//ресурсная маршрутизация
    ->except(['index', 'show'])
    ->middleware('auth:sanctum');

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->middleware('track.article.view')
    ->name('articles.show');


Route::resource('comments', CommentController::class)
    ->only(['show']);

Route::resource('comments', CommentController::class)
    ->only(['store', 'edit', 'update', 'destroy'])
    ->middleware('auth:sanctum');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        ['type' => 'Телефон', 'value' => '+7 (999) 123-45-67'],
        ['type' => 'Email', 'value' => 'varenova@example.com'],
        ['type' => 'Telegram', 'value' => '@nenasty'],
        ['type' => 'Адрес', 'value' => 'Москва, ул. Большая Семёновская, 38'],
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/comments-moderation', [CommentModerationController::class, 'index'])
        ->name('comments.moderation');

    Route::patch('/comments/{comment}/approve', [CommentModerationController::class, 'approve'])
        ->name('comments.approve');

    Route::delete('/comments/{comment}/reject', [CommentModerationController::class, 'reject'])
        ->name('comments.reject');
});

// ЛР12 — открытие уведомления
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])
        ->middleware('auth:sanctum')
        ->name('notifications.show');