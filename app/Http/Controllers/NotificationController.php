<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        self::syncDeadlineReminders($user);

        $notifications = $user
            ->notifications()
            ->latest()
            ->get();

        $unreadCount = $user
            ->unreadNotifications()
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public static function syncDeadlineReminders($user): void
    {
        $now = now();
        $threshold = $now->copy()->addDays(3);

        $incompleteTasks = $user->tasks()
            ->where('status', '!=', 'selesai')
            ->whereNotNull('due_date')
            ->get();

        foreach ($incompleteTasks as $task) {
            $deadline = $task->due_time
                ? \Carbon\Carbon::parse($task->due_date->format('Y-m-d') . ' ' . $task->due_time)
                : $task->due_date->copy()->endOfDay();

            if ($deadline->gt($threshold)) {
                continue;
            }

            $detailUrl = route('tasks.edit', $task->id);
            $timeSuffix = $task->due_time ? ' pukul ' . $task->due_time : '';

            // Otomatis masuk Fokus Utama jika belum tinggi
            if ($task->priority !== 'tinggi') {
                $task->update(['priority' => 'tinggi']);

                $user->activityLogs()->create([
                    'activity_type' => 'diperbarui',
                    'description' => 'Tugas otomatis menjadi Fokus Utama (H-3): ' . $task->title,
                    'related_type' => 'task',
                    'related_id' => $task->id,
                ]);

                $user->notify(new \App\Notifications\DeadlineReminder(
                    'Masuk Fokus Utama Otomatis',
                    'Tugas "' . $task->title . '" otomatis menjadi Fokus Utama karena tenggat mendekati H-3 (' . $task->due_date->format('d M Y') . $timeSuffix . ').',
                    'fokus_utama',
                    $detailUrl
                ));
            }

            $alreadyNotifiedToday = $user->notifications()
                ->where('data->type', 'deadline')
                ->where('data->url', $detailUrl)
                ->whereDate('created_at', today())
                ->exists();

            if ($alreadyNotifiedToday) {
                continue;
            }

            if ($deadline->lt($now)) {
                $title = 'Tugas Melewati Tenggat';
                $message = 'Tugas "' . $task->title . '" sudah melewati tenggat (' . $task->due_date->format('d M Y') . $timeSuffix . ').';
            } elseif ($task->due_date->isSameDay($now)) {
                $title = 'Tenggat Tugas Hari Ini';
                $message = 'Tugas "' . $task->title . '" jatuh tempo hari ini' . $timeSuffix . '.';
            } else {
                $daysLeft = max(1, (int) ceil($now->diffInHours($deadline) / 24));
                $title = 'Tenggat Tugas Mendekat';
                $message = 'Tugas "' . $task->title . '" jatuh tempo dalam ' . $daysLeft . ' hari (' . $task->due_date->format('d M Y') . $timeSuffix . ').';
            }

            $user->notify(new \App\Notifications\DeadlineReminder(
                $title,
                $message,
                'deadline',
                $detailUrl
            ));
        }
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $allowedUrl = $notification->data['url'] ?? null;
        $redirectTo = $request->input('redirect_to');

        if ($allowedUrl && $redirectTo === $allowedUrl) {

            $parsedUrl = parse_url($allowedUrl);

            if ($parsedUrl !== false) {

                $path = $parsedUrl['path'] ?? '/';

                $host = $parsedUrl['host'] ?? null;

                $currentHost = $request->getHost();

                $allowedHosts = [
                    $currentHost,
                    'localhost',
                    '127.0.0.1'
                ];

                if (
                    str_starts_with($path, '/') &&
                    !str_starts_with($path, '//') &&
                    !str_contains($path, '\\') &&
                    (!$host || in_array($host, $allowedHosts, true))
                ) {
                    $destination = url($path);

                    if (!empty($parsedUrl['query'])) {
                        $destination .= '?' . $parsedUrl['query'];
                    }

                    return redirect()->to($destination);
                }
            }
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca!'
        );
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil dibaca!'
        );
    }
}
