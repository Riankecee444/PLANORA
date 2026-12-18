<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->get();

        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $allowedUrl = $notification->data['url'] ?? null;
        $redirectTo = $request->input('redirect_to');

        if ($allowedUrl && $redirectTo === $allowedUrl) {

            $parsedUrl = parse_url($allowedUrl);

            if ($parsedUrl !== false) {

                $path = $parsedUrl['path'] ?? '/';

                $host = $parsedUrl['host'] ?? null;

                $currentHost = $request->getHost();

                $allowedHosts = [
                    $currentHost,
                    'localhost',
                    '127.0.0.1'
                ];

                if (
                    str_starts_with($path, '/') &&
                    !str_starts_with($path, '//') &&
                    !str_contains($path, '\\') &&
                    (!$host || in_array($host, $allowedHosts, true))
                ) {
                    $destination = url($path);

                    if (!empty($parsedUrl['query'])) {
                        $destination .= '?' . $parsedUrl['query'];
                    }

                    return redirect()->to($destination);
                }
            }
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca!'
        );
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil dibaca!'
        );
    }
}
