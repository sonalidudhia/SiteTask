<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\WorkerController as AdminWorkerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ObserverController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.submit');
Route::get('/worker/login', [LoginController::class, 'showWorkerLoginForm'])->name('worker.login');
Route::post('/worker/login', [LoginController::class, 'workerLogin'])->name('worker.login.submit');
Route::get('/observer/login', [LoginController::class, 'showObserverLoginForm'])->name('observer.login');
Route::post('/observer/login', [LoginController::class, 'observerLogin'])->name('observer.login.submit');

// Authenticated routes
Route::middleware('auth')->group(static function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Admin password change
    Route::get('/admin/change-password', [PasswordController::class, 'showChangePasswordForm'])->name('admin.change-password');
    Route::post('/admin/change-password', [PasswordController::class, 'updatePassword'])->name('admin.change-password.submit');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(static function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/tasks', [AdminController::class, 'tasks'])->name('admin.tasks');
    Route::get('/admin/tasks/{task}', [AdminController::class, 'viewTask'])->name('admin.tasks.show');
    Route::get('/dashboard', static function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');
    Route::resource('projects', ProjectController::class, [
        'only' => ['index', 'show', 'create', 'store', 'edit', 'update', 'destroy'],
    ]);
    Route::get('projects/{project}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Worker management routes
    Route::get('admin/workers', [AdminWorkerController::class, 'index'])->name('admin.workers.index');
    Route::get('admin/workers/create', [AdminWorkerController::class, 'create'])->name('admin.workers.create');
    Route::post('admin/workers', [AdminWorkerController::class, 'store'])->name('admin.workers.store');
    Route::get('admin/workers/{worker}', [AdminWorkerController::class, 'show'])->name('admin.workers.show');
    Route::get('admin/workers/{worker}/edit', [AdminWorkerController::class, 'edit'])->name('admin.workers.edit');
    Route::put('admin/workers/{worker}', [AdminWorkerController::class, 'update'])->name('admin.workers.update');
    Route::delete('admin/workers/{worker}', [AdminWorkerController::class, 'destroy'])->name('admin.workers.destroy');
    Route::post('admin/workers/{worker}/reset-password', [AdminWorkerController::class, 'resetPassword'])->name('admin.workers.reset-password');
});

// Worker routes
Route::middleware(['auth', 'worker'])->group(static function () {
    Route::get('/worker/dashboard', [WorkerController::class, 'dashboard'])->name('worker.dashboard');
    Route::get('/dashboard', static function () {
        return redirect()->route('worker.dashboard');
    })->name('dashboard');
    Route::get('tasks/{task}/view', [TaskController::class, 'viewAsWorker'])->name('tasks.view-as-worker');
    Route::post('tasks/{task}/mark-complete', [TaskController::class, 'markComplete'])->name('tasks.mark-complete');
    Route::post('tasks/{task}/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
    Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
});

// Observer routes
Route::middleware(['auth', 'observer'])->group(static function () {
    Route::get('/observer/dashboard', [ObserverController::class, 'dashboard'])->name('observer.dashboard');
    Route::get('/dashboard', static function () {
        return redirect()->route('observer.dashboard');
    })->name('dashboard');
    // Observer access to projects and tasks (read-only)
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('observer/projects/{project}', [ObserverController::class, 'viewProject'])->name('observer.projects.show');
    Route::get('observer/tasks', [ObserverController::class, 'allTasks'])->name('observer.tasks.index');
    Route::get('observer/tasks/{task}', [ObserverController::class, 'viewTask'])->name('observer.tasks.show');
    Route::get('observer/tasks/{task}/edit', [ObserverController::class, 'editTask'])->name('observer.tasks.edit');
    Route::put('observer/tasks/{task}', [ObserverController::class, 'updateTask'])->name('observer.tasks.update');
    Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
});

// Redirect root to appropriate dashboard
Route::get('/', static function () {
    if (auth()->check()) {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isObserver()) {
            return redirect()->route('observer.dashboard');
        } else {
            return redirect()->route('worker.dashboard');
        }
    }

    return redirect()->route('login');
});
