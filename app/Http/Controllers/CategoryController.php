<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        auth()->user()->categories()->create([
            'name' => $validated['name'],
            'color' => $validated['color'] ?? '#6658c9',
        ]);

        return redirect()->route('tasks.index', ['tab' => 'tambah'])
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $category = auth()->user()->categories()->findOrFail($id);
        $category->delete();

        return redirect()->route('tasks.index', ['tab' => 'tambah'])
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
