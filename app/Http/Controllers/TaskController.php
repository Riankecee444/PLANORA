<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->tasks()->with('project');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('project_id')) {
            if ($request->project_id === 'tanpa_proyek') {
                $query->whereNull('project_id');
            } else {
                $query->where('project_id', $request->project_id);
            }
        }

        switch ($request->input('sort', 'terbaru')) {
            case 'tenggat_terdekat':
                $query->orderByRaw('due_date IS NULL ASC')
                    ->orderBy('due_date', 'asc');
                break;

            case 'tenggat_terjauh':
                $query->orderByRaw('due_date IS NULL ASC')
                    ->orderBy('due_date', 'desc');
                break;

            case 'prioritas_tinggi':
                $query->orderByRaw("
                    CASE priority
                        WHEN 'tinggi' THEN 1
                        WHEN 'sedang' THEN 2
                        WHEN 'rendah' THEN 3
                    END
                ");
                break;

            case 'prioritas_rendah':
                $query->orderByRaw("
                    CASE priority
                        WHEN 'rendah' THEN 1
                        WHEN 'sedang' THEN 2
                        WHEN 'tinggi' THEN 3
                    END
                ");
                break;

            default:
                $query->latest();
                break;
        }

        $tasks = $query->get();
        $projects = auth()->user()->projects()->latest()->get();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        if (!empty($validated['project_id'])) {
            auth()->user()->projects()->findOrFail($validated['project_id']);
        }

        $task = auth()->user()->tasks()->create($validated);

        auth()->user()->activityLogs()->create([
            'activity_type' => 'dibuat',
            'description' => 'Menambahkan tugas: ' . $task->title,
            'related_type' => 'task',
            'related_id' => $task->id,
        ]);

        if (!empty($validated['project_id'])) {
            return redirect()->route('projects.show', $validated['project_id'])
                ->with('success', 'Tugas berhasil ditambahkan!');
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $task = auth()->user()->tasks()
            ->with('subtasks')
            ->findOrFail($id);

        $projects = auth()->user()->projects()->latest()->get();

        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, $id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'status' => 'required|in:belum_mulai,sedang_dikerjakan,selesai',
            'project_id' => 'nullable|exists:projects,id',
            'return_project_id' => 'nullable|integer',
        ]);

        if (!empty($validated['project_id'])) {
            auth()->user()->projects()->findOrFail($validated['project_id']);
        }

        $returnProject = null;

        if (!empty($validated['return_project_id'])) {
            $returnProject = auth()->user()->projects()
                ->findOrFail($validated['return_project_id']);
        }

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'project_id' => $validated['project_id'] ?? null,
        ]);

        auth()->user()->activityLogs()->create([
            'activity_type' => 'diperbarui',
            'description' => 'Memperbarui tugas: ' . $task->title,
            'related_type' => 'task',
            'related_id' => $task->id,
        ]);

        if ($returnProject) {
            return redirect()->route('projects.show', $returnProject->id)
                ->with('success', 'Tugas berhasil diperbarui!');
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:belum_mulai,sedang_dikerjakan,selesai',
            'return_project_id' => 'nullable|integer',
        ]);

        $returnProject = null;

        if (!empty($validated['return_project_id'])) {
            $returnProject = auth()->user()->projects()
                ->findOrFail($validated['return_project_id']);

            if ($task->project_id != $returnProject->id) {
                abort(403);
            }
        }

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

        if ($returnProject) {
            return redirect()->route('projects.show', $returnProject->id)
                ->with('success', 'Status tugas berhasil diperbarui!');
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Status tugas berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $returnProjectId = $request->input('return_project_id');
        $taskTitle = $task->title;
        $taskId = $task->id;

        auth()->user()->activityLogs()->create([
            'activity_type' => 'dihapus',
            'description' => 'Menghapus tugas: ' . $taskTitle,
            'related_type' => 'task',
            'related_id' => $taskId,
        ]);

        $task->delete();

        if ($returnProjectId) {
            $project = auth()->user()->projects()
                ->findOrFail($returnProjectId);

            return redirect()->route('projects.show', $project->id)
                ->with('success', 'Tugas berhasil dihapus!');
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
