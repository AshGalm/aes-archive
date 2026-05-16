<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function markRead(AppNotification $notification): RedirectResponse
    {
        $notification->update(['read_at' => now()]);

        return back()->with('status', 'تم تحديث حالة الإشعار.');
    }
}
