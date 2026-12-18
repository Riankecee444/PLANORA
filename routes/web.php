
<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {

    $user = auth()->user();

    $tasks = $user->tasks()->latest()->get();

    // STATISTIK TUGAS
    $totalTugas = $tasks->count();
    $tugasSelesai = $tasks->where('status', 'selesai')->count();
    $sedangDikerjakan = $tasks->where('status', 'sedang_dikerjakan')->count();
    $belumMulai = $tasks->where('status', 'belum_mulai')->count();
    $belumSelesai = $totalTugas - $tugasSelesai;

    // TUGAS TERLAMBAT
    $daftarTerlambat = $tasks->filter(function ($task) {
        return $task->due_date
            && $task->due_date->isBefore(today())
            && $task->status !== 'selesai';
    });

    // TUGAS HARI INI
    $daftarHariIni = $tasks->filter(function ($task) {
        return $task->due_date
            && $task->due_date->isSameDay(today())
            && $task->status !== 'selesai';
    });

    // TUGAS BESOK
    $daftarBesok = $tasks->filter(function ($task) {
        return $task->due_date
            && $task->due_date->isSameDay(today()->addDay())
            && $task->status !== 'selesai';
    });

    $terlambat = $daftarTerlambat->count();
    $jumlahHariIni = $daftarHariIni->count();
    $jumlahBesok = $daftarBesok->count();

    // PERSENTASE PROGRES
    $persenSelesai = $totalTugas > 0
        ? round(($tugasSelesai / $totalTugas) * 100)
        : 0;

    $persenDikerjakan = $totalTugas > 0
        ? round(($sedangDikerjakan / $totalTugas) * 100)
        : 0;

    $persenBelumMulai = $totalTugas > 0
        ? round(($belumMulai / $totalTugas) * 100)
        : 0;

    $persenBelumSelesai = $totalTugas > 0
        ? round(($belumSelesai / $totalTugas) * 100)
        : 0;

    // DATA PRODUKTIVITAS 7 HARI TERAKHIR
    $grafikProduktivitas = collect(range(6, 0))->map(function ($hari) use ($user) {

        $tanggal = today()->subDays($hari);

        return [
            'tanggal' => $tanggal->format('d/m'),
            'jumlah' => $user->tasks()
                ->where('status', 'selesai')
                ->whereDate('updated_at', $tanggal)
                ->count(),
        ];
    });

    // PENGINGAT TENGGAT PROYEK
    $projects = $user->projects()
        ->whereNotNull('due_date')
        ->where('status', '!=', 'selesai')
        ->get();

    $daftarProyekTerlambat = $projects->filter(function ($project) {
        return $project->due_date->isBefore(today());
    });

    $daftarProyekHariIni = $projects->filter(function ($project) {
        return $project->due_date->isSameDay(today());
    });

    $daftarProyekBesok = $projects->filter(function ($project) {
        return $project->due_date->isSameDay(today()->addDay());
    });

    $jumlahProyekTerlambat = $daftarProyekTerlambat->count();
    $jumlahProyekHariIni = $daftarProyekHariIni->count();
    $jumlahProyekBesok = $daftarProyekBesok->count();

    return view('planora', compact(
        'tasks',
        'totalTugas',
        'tugasSelesai',
        'sedangDikerjakan',
        'belumMulai',
        'belumSelesai',
        'terlambat',
        'jumlahHariIni',
        'jumlahBesok',
        'daftarTerlambat',
        'daftarHariIni',
        'daftarBesok',
        'persenSelesai',
        'persenDikerjakan',
        'persenBelumMulai',
        'persenBelumSelesai',
        'grafikProduktivitas',
        'projects',
        'daftarProyekTerlambat',
        'daftarProyekHariIni',
        'daftarProyekBesok',
        'jumlahProyekTerlambat',
        'jumlahProyekHariIni',
        'jumlahProyekBesok'
    ));

})->middleware(['auth'])->name('dashboard');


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

    // KALENDER
    Route::get('/calendar', [CalendarController::class, 'index'])
        ->name('calendar.index');

    // PROYEK
    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('/projects/{id}', [ProjectController::class, 'show'])
        ->name('projects.show');

    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])
        ->name('projects.edit');

    Route::put('/projects/{id}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');

    // TUGAS
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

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

    Route::patch('/subtasks/{id}', [SubtaskController::class, 'update'])
        ->name('subtasks.update');

    Route::delete('/subtasks/{id}', [SubtaskController::class, 'destroy'])
        ->name('subtasks.destroy');

    // RIWAYAT AKTIVITAS
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');

    // NOTIFIKASI
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

});

require __DIR__.'/auth.php';
