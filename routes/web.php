<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// ✅ Make the home page show the task list (with form inside it)
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

// ✅ Resource routes (CRUD)
Route::resource('tasks', TaskController::class)->except(['index']);
