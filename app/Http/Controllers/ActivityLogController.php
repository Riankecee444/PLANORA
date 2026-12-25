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
            ->get();

        $groupedActivities = $activities->groupBy(function ($item) {
            return $item->created_at->format('Y-m-d');
        });

        return view('activity-logs.index', compact('activities', 'groupedActivities'));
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

    public function destroy($id)
    {
        $activity = auth()->user()->activityLogs()->findOrFail($id);
        $activity->delete();

        return redirect()->route('activity-logs.index')
            ->with('success', 'Riwayat aktivitas berhasil dihapus.');
    }

    public function clear()
    {
        auth()->user()->activityLogs()->delete();

        return redirect()->route('activity-logs.index')
            ->with('success', 'Seluruh riwayat aktivitas berhasil dikosongkan.');
    }
}
