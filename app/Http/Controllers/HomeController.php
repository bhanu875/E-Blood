<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Hospital;
use App\Services\BloodStockService;
use App\Services\DonorMatchingService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isHospital()) {
                return redirect()->route('hospital.dashboard');
            }
        }

        $stats = [
            'total_donors' => Donor::count(),
            'total_hospitals' => Hospital::count(),
            'active_requests' => BloodRequest::pending()->count(),
            'lives_saved' => BloodRequest::where('status', 'fulfilled')->count() * 3,
        ];

        return view('home', compact('stats'));
    }

    public function search(Request $request)
    {
        $bloodGroup = $request->input('blood_group');
        $lat = $request->input('latitude');
        $lng = $request->input('longitude');
        $radius = $request->input('radius', 50);

        $donors = [];
        $hospitals = [];

        if ($bloodGroup) {
            $matchingService = app(DonorMatchingService::class);
            $donors = $matchingService->findMatchingDonors($bloodGroup, $lat, $lng, $radius);

            $stockService = app(BloodStockService::class);
            $hospitals = $stockService->searchAvailability($bloodGroup, $lat, $lng, $radius);
        }

        return view('search', compact('donors', 'hospitals', 'bloodGroup'));
    }
}
