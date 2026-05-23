<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\Hospital;
use App\Notifications\AppointmentConfirmed;
use App\Services\EligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $donor = $user->donor;

        $eligibilityService = app(EligibilityService::class);
        $eligibility = $donor ? $eligibilityService->getEligibilityStatus($donor) : null;

        $appointments = $donor ? $donor->appointments()->upcoming()->with('hospital')->get() : collect();
        $donations = $donor ? $donor->donations()->latest()->limit(5)->get() : collect();
        $notifications = $user->unreadNotifications->take(5);

        $nearbyRequests = collect();
        if ($donor && $donor->latitude && $donor->longitude) {
            $nearbyRequests = BloodRequest::pending()
                ->where('blood_group', $donor->blood_group)
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('donor.dashboard', compact('donor', 'eligibility', 'appointments', 'donations', 'notifications', 'nearbyRequests'));
    }

    public function profile()
    {
        $donor = Auth::user()->donor;
        return view('donor.profile', compact('donor'));
    }

    public function updateProfile(StoreDonorRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();
        $data['user_id'] = $user->id;
        $data['last_active_at'] = now();

        if ($user->donor) {
            $user->donor->update($data);
        } else {
            Donor::create($data);
        }

        return redirect()->route('donor.dashboard')->with('success', 'Profile updated successfully!');
    }

    public function toggleAvailability()
    {
        $donor = Auth::user()->donor;
        if ($donor) {
            $donor->update(['is_available' => !$donor->is_available, 'last_active_at' => now()]);
        }
        return back()->with('success', 'Availability updated!');
    }

    public function appointments()
    {
        $donor = Auth::user()->donor;
        $appointments = $donor ? $donor->appointments()->with('hospital')->latest()->paginate(10) : collect();
        $hospitals = Hospital::all();

        return view('donor.appointments', compact('appointments', 'hospitals'));
    }

    public function bookAppointment(StoreAppointmentRequest $request)
    {
        $donor = Auth::user()->donor;

        if (!$donor) {
            return back()->with('error', 'Please complete your donor profile first.');
        }

        // Check for valid health questionnaire
        $validQuestionnaire = \App\Models\HealthQuestionnaire::where('donor_id', $donor->id)
            ->where('is_eligible', true)
            ->where('valid_until', '>', now())
            ->exists();

        if (!$validQuestionnaire) {
            return redirect()->route('donor.questionnaire')->with('error', 'You must complete a health questionnaire before booking.');
        }

        // Check for overbooking (max 5 per slot per hospital)
        $existingCount = Appointment::forSlot(
            $request->appointment_date,
            $request->time_slot,
            $request->hospital_id
        )->count();

        if ($existingCount >= 5) {
            return back()->with('error', 'This time slot is fully booked. Please choose another.');
        }

        // Check if donor already has appointment on same date
        $hasExisting = Appointment::where('donor_id', $donor->id)
            ->where('appointment_date', $request->appointment_date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($hasExisting) {
            return back()->with('error', 'You already have an appointment on this date.');
        }

        $appointment = Appointment::create([
            'donor_id' => $donor->id,
            'hospital_id' => $request->hospital_id,
            'appointment_date' => $request->appointment_date,
            'time_slot' => $request->time_slot,
            'blood_request_id' => $request->blood_request_id,
            'notes' => $request->notes,
            'status' => 'confirmed',
        ]);

        Auth::user()->notify(new AppointmentConfirmed($appointment));

        return redirect()->route('donor.appointments')->with('success', 'Appointment booked successfully!');
    }

    public function cancelAppointment(Appointment $appointment)
    {
        $donor = Auth::user()->donor;

        if ($appointment->donor_id !== $donor->id) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled.');
    }

    public function donationHistory()
    {
        $donor = Auth::user()->donor;
        $donations = $donor ? $donor->donations()->with('hospital')->latest()->paginate(10) : collect();
        return view('donor.donations', compact('donations'));
    }

    public function requests()
    {
        $donor = Auth::user()->donor;
        $bloodGroup = $donor ? $donor->blood_group : null;

        $requests = BloodRequest::pending()
            ->when($bloodGroup, fn($q) => $q->where('blood_group', $bloodGroup))
            ->with('user', 'hospital')
            ->latest()
            ->paginate(10);

        return view('donor.requests', compact('requests', 'donor'));
    }

    public function showQuestionnaire()
    {
        $donor = Auth::user()->donor;
        if (!$donor) {
            return redirect()->route('donor.profile')->with('error', 'Complete your profile first.');
        }
        return view('donor.questionnaire');
    }

    public function submitQuestionnaire(Request $request)
    {
        $donor = Auth::user()->donor;
        $answers = $request->except('_token');
        
        // Simple logic: if any answer is 'yes' (for risk factors), they are ineligible temporarily
        $isEligible = true;
        foreach (['feeling_ill', 'antibiotics', 'tattoos', 'travel'] as $risk) {
            if ($request->input($risk) === 'yes') {
                $isEligible = false;
            }
        }

        \App\Models\HealthQuestionnaire::create([
            'donor_id' => $donor->id,
            'is_eligible' => $isEligible,
            'answers' => $answers,
            'valid_until' => now()->addHours(48),
        ]);

        if (!$isEligible) {
            return redirect()->route('donor.dashboard')->with('error', 'Based on your answers, you are currently ineligible to donate for health and safety reasons.');
        }

        return redirect()->route('donor.appointments')->with('success', 'Questionnaire completed! You can now book an appointment.');
    }

    public function campaigns()
    {
        $donor = Auth::user()->donor;
        $campaigns = \App\Models\Campaign::whereIn('status', ['upcoming', 'active'])->latest()->paginate(10);
        $myCampaigns = $donor ? $donor->campaignParticipants()->pluck('campaign_id')->toArray() : [];
        
        return view('donor.campaigns', compact('campaigns', 'myCampaigns'));
    }

    public function joinCampaign(\App\Models\Campaign $campaign)
    {
        $donor = Auth::user()->donor;
        if (!$donor) return back()->with('error', 'Profile required.');

        \App\Models\CampaignParticipant::firstOrCreate([
            'campaign_id' => $campaign->id,
            'donor_id' => $donor->id,
        ], ['status' => 'registered']);

        return back()->with('success', 'Successfully registered for the blood drive!');
    }
}
