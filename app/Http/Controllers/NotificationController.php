<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['notifications' => $request->user()->notifications()->latest()->get()]);
    }

    public function read(Request $request, Notification $notification)
    {
   
        abort_if($notification->user_id != $request->user()->id, 403);

        $notification->update(['is_read' => true]);

        return response()->json(['notification' => $notification]);
    }
}
