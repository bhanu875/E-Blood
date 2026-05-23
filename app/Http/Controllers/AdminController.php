<?php

namespace App\Http\Controllers;

use App\Models\BloodInventory;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\Rating;
use App\Models\User;
use App\Notifications\BloodRequestDispatched;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_donors' => Donor::count(),
            'total_hospitals' => Hospital::count(),
            'total_requests' => BloodRequest::count(),
            'pending_requests' => BloodRequest::pending()->count(),
            'fulfilled_requests' => BloodRequest::where('status', 'fulfilled')->count(),
            'emergency_requests' => BloodRequest::emergency()->count(),
            'total_donations' => Donation::where('status', 'completed')->count(),
        ];

        $recentRequests = BloodRequest::with('user', 'hospital')
            ->latest()
            ->limit(10)
            ->get();

        $recentDonors = Donor::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Blood group distribution
        $bloodGroupStats = Donor::selectRaw('blood_group, count(*) as count')
            ->groupBy('blood_group')
            ->pluck('count', 'blood_group')
            ->toArray();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentDonors', 'bloodGroupStats'));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->role) {
            $query->where('role', $request->role);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', "User {$user->name} has been " . ($user->is_active ? 'activated' : 'deactivated') . '.');
    }

    public function requests()
    {
        $requests = BloodRequest::with('user', 'hospital')
            ->latest()
            ->paginate(20);

        return view('admin.requests', compact('requests'));
    }

    public function updateRequestStatus(BloodRequest $bloodRequest, Request $request)
    {
        $status = $request->input('status');
        
        // If fulfilling, we must check and deduct stock from the hospital
        if ($status === 'fulfilled' && $bloodRequest->status !== 'fulfilled') {
            if (!$bloodRequest->hospital_id) {
                return back()->with('error', "Cannot fulfill a request that is not assigned to a hospital.");
            }

            $inventory = BloodInventory::where('hospital_id', $bloodRequest->hospital_id)
                ->where('blood_group', $bloodRequest->blood_group)
                ->first();

            if (!$inventory || $inventory->units_available < $bloodRequest->units_needed) {
                return back()->with('error', "Insufficient stock in {$bloodRequest->hospital->hospital_name} for blood group {$bloodRequest->blood_group}. Stock: " . ($inventory ? $inventory->units_available : 0) . " units.");
            }

            DB::transaction(function () use ($bloodRequest, $inventory) {
                // Deduct stock
                $inventory->decrement('units_available', $bloodRequest->units_needed);
                
                // Update request
                $bloodRequest->update([
                    'status' => 'fulfilled',
                    'fulfilled_at' => now()
                ]);

                // Notify Hospital (Command)
                $bloodRequest->hospital->user->notify(new BloodRequestDispatched($bloodRequest));
            });

            return back()->with('success', "Request #{$bloodRequest->id} has been fulfilled. Stock has been deducted and hospital notified.");
        }

        // Standard status update
        $bloodRequest->update(['status' => $status]);
        return back()->with('success', "Request #{$bloodRequest->id} status updated to {$status}.");
    }

    public function donations()
    {
        $donations = Donation::with('donor.user', 'hospital')
            ->latest()
            ->paginate(20);

        return view('admin.donations', compact('donations'));
    }

    public function leaderboard()
    {
        $topDonors = Donor::with('user')
            ->orderByDesc('total_donations')
            ->limit(20)
            ->get();

        return view('admin.leaderboard', compact('topDonors'));
    }

    public function campaigns()
    {
        $campaigns = \App\Models\Campaign::with('hospital')
            ->withCount('participants')
            ->latest()
            ->paginate(15);

        return view('admin.campaigns', compact('campaigns'));
    }

    public function createCampaign()
    {
        $hospitals = Hospital::all();
        return view('admin.create-campaign', compact('hospitals'));
    }

    public function storeCampaign(Request $request)
    {
        $validated = $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location_address' => 'required|string|max:255',
            'target_units' => 'required|integer|min:1',
        ]);

        \App\Models\Campaign::create($validated);

        return redirect()->route('admin.campaigns')->with('success', 'Blood drive campaign created and scheduled successfully!');
    }
}
