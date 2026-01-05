<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\ArticleController;

/*
|--------------------------------------------------------------------------
| HOME (ARTICOLI APPROVATI)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| RICHIESTA REVISORE
|--------------------------------------------------------------------------
*/
Route::post('/revisor/request', [RevisorController::class, 'request'])
    ->middleware('auth')
    ->name('revisor.request');

/*
|--------------------------------------------------------------------------
| DASHBOARD REVISORE
|--------------------------------------------------------------------------
*/
Route::get('/revisor/dashboard', [RevisorController::class, 'dashboard'])
    ->middleware(['auth', 'is_revisor'])
    ->name('revisor.dashboard');

Route::patch('/revisor/article/{article}/accept', [RevisorController::class, 'accept'])
    ->middleware(['auth', 'is_revisor'])
    ->name('revisor.article.accept');

Route::patch('/revisor/article/{article}/reject', [RevisorController::class, 'reject'])
    ->middleware(['auth', 'is_revisor'])
    ->name('revisor.article.reject');

/*
|--------------------------------------------------------------------------
| ROTTE WRITER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_writer'])->group(function () {

    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store');
});

/*
|--------------------------------------------------------------------------
| ROTTE ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::patch('/set-admin/{user}', [DashboardController::class, 'setAdmin'])
            ->name('setAdmin');

        Route::patch('/set-revisor/{user}', [DashboardController::class, 'setRevisor'])
            ->name('setRevisor');

        Route::patch('/set-writer/{user}', [DashboardController::class, 'setWriter'])
            ->name('setWriter');
});
