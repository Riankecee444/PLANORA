<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subtask;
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

        return back()->with('success', 'Subtugas berhasil ditambahkan!');
    }

    public function update($id)
    {
        $subtask = Subtask::whereHas('task', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $subtask->update([
            'is_completed' => !$subtask->is_completed,
        ]);

        return back()->with('success', 'Status subtugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $subtask = Subtask::whereHas('task', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $subtask->delete();

        return back()->with('success', 'Subtugas berhasil dihapus!');
    }
}
