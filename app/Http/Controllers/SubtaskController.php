<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subtask;
use App\Notifications\DeadlineReminder;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = auth()->user()->tasks()->findOrFail($taskId);

        $task->subtasks()->create([
            'title' => $request->title,
        ]);

        $this->syncTaskStatus($task);

        return back()->with('success', 'Subtugas berhasil ditambahkan!');
    }

    public function update($id)
    {
        $subtask = Subtask::whereHas('task', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('task')->findOrFail($id);

        $subtask->update([
            'is_completed' => !$subtask->is_completed,
        ]);

        $this->syncTaskStatus($subtask->task);

        return back()->with('success', 'Status subtugas berhasil diperbarui!');
    }

    public function sync(Request $request, $taskId)
    {
        $task = auth()->user()->tasks()->findOrFail($taskId);
        $completedIds = array_map('intval', (array) $request->input('completed_subtasks', []));

        $task->subtasks()->get()->each(function ($subtask) use ($completedIds) {
            $shouldComplete = in_array($subtask->id, $completedIds, true);
            if ($subtask->is_completed !== $shouldComplete) {
                $subtask->update(['is_completed' => $shouldComplete]);
            }
        });

        $this->syncTaskStatus($task);

        return redirect()->route('tasks.index')
            ->with('success', 'Progres subtugas berhasil disimpan!');
    }

    public function destroy($id)
    {
        $subtask = Subtask::whereHas('task', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('task')->findOrFail($id);

        $task = $subtask->task;
        $subtask->delete();

        $this->syncTaskStatus($task);

        return back()->with('success', 'Subtugas berhasil dihapus!');
    }

    private function syncTaskStatus(Task $task): void
    {
        $total = $task->subtasks()->count();

        if ($total === 0) {
            return;
        }

        $completed = $task->subtasks()->where('is_completed', true)->count();

        if ($completed === 0) {
            $newStatus = 'belum_mulai';
        } elseif ($completed < $total) {
            $newStatus = 'sedang_dikerjakan';
        } else {
            $newStatus = 'selesai';
        }

        if ($task->status !== $newStatus) {
            $task->update(['status' => $newStatus]);

            $statusLabels = [
                'belum_mulai' => 'Belum Dimulai',
                'sedang_dikerjakan' => 'Sedang Dikerjakan',
                'selesai' => 'Selesai',
            ];

            auth()->user()->activityLogs()->create([
                'activity_type' => $newStatus === 'selesai' ? 'diselesaikan' : 'diperbarui',
                'description' => ($newStatus === 'selesai'
                    ? 'Menyelesaikan tugas: '
                    : 'Status tugas otomatis menjadi ' . $statusLabels[$newStatus] . ': ') . $task->title,
                'related_type' => 'task',
                'related_id' => $task->id,
            ]);

            auth()->user()->notify(new DeadlineReminder(
                $newStatus === 'selesai' ? 'Tugas Diselesaikan' : 'Status Tugas Diperbarui',
                'Status tugas "' . $task->title . '" otomatis menjadi ' . $statusLabels[$newStatus] . '.',
                'diperbarui',
                route('tasks.edit', $task->id)
            ));
        }
    }
}
