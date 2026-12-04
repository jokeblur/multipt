<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LogicException;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        $user = $this->authenticatedUser($request);

        if (! $user->notifications()->whereKey($notification->getKey())->exists()) {
            abort(404);
        }

        $notification->markAsRead();
        $url = $notification->data['url'] ?? null;

        if (
            ! is_string($url)
            || ! Str::startsWith($url, '/')
            || Str::startsWith($url, '//')
            || str_contains($url, '\\')
            || preg_match('/[\x00-\x1F\x7F]/', $url) === 1
        ) {
            $url = route('notifications.index');
        }

        return redirect()->to($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->authenticatedUser($request)
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()->route('notifications.index')
            ->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new LogicException('An authenticated user is required to view notifications.');
        }

        return $user;
    }
}
