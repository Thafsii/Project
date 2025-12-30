<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Show notification form
     */
    public function index()
    {
        return view('admin.notifications.index');
    }

    /**
     * Send notification (session-based)
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:255',
            'type' => 'required|in:success,info,warning,error',
        ]);

        // Store notification in session
        session()->flash('system_notification', [
            'message' => $request->message,
            'type'    => $request->type,
        ]);

        return redirect()->back()->with('success', 'Notification sent successfully!');
    }
}
