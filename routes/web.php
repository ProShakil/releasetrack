<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProjectAccessController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\EnvironmentController;
use App\Http\Controllers\User\DeploymentController;
use App\Http\Controllers\User\DeploymentManagementController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route(
            auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
        );
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Project access (which users can see which project)
        Route::get('/project-access', [ProjectAccessController::class, 'index'])->name('project-access.index');
        Route::put('/project-access/{project}', [ProjectAccessController::class, 'update'])->name('project-access.update');

        // Project
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::patch('projects/{project}/toggle-status',[ProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

        Route::prefix('projects/{project}/environments')->name('projects.environments.')->group(function () {
            Route::get('/', [EnvironmentController::class, 'index'])->name('index');
            Route::get('/create', [EnvironmentController::class, 'create'])->name('create');
            Route::post('/', [EnvironmentController::class, 'store'])->name('store');
            Route::get('/{environment}/edit', [EnvironmentController::class, 'edit'])->name('edit');
            Route::put('/{environment}', [EnvironmentController::class, 'update'])->name('update');
            Route::patch('/{environment}/toggle-status',[EnvironmentController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{environment}', [EnvironmentController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('user')->name('user.')->middleware('user')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
        Route::get('/deployments', [DeploymentController::class, 'index'])->name('deployments.index');
        Route::get('/deployments/create', [DeploymentController::class, 'create'])->name('deployments.create');
        Route::post('/deployments', [DeploymentController::class, 'store'])->name('deployments.store');
        Route::get('/deployments/{deployment}/edit', [DeploymentController::class, 'edit'])->name('deployments.edit');
        Route::put('/deployments/{deployment}', [DeploymentController::class, 'update'])->name('deployments.update');
        Route::get('/deployments/{deployment}/print', [DeploymentController::class, 'print'])->name('deployments.print');
        Route::get('/deployments/{deployment}', [DeploymentController::class, 'show'])->name('deployments.show');
        Route::delete('/deployments/{deployment}', [DeploymentController::class, 'destroy'])->name('deployments.destroy');

        // Manage Deployment
        Route::post('/deployments/{deployment}/files', [DeploymentManagementController::class, 'storeFile'])->name('deployments.files.store');
        Route::put('/deployments/{deployment}/files/{file}', [DeploymentManagementController::class, 'updateFile'])->name('deployments.files.update');
        Route::delete('/deployments/{deployment}/files/{file}', [DeploymentManagementController::class, 'destroyFile'])->name('deployments.files.destroy');
        Route::post('/deployments/{deployment}/database-changes', [DeploymentManagementController::class, 'storeDatabaseChange'])->name('deployments.database-changes.store');
        Route::put('/deployments/{deployment}/database-changes/{change}', [DeploymentManagementController::class, 'updateDatabaseChange'])->name('deployments.database-changes.update');
        Route::delete('/deployments/{deployment}/database-changes/{change}', [DeploymentManagementController::class, 'destroyDatabaseChange'])->name('deployments.database-changes.destroy');
        Route::post('/deployments/{deployment}/server-changes', [DeploymentManagementController::class, 'storeServerChange'])->name('deployments.server-changes.store');
        Route::put('/deployments/{deployment}/server-changes/{change}', [DeploymentManagementController::class, 'updateServerChange'])->name('deployments.server-changes.update');
        Route::delete('/deployments/{deployment}/server-changes/{change}', [DeploymentManagementController::class, 'destroyServerChange'])->name('deployments.server-changes.destroy');
        Route::patch('/deployments/{deployment}/environments/{deploymentEnvironment}/status',[DeploymentManagementController::class,'updateEnvironmentStatus'])->name('deployments.environments.update-status');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
