<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));
        $tasks = collect();

        if ($query !== '') {
            $tasks = auth()->user()
                ->tasks()
                ->with('category')
                ->where('title', 'like', '%' . $query . '%')
                ->latest()
                ->get();
        }

        return view('search.index', compact('query', 'tasks'));
    }
}
