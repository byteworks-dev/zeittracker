<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskRunController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('tasks/{task}/archive', [TaskController::class, 'archive'])->name('tasks.archive');
    Route::post('tasks/{task}/start', [TaskRunController::class, 'start']);
    Route::patch('runs/{run}/pause', [TaskRunController::class, 'pause']);
    Route::patch('runs/{run}/resume', [TaskRunController::class, 'resume']);
    Route::patch('runs/{run}/finish', [TaskRunController::class, 'finish']);
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar');
});

require __DIR__.'/settings.php';
