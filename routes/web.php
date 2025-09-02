<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('pages.dashboard');
});

// Projects Dashboard
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{id}', [ProjectController::class, 'delete'])->name('projects.delete');

// Tasks Dashboard
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->name('tasks.delete');
Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
Route::post('/tasks/filter', [TaskController::class, 'filter'])->name('tasks.filter');
