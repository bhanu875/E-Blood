<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloodRequestFormRequest;
use App\Models\BloodRequest;
use App\Models\Hospital;
use App\Services\EmergencyService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BloodRequestController extends Controller
{
    public function index()
    {
        $requests = BloodRequest::where('user_id', Auth::id())
            ->with('hospital')
            ->latest()
            ->paginate(10);

        return view('receiver.requests', compact('requests'));
    }

    public function create()
    {
        $hospitals = Hospital::all();
        return view('receiver.create-request', compact('hospitals'));
    }

    public function store(StoreBloodRequestFormRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->boolean('is_emergency')) {
            $emergencyService = app(EmergencyService::class);
            $bloodRequest = $emergencyService->createEmergencyRequest($data);
            return redirect()->route('receiver.requests')
                ->with('success', '🚨 Emergency request created! Nearby donors and hospitals are being notified.');
        }

        BloodRequest::create($data);
        return redirect()->route('receiver.requests')
            ->with('success', 'Blood request submitted successfully.');
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('hospital', 'donations.donor.user', 'emergencyAlerts');
        return view('receiver.show-request', compact('bloodRequest'));
    }

    public function cancel(BloodRequest $bloodRequest)
    {
        if ($bloodRequest->user_id !== Auth::id()) {
            abort(403);
        }

        $bloodRequest->update(['status' => 'cancelled']);
        return back()->with('success', 'Request cancelled.');
    }

    // Emergency page
    public function emergency()
    {
        if (!Auth::check()) {
            $guestUser = User::firstOrCreate(
                ['email' => 'guest@eblood.com'],
                [
                    'name' => 'Emergency Guest',
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'receiver',
                    'phone' => '0000000000'
                ]
            );
            Auth::login($guestUser);
        }

        $hospitals = Hospital::all();
        return view('emergency', compact('hospitals'));
    }

    public function submitEmergency(StoreBloodRequestFormRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['is_emergency'] = true;
        $data['urgency'] = 'critical';

        $emergencyService = app(EmergencyService::class);
        $result = $emergencyService->createEmergencyRequest($data);

        return redirect()->route('emergency')
            ->with('success', "🚨 Emergency alert dispatched! Request #{$result->id} created.");
    }
}
