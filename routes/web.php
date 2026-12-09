<?php

use App\Http\Controllers\Admin\AppController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

Route::get('docs', [DocsController::class, 'index'])->name('docs');
Route::get('docs/openapi.yaml', [DocsController::class, 'openapi'])->name('docs.openapi');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('home', [
        'apps' => \App\Models\App::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
    ]))->name('home');
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('apps', [AppController::class, 'index'])->name('apps.index');
        Route::get('apps/create', [AppController::class, 'create'])->name('apps.create');
        Route::post('apps', [AppController::class, 'store'])->name('apps.store');
        Route::get('apps/{app}/edit', [AppController::class, 'edit'])->name('apps.edit');
        Route::put('apps/{app}', [AppController::class, 'update'])->name('apps.update');
        Route::delete('apps/{app}', [AppController::class, 'destroy'])->name('apps.destroy');
        Route::patch('apps/{app}/toggle', [AppController::class, 'toggle'])->name('apps.toggle');
        Route::post('apps/{app}/rotate-secret', [AppController::class, 'rotateSecret'])->name('apps.rotate');
    });
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});
