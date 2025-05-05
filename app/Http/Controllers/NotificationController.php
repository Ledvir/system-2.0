<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function get() {
        // return Notification::all();
        $unreadNotifications = Auth::user()->unreadNotifications;
        $currentDate = date('Y-m-d');

        foreach ($unreadNotifications as $notification) {
            if ($currentDate != $notification->created_at->toDateString()) {
                $notification->markAsRead();
            }
        }

        return Auth::user()->unreadNotifications;
    }
}
