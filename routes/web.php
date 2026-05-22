<?php
// FILE: routes/web.php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// ==========================
// PUBLIC ROUTES
// ==========================

// Public posts feed
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// Auth routes (Laravel Breeze)
require __DIR__.'/auth.php';

// ==========================
// AUTHENTICATED ROUTES
// ==========================

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [PostController::class, 'dashboard'])
        ->name('dashboard');

    // ==========================
    // PROFILE
    // ==========================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/profile/{id}', [ProfileController::class, 'show'])
        ->name('profile.show');

    // ==========================
    // POSTS CRUD
    // ==========================

    // IMPORTANT:
    // Static routes must come BEFORE dynamic {post} routes

    Route::get('/posts/create', [PostController::class, 'create'])
        ->name('posts.create');

    Route::post('/posts', [PostController::class, 'store'])
        ->name('posts.store');

    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
        ->name('posts.edit');

    Route::put('/posts/{post}', [PostController::class, 'update'])
        ->name('posts.update');

    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->name('posts.destroy');

    Route::post('/posts/{post}/resolve', [PostController::class, 'resolve'])
        ->name('posts.resolve');

    // ==========================
    // CLAIMS
    // ==========================

    Route::post('/posts/{post}/claim', [ClaimController::class, 'store'])
        ->name('claims.store');

    Route::get('/posts/{post}/claims', [ClaimController::class, 'review'])
        ->name('claims.review');

    Route::post('/claims/{claim}/accept', [ClaimController::class, 'accept'])
        ->name('claims.accept');

    Route::post('/claims/{claim}/reject', [ClaimController::class, 'reject'])
        ->name('claims.reject');

    // ==========================
    // REPORTS
    // ==========================

    Route::post('/posts/{post}/report', [ReportController::class, 'store'])
        ->name('reports.store');
});

// ==========================
// PUBLIC SINGLE POST
// IMPORTANT: KEEP THIS LAST
// ==========================

Route::get('/posts/{post}', [PostController::class, 'show'])
    ->name('posts.show');

// ==========================
// ADMIN ROUTES
// ==========================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Users
        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');

        Route::post('/users/{user}/ban', [AdminController::class, 'banUser'])
            ->name('users.ban');

        Route::post('/users/{user}/admin', [AdminController::class, 'makeAdmin'])
            ->name('users.admin');

        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])
            ->name('users.delete');

        // Posts
        Route::get('/posts', [AdminController::class, 'posts'])
            ->name('posts');

        Route::post('/posts/{post}/remove', [AdminController::class, 'removePost'])
            ->name('posts.remove');

        Route::post('/posts/{post}/flag', [AdminController::class, 'flagPost'])
            ->name('posts.flag');

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('reports');

        Route::post('/reports/{report}/review', [AdminController::class, 'reviewReport'])
            ->name('reports.review');
    });