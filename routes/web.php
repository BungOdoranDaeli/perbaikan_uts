<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index']);

Route::get('/tasks', [TaskController::class, 'index']);

Route::get('/tasks/completed', [TaskController::class, 'completed']);

Route::get('/tasks/report', [TaskController::class, 'report']);

Route::get('/tasks/{task}/edit', [TaskController::class, 'edit']);

Route::post('/tasks', [TaskController::class, 'store']);

Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);

Route::put('/tasks/{task}', [TaskController::class, 'update']);

Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);