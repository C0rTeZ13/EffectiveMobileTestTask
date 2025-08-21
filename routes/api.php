<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TasksController;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('auth/user', [AuthController::class, 'user']);
    Route::post('tasks', [TasksController::class, 'create']);
    Route::patch('tasks/{id}', [TasksController::class, 'update']);
    Route::delete('tasks/{id}', [TasksController::class, 'delete']);
    Route::get('tasks/{id}', [TasksController::class, 'get']);
    Route::get('tasks', [TasksController::class, 'list']);
});
