
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {

    // PENGATURAN AKUN
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // PENCARIAN GLOBAL
    Route::get('/search', [SearchController::class, 'index'])
        ->name('search.index');

    // TUGAS
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    // KATEGORI TUGAS
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::put('/tasks/{id}', [TaskController::class, 'update'])
        ->name('tasks.update');

    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.updateStatus');

    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');

    // SUBTASK
    Route::post('/tasks/{taskId}/subtasks', [SubtaskController::class, 'store'])
        ->name('subtasks.store');

    Route::patch('/tasks/{taskId}/subtasks/sync', [SubtaskController::class, 'sync'])
        ->name('subtasks.sync');

    Route::patch('/subtasks/{id}', [SubtaskController::class, 'update'])
        ->name('subtasks.update');

    Route::delete('/subtasks/{id}', [SubtaskController::class, 'destroy'])
        ->name('subtasks.destroy');

    // RIWAYAT AKTIVITAS
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');

    Route::delete('/activity-logs/clear', [ActivityLogController::class, 'clear'])
        ->name('activity-logs.clear');

    Route::delete('/activity-logs/{id}', [ActivityLogController::class, 'destroy'])
        ->name('activity-logs.destroy');

    // NOTIFIKASI
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

});

require __DIR__.'/auth.php';
