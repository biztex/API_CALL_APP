<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PromptController;
use App\Http\Controllers\Admin\RunController;
use App\Http\Controllers\Admin\HistoryController;

// Admin Registration Routes
Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('admin.register');
Route::post('/admin/register', [AuthController::class, 'register'])->name('admin.register.post');

Route::get('/', function () {
    return redirect()->route('prompts.index');
});

// Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/password', [AuthController::class, 'showPassword'])->name('admin.password');
    Route::post('/admin/password', [AuthController::class, 'updatePassword'])->name('admin.password.update');

    // API CALL Master
    Route::get('/admin/prompts', [PromptController::class, 'index'])->name('prompts.index');
    Route::get('/admin/prompts/create', [PromptController::class, 'create'])->name('prompts.create');
    Route::post('/admin/prompts', [PromptController::class, 'store'])->name('prompts.store');
    Route::get('/admin/prompts/{prompt}/edit', [PromptController::class, 'edit'])->name('prompts.edit');
    Route::put('/admin/prompts/{prompt}', [PromptController::class, 'update'])->name('prompts.update');

    // Execute
    Route::get('/admin/run', [RunController::class, 'index'])->name('run.index');
    Route::post('/admin/run/execute', [RunController::class, 'execute'])->name('run.execute');

    // History
    Route::get('/admin/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/admin/history/download', [HistoryController::class, 'download'])->name('history.download');
});
