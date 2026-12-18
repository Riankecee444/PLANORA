<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $activities = auth()->user()
            ->activityLogs()
            ->latest()
            ->paginate(15);

        return view('activity-logs.index', compact('activities'));
    }

    public function store($type, $description, $relatedType = null, $relatedId = null)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity_type' => $type,
            'description' => $description,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
        ]);
    }
}
