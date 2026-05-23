<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Hospital;
use Illuminate\Http\Request;

class ReceiverController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $myRequests = BloodRequest::where('user_id', $user->id)
            ->with('hospital')
            ->latest()
            ->limit(5)
            ->get();

        $notifications = $user->unreadNotifications->take(5);

        return view('receiver.dashboard', compact('myRequests', 'notifications'));
    }
}
