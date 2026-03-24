<?php

use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/articles');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
    ->middleware('auth')
    ->name('articles.comments.store');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/sources', [SourceController::class, 'index'])->name('sources.index');
        Route::post('/sources', [SourceController::class, 'store'])->name('sources.store');
        Route::get('/sources/{source}/edit', [SourceController::class, 'edit'])->name('sources.edit');
        Route::put('/sources/{source}', [SourceController::class, 'update'])->name('sources.update');
        Route::patch('/sources/{source}/toggle', [SourceController::class, 'toggle'])->name('sources.toggle');
        Route::delete('/sources/{source}', [SourceController::class, 'destroy'])->name('sources.destroy');
    });
