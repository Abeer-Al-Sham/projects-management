<?php

use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('throttle:10,1');


Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


Route::post('/registerAdmin', [AuthController::class, 'register'])->middleware('auth:sanctum');


Route::apiResource('teams', TeamController::class)->middleware('auth:sanctum');


Route::post('teams/add-member', [TeamController::class, 'addMemberToTeam'])->middleware('auth:sanctum');


Route::post('giveTeamRole', [RoleController::class, 'giveTeamCreatorRole'])->middleware('auth:sanctum');
Route::post('giveProjectManagerRole', [RoleController::class, 'giveManagerTasksRole'])->middleware('auth:sanctum');


Route::apiResource('projects', ProjectController::class)->middleware('auth:sanctum');


Route::post('projects/add-member', [ProjectController::class, 'assignMemberToProject'])
    ->middleware('auth:sanctum')
    ->name('projects.assignMember');  


Route::apiResource('tasks', TaskController::class)->middleware('auth:sanctum');


Route::post('task/changeStatus', [TaskController::class, 'changeStatus'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {

    Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');
    Route::get('attachments', [AttachmentController::class, 'index']);
    Route::post('attachments/{attachment}', [AttachmentController::class, 'destroy']);
    Route::post('attachments', [AttachmentController::class, 'store'])->middleware('throttle:10,1');

  
    Route::get('project/popular-projects', [ProjectController::class, 'popularProjects']);

  
    Route::get('projects/{project}/completed-tasks-count', [ProjectController::class, 'completedTasksCount'])
        ->name('projects.completedTasksCount');
});
