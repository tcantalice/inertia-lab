<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SettingsController;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/tasks/{taskId}', [TaskController::class, 'get'])->name('tasks.show');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::post('/tasks/{task}/notes', [TaskController::class, 'storeNote'])->name('tasks.notes.store');
Route::delete('/tasks/{task}/notes/{note}', [TaskController::class, 'destroyNote'])->name('tasks.notes.destroy');

Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
