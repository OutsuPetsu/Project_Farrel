<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $view = $user->role === 'pelanggan' ? 'notifications.customer' : 'notifications.index';
        return view($view, ['role' => $user->role, 'notifications' => $user->notifications()->latest()->paginate(20)]);
    }

    public function read(string $id): RedirectResponse
    {
        $notification = auth()->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->markAsRead();
        $url = $notification->data['url'] ?? route('notifications.index');
        return redirect()->to($url);
    }
}
