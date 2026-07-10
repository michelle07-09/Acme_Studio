<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskStatusController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskCommentController;
use App\Http\Controllers\Api\TaskAttachmentController;
use App\Http\Controllers\Api\NotificationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Teams
    Route::apiResource('teams', TeamController::class)->except(['destroy']);
    Route::post('teams/{team}/invite', [TeamController::class, 'invite']);

    // Projects under Teams
    Route::get('teams/{team}/projects', [ProjectController::class, 'index']);
    Route::post('teams/{team}/projects', [ProjectController::class, 'store']);
    
    // Project operations
    Route::apiResource('projects', ProjectController::class)->except(['index', 'store']);

    // Task Statuses
    Route::get('projects/{project}/statuses', [TaskStatusController::class, 'index']);
    Route::post('projects/{project}/statuses', [TaskStatusController::class, 'store']);
    Route::patch('statuses/{status}/reorder', [TaskStatusController::class, 'reorder']);

    // Tasks
    Route::get('projects/{project}/tasks', [TaskController::class, 'index']);
    Route::post('projects/{project}/tasks', [TaskController::class, 'store']);
    Route::apiResource('tasks', TaskController::class)->except(['index', 'store']);
    Route::patch('tasks/{task}/move', [TaskController::class, 'move']);

    // Task Comments & Attachments
    Route::get('tasks/{task}/comments', [TaskCommentController::class, 'index']);
    Route::post('tasks/{task}/comments', [TaskCommentController::class, 'store']);
    Route::post('tasks/{task}/attachments', [TaskAttachmentController::class, 'store']);

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
});
