<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('frontend');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('users', UsersController::class);
    Route::resource('roles', RolesController::class);
    Route::put('/roles/{project}/restore', [RolesController::class, 'restore'])->name('roles.restore');

    Route::resource('project', ProjectsController::class);
    Route::put('/projects/{project}/restore', [ProjectsController::class, 'restore'])->name('project.restore');

    Route::get('project/export', [ProjectsController::class, 'exportForm'])->name('project.export.form');
    Route::post('project/export', [ProjectsController::class, 'export'])->name('project.export');

    Route::get('project/import', [ProjectsController::class, 'importForm'])->name('project.import.form');
    Route::post('project/import', [ProjectsController::class, 'import'])->name('project.import');


    Route::resource('task', TasksController::class);
    Route::put('/task/{project}/restore', [TasksController::class, 'restore'])->name('task.restore');

    Route::resource('status', StatusController::class);
    Route::put('/status/{project}/restore', [StatusController::class, 'restore'])->name('status.restore');
});

require __DIR__.'/auth.php';
