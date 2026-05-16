<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Récupérer toutes les notifications de l'utilisateur
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Marquer toutes les notifications comme lues (optionnel)
        // $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('site.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        $notification->delete();

        return redirect()->back()->with('success', 'Notification supprimée avec succès.');
    }

    public function getUnreadCount()
    {
        $user = Auth::user();
        $count = $user->notifications()->whereNull('read_at')->count();

        return response()->json(['count' => $count]);
    }
}