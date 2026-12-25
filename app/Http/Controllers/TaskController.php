<?php

namespace App\Http\Controllers;

use App\Notifications\DeadlineReminder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        NotificationController::syncDeadlineReminders($user);

        $tasks = $user->tasks()->with(['category', 'subtasks'])->latest()->get();
        $categories = $user->categories()->orderBy('id')->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable|string|max:10',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'nullable|in:rendah,sedang,tinggi',
            'is_focus' => 'nullable|boolean',
        ]);

        if (!empty($validated['category_id'])) {
            auth()->user()->categories()->findOrFail($validated['category_id']);
        }

        $isWithinThreeDays = false;
        if (!empty($validated['due_date'])) {
            $deadline = !empty($validated['due_time'])
                ? Carbon::parse($validated['due_date'] . ' ' . $validated['due_time'])
                : Carbon::parse($validated['due_date'])->endOfDay();

            $isWithinThreeDays = $deadline->lte(now()->addDays(3));
        }

        $priority = ($request->boolean('is_focus') || $isWithinThreeDays)
            ? 'tinggi'
            : ($validated['priority'] ?? 'sedang');

        $task = auth()->user()->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'due_time' => $validated['due_time'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'priority' => $priority,
        ]);

        auth()->user()->activityLogs()->create([
            'activity_type' => 'dibuat',
            'description' => 'Menambahkan tugas: ' . $task->title,
            'related_type' => 'task',
            'related_id' => $task->id,
        ]);

        auth()->user()->notify(new DeadlineReminder(
            'Tugas Baru Ditambahkan',
            'Tugas "' . $task->title . '" berhasil ditambahkan' . ($isWithinThreeDays ? ' dan otomatis masuk Fokus Utama (tenggat ≤ H-3).' : '.'),
            'dibuat',
            route('tasks.edit', $task->id)
        ));

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $task = auth()->user()->tasks()
            ->with('subtasks')
            ->findOrFail($id);

        $categories = auth()->user()->categories()->orderBy('id')->get();
        $projects = collect();

        return view('tasks.edit', compact('task', 'categories', 'projects'));
    }

    public function update(Request $request, $id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable|string|max:10',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'status' => 'required|in:belum_mulai,sedang_dikerjakan,selesai',
        ]);

        if (!empty($validated['category_id'])) {
            auth()->user()->categories()->findOrFail($validated['category_id']);
        }

        $autoPromotedFocus = false;
        $priority = $validated['priority'];

        if ($validated['status'] !== 'selesai' && !empty($validated['due_date'])) {
            $deadline = !empty($validated['due_time'])
                ? Carbon::parse($validated['due_date'] . ' ' . $validated['due_time'])
                : Carbon::parse($validated['due_date'])->endOfDay();

            if ($deadline->lte(now()->addDays(3)) && $priority !== 'tinggi') {
                $priority = 'tinggi';
                $autoPromotedFocus = true;
            }
        }

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'priority' => $priority,
            'status' => $validated['status'],
        ]);

        auth()->user()->activityLogs()->create([
            'activity_type' => 'diperbarui',
            'description' => 'Memperbarui tugas: ' . $task->title,
            'related_type' => 'task',
            'related_id' => $task->id,
        ]);

        auth()->user()->notify(new DeadlineReminder(
            'Tugas Diperbarui',
            'Tugas "' . $task->title . '" telah diperbarui' . ($autoPromotedFocus ? ' dan otomatis masuk Fokus Utama (tenggat ≤ H-3).' : '.'),
            'diperbarui',
            route('tasks.edit', $task->id)
        ));

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:belum_mulai,sedang_dikerjakan,selesai',
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        auth()->user()->activityLogs()->create([
            'activity_type' => $validated['status'] === 'selesai'
                ? 'diselesaikan'
                : 'diperbarui',
            'description' => $validated['status'] === 'selesai'
                ? 'Menyelesaikan tugas: ' . $task->title
                : 'Mengubah status tugas: ' . $task->title,
            'related_type' => 'task',
            'related_id' => $task->id,
        ]);

        $statusLabels = [
            'belum_mulai' => 'Belum Dimulai',
            'sedang_dikerjakan' => 'Sedang Dikerjakan',
            'selesai' => 'Selesai',
        ];

        auth()->user()->notify(new DeadlineReminder(
            $validated['status'] === 'selesai' ? 'Tugas Diselesaikan' : 'Status Tugas Diperbarui',
            'Status tugas "' . $task->title . '" diubah menjadi ' . ($statusLabels[$validated['status']] ?? $validated['status']) . '.',
            'diperbarui',
            route('tasks.edit', $task->id)
        ));

        return back()->with('success', 'Status tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $taskTitle = $task->title;
        $taskId = $task->id;

        auth()->user()->activityLogs()->create([
            'activity_type' => 'dihapus',
            'description' => 'Menghapus tugas: ' . $taskTitle,
            'related_type' => 'task',
            'related_id' => $taskId,
        ]);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
