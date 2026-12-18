<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()
            ->projects()
            ->withCount('tasks')
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        auth()->user()->projects()->create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan!');
    }

    public function show($id)
    {
        $project = auth()->user()
            ->projects()
            ->with('tasks')
            ->findOrFail($id);

        $totalTugas = $project->tasks->count();

        $tugasSelesai = $project->tasks
            ->where('status', 'selesai')
            ->count();

        $tugasBelumSelesai = $totalTugas - $tugasSelesai;

        $persentase = $totalTugas > 0
            ? round(($tugasSelesai / $totalTugas) * 100)
            : 0;

        return view('projects.show', compact(
            'project',
            'totalTugas',
            'tugasSelesai',
            'tugasBelumSelesai',
            'persentase'
        ));
    }

    public function edit($id)
    {
        $project = auth()->user()->projects()->findOrFail($id);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = auth()->user()->projects()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:belum_mulai,sedang_berjalan,selesai',
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $project = auth()->user()->projects()->findOrFail($id);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }
}
