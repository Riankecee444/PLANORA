<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\DeadlineReminder;

class SendDeadlineReminders extends Command
{
    protected $signature = 'planora:send-reminders';

    protected $description = 'Mengirim pengingat tenggat tugas dan proyek';

    public function handle()
    {
        $users = User::with(['tasks', 'projects'])->get();

        foreach ($users as $user) {

            foreach ($user->tasks as $task) {

                if (!$task->due_date || $task->status === 'selesai') {
                    continue;
                }

                $status = $this->getReminderStatus($task->due_date);

                if ($status) {
                    $type = 'task_' . $task->id . '_' . $status . '_' . $task->due_date->format('Y-m-d');

                    $this->sendOnce(
                        $user,
                        'Pengingat Tugas',
                        'Tugas "' . $task->title . '" memiliki tenggat ' . $this->statusText($status) . '.',
                        $type,
                        route('tasks.edit', $task->id)
                    );
                }
            }

            foreach ($user->projects as $project) {

                if (!$project->due_date || $project->status === 'selesai') {
                    continue;
                }

                $status = $this->getReminderStatus($project->due_date);

                if ($status) {
                    $type = 'project_' . $project->id . '_' . $status . '_' . $project->due_date->format('Y-m-d');

                    $this->sendOnce(
                        $user,
                        'Pengingat Proyek',
                        'Proyek "' . $project->name . '" memiliki tenggat ' . $this->statusText($status) . '.',
                        $type,
                        route('projects.show', $project->id)
                    );
                }
            }
        }

        $this->info('Pengingat PLANORA berhasil diperiksa.');

        return Command::SUCCESS;
    }

    private function getReminderStatus($dueDate)
    {
        $today = today();

        if ($dueDate->lt($today)) {
            return 'terlambat';
        }

        $daysLeft = (int) $today->diffInDays($dueDate);

        if ($daysLeft === 7) {
            return 'h7';
        }

        if ($daysLeft === 3) {
            return 'h3';
        }

        if ($daysLeft === 1) {
            return 'h1';
        }

        if ($daysLeft === 0) {
            return 'hari_ini';
        }

        return null;
    }

    private function statusText($status)
    {
        return match ($status) {
            'h7' => 'dalam 7 hari lagi (H-7)',
            'h3' => 'dalam 3 hari lagi (H-3)',
            'h1' => 'besok (H-1)',
            'hari_ini' => 'hari ini',
            'terlambat' => 'sudah terlewat',
            default => $status,
        };
    }

    private function sendOnce($user, $title, $message, $type, $url)
    {
        $alreadySent = $user->notifications()
            ->where('data->type', $type)
            ->exists();

        if (!$alreadySent) {
            $user->notify(
                new DeadlineReminder($title, $message, $type, $url)
            );
        }
    }
}
