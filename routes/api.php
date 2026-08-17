<?php

use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Authentication Routes
|--------------------------------------------------------------------------
| These routes are accessible without authentication.
*/
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum)
|--------------------------------------------------------------------------
| These routes require a valid Sanctum token.
*/
Route::middleware('auth:sanctum')->group(function () {

    /**
     * Get authenticated user info.
     */
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    /**
     * Logout current user.
     */
    Route::post('/logout', [AuthController::class, 'logout']);

    /**
     * Register an admin user (should be restricted by role/permission).
     */
    Route::post('/registerAdmin', [AuthController::class, 'register']);

    /**
     * Team management routes.
     */
    Route::apiResource('teams', TeamController::class);
    Route::post('teams/add-member', [TeamController::class, 'addMemberToTeam']);

    /**
     * Role management routes.
     */
    Route::post('giveTeamRole', [RoleController::class, 'giveTeamCreatorRole']);
    Route::post('giveProjectManagerRole', [RoleController::class, 'giveManagerTasksRole']);

    /**
     * Project management routes.
     */
    Route::apiResource('projects', ProjectController::class);
    Route::post('projects/add-member', [ProjectController::class, 'assignMemberToProject'])
        ->name('projects.assignMember');

    /**
     * Task management routes.
     */
    Route::apiResource('tasks', TaskController::class);
    Route::post('task/changeStatus', [TaskController::class, 'changeStatus']);

    /**
     * Attachment routes.
     */
    Route::get('attachments', [AttachmentController::class, 'index']);
    Route::post('attachments', [AttachmentController::class, 'store'])->middleware('throttle:10,1');

    Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download'])
        ->name('attachments.download');

    Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy']);

    /**
     * Project extra endpoints.
     */
    Route::get('project/popular-projects', [ProjectController::class, 'popularProjects']);

    Route::get('projects/{project}/completed-tasks-count', [ProjectController::class, 'completedTasksCount'])
        ->name('projects.completedTasksCount');
});