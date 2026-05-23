<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBloodInventoryRequest;
use App\Models\Appointment;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Hospital;
use App\Services\BloodStockService;
use App\Services\EligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $hospital = $user->hospital;

        if (!$hospital) {
            return redirect()->route('hospital.profile')->with('info', 'Please complete your hospital profile.');
        }

        $stockService = app(BloodStockService::class);
        $stock = $stockService->getHospitalStock($hospital->id);

        $pendingRequests = BloodRequest::where('hospital_id', $hospital->id)
            ->pending()
            ->latest()
            ->limit(5)
            ->get();

        $upcomingAppointments = Appointment::where('hospital_id', $hospital->id)
            ->upcoming()
            ->with('donor.user')
            ->limit(10)
            ->get();

        $recentDonations = Donation::where('hospital_id', $hospital->id)
            ->latest()
            ->limit(5)
            ->get();

        $notifications = $user->unreadNotifications->take(5);

        return view('hospital.dashboard', compact('hospital', 'stock', 'pendingRequests', 'upcomingAppointments', 'recentDonations', 'notifications'));
    }

    public function profile()
    {
        $hospital = Auth::user()->hospital;
        return view('hospital.profile', compact('hospital'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'license_number' => 'nullable|string|max:100',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_number' => 'nullable|string|max:20',
            'emergency_number' => 'nullable|string|max:20',
            'operating_hours' => 'nullable|string|max:500',
            'is_blood_bank' => 'boolean',
        ]);

        $user = Auth::user();
        $validated['user_id'] = $user->id;

        if ($user->hospital) {
            $user->hospital->update($validated);
        } else {
            Hospital::create($validated);
        }

        return redirect()->route('hospital.dashboard')->with('success', 'Hospital profile updated!');
    }

    public function inventory()
    {
        $hospital = Auth::user()->hospital;
        $stockService = app(BloodStockService::class);
        $stock = $hospital ? $stockService->getHospitalStock($hospital->id) : [];

        return view('hospital.inventory', compact('stock', 'hospital'));
    }

    public function updateInventory(UpdateBloodInventoryRequest $request)
    {
        $hospital = Auth::user()->hospital;
        $stockService = app(BloodStockService::class);

        $stockService->updateStock(
            $hospital->id,
            $request->blood_group,
            $request->units_available
        );

        return back()->with('success', "Blood stock for {$request->blood_group} updated!");
    }

    public function requests()
    {
        $hospital = Auth::user()->hospital;
        $requests = BloodRequest::where('hospital_id', $hospital?->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('hospital.requests', compact('requests'));
    }

    public function appointments()
    {
        $hospital = Auth::user()->hospital;
        $appointments = Appointment::where('hospital_id', $hospital?->id)
            ->with('donor.user')
            ->latest()
            ->paginate(10);

        return view('hospital.appointments', compact('appointments'));
    }

    public function confirmAppointment(Appointment $appointment)
    {
        $hospital = Auth::user()->hospital;

        if ($appointment->hospital_id !== $hospital->id) {
            abort(403);
        }

        $appointment->update(['status' => 'confirmed']);
        return back()->with('success', 'Appointment confirmed.');
    }

    public function completeAppointment(Appointment $appointment)
    {
        $hospital = Auth::user()->hospital;

        if ($appointment->hospital_id !== $hospital->id) {
            abort(403);
        }

        $appointment->update(['status' => 'completed']);

        // Create donation record
        $donor = $appointment->donor;
        $donation = Donation::create([
            'donor_id' => $donor->id,
            'hospital_id' => $hospital->id,
            'blood_request_id' => $appointment->blood_request_id,
            'blood_group' => $donor->blood_group,
            'units' => 1,
            'status' => 'completed',
            'donation_date' => now(),
        ]);

        // Update donor record
        $eligibilityService = app(EligibilityService::class);
        $eligibilityService->recordDonation($donor);

        return back()->with('success', 'Donation recorded successfully! QR Code: ' . $donation->qr_code);
    }

    public function donations()
    {
        $hospital = Auth::user()->hospital;
        $donations = Donation::where('hospital_id', $hospital?->id)
            ->with('donor.user')
            ->latest()
            ->paginate(10);

        return view('hospital.donations', compact('donations'));
    }

    public function campaigns()
    {
        $hospital = Auth::user()->hospital;
        $campaigns = \App\Models\Campaign::where('hospital_id', $hospital?->id)->withCount('participants')->latest()->paginate(10);
        return view('hospital.campaigns', compact('campaigns'));
    }

    public function createCampaign()
    {
        return view('hospital.create-campaign');
    }

    public function storeCampaign(Request $request)
    {
        $hospital = Auth::user()->hospital;
        if (!$hospital) return back()->with('error', 'Profile required.');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location_address' => 'required|string|max:255',
            'target_units' => 'required|integer|min:1',
        ]);

        $validated['hospital_id'] = $hospital->id;
        \App\Models\Campaign::create($validated);

        return redirect()->route('hospital.campaigns')->with('success', 'Blood drive campaign created successfully!');
    }
}
