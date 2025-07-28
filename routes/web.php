<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MeetingController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Project Management routes
    Route::middleware('permission:view_projects')->group(function () {
        Route::resource('projects', ProjectController::class);

        // Additional project routes
        Route::post('projects/{project}/assign-user', [ProjectController::class, 'assignUser'])->name('projects.assign-user')->middleware('permission:assign_project_users');

        Route::delete('projects/{project}/remove-user', [ProjectController::class, 'removeUser'])->name('projects.remove-user')->middleware('permission:assign_project_users');
    });

    // Task Management routes (nested dalam projects)
    Route::middleware('permission:view_tasks')->group(function () {
        Route::get('projects/{project}/tasks/create', [TaskController::class, 'create'])->name('projects.tasks.create')->middleware('permission:create_tasks');

        Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('projects.tasks.store')->middleware('permission:create_tasks');

        Route::get('projects/{project}/tasks/{task}/edit', [TaskController::class, 'edit'])->name('projects.tasks.edit')->middleware('permission:edit_tasks');

        Route::put('projects/{project}/tasks/{task}', [TaskController::class, 'update'])->name('projects.tasks.update')->middleware('permission:edit_tasks');

        Route::delete('projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])->name('projects.tasks.destroy')->middleware('permission:delete_tasks');

        Route::post('projects/{project}/tasks/{task}/comments', [TaskController::class, 'addComment'])->name('projects.tasks.comments.store');
    });

    // Settings Routes
    Route::middleware(['auth', 'permission:manage_settings'])->prefix('settings')->name('settings.')->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password')->middleware('can:edit_users');
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status')->middleware('can:edit_users');

        // Role Management
        Route::resource('roles', RoleController::class);
        Route::get('roles/{role}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
        Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');

        // Permission Management
        Route::resource('permissions', PermissionController::class);
        Route::get('permissions-by-group', [PermissionController::class, 'getByGroup'])->name('permissions.by-group');
    });

    // Task routes for team members
    Route::middleware(['auth', 'permission:view_tasks'])->group(function () {
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::patch('/tasks/{task}/dev-note', [TaskController::class, 'updateDevNote'])->name('tasks.update-dev-note');
    });

    // Report routes for managers
    Route::middleware(['auth', 'role_type:manager'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/projects', [ReportController::class, 'projectReport'])->name('projects')->middleware('role_type:manager');

        Route::get('/tasks', [ReportController::class, 'taskReport'])->name('tasks')->middleware('role_type:manager');

        Route::get('/projects/pdf', [ReportController::class, 'generateProjectPdf'])->name('projects.pdf')->middleware('role_type:manager');

        Route::get('/tasks/pdf', [ReportController::class, 'generateTaskPdf'])->name('tasks.pdf')->middleware('role_type:manager');

        Route::get('/reports/projects/export-with-tasks', [ReportController::class, 'generateProjectWithTasksPdf'])->name('projects.export-with-tasks');

        Route::post('/projects/export-selected', [ReportController::class, 'generateSelectedProjectsPdf'])->name('projects.export-selected')->middleware('role_type:manager');
    });

    Route::middleware(['auth', 'permission:view_meetings'])->group(function () {
        Route::resource('meetings', MeetingController::class);

        Route::get('/projects/{project}/tasks-for-meeting', [MeetingController::class, 'getProjectTasks'])
            ->name('meetings.project-tasks');
    });
});
