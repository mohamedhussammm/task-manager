<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected routes (must send Bearer token)
Route::middleware('auth:sanctum')->group(function () {
    // Tasks API
    Route::get('/tasks',        [TaskController::class, 'index']);   // list tasks
    Route::post('/tasks',       [TaskController::class, 'store']);   // create task
    Route::put('/tasks/{task}', [TaskController::class, 'update']);  // update task
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']); // delete task

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
