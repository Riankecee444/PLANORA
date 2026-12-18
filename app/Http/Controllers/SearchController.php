<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        $tasks = collect();
        $projects = collect();

        if ($query !== '') {
            $tasks = auth()->user()
                ->tasks()
                ->where('title', 'like', '%' . $query . '%')
                ->latest()
                ->get();

            $projects = auth()->user()
                ->projects()
                ->where('name', 'like', '%' . $query . '%')
                ->latest()
                ->get();
        }

        return view('search.index', compact(
            'query',
            'tasks',
            'projects'
        ));
    }
}
