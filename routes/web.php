<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Default home redirects to Create Task page
Route::get('/', [TaskController::class, 'create'])->name('tasks.create');

// Resource routes (index, store, edit, update, delete, show)
Route::resource('tasks', TaskController::class);

