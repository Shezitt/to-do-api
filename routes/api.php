<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/reorder', [TaskController::class, 'reorder']);
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);
Route::patch('/tasks/{task}/undo', [TaskController::class, 'undo']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
Route::get('/tasks/search', [TaskController::class, 'search']);
Route::get('/tasks/dates', [TaskController::class, 'completedDates']);
