<?php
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
    ->middleware('auth:sanctum')
    ->name('logout');


Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::resource('articles', ArticleController::class)
    ->except(['index', 'show'])
    ->middleware('auth:sanctum');

Route::get('/articles/{article}', [ArticleController::class, 'show'])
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
