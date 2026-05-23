<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBloodRequestFormRequest;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Hospital;
use App\Services\BloodStockService;
use App\Services\ChatbotService;
use App\Services\DonorMatchingService;
use App\Services\EmergencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    // ── Donor Search ──────────────────────────────────

    public function searchDonors(Request $request, DonorMatchingService $service): JsonResponse
    {
        $request->validate([
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric|min:1|max:500',
        ]);

        $donors = $service->findMatchingDonors(
            $request->blood_group,
            $request->latitude,
            $request->longitude,
            $request->input('radius', 50)
        );

        return response()->json([
            'success' => true,
            'data' => $donors->map(fn($d) => [
                'id' => $d->id,
                'name' => $d->user->name,
                'blood_group' => $d->blood_group,
                'city' => $d->city,
                'distance' => $d->distance ?? null,
                'match_score' => $d->match_score,
                'is_eligible' => $d->isEligible(),
                'total_donations' => $d->total_donations,
            ]),
            'count' => $donors->count(),
        ]);
    }

    // ── Emergency Request ─────────────────────────────

    public function emergencyRequest(StoreBloodRequestFormRequest $request, EmergencyService $service): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $bloodRequest = $service->createEmergencyRequest($data);

        return response()->json([
            'success' => true,
            'message' => 'Emergency request created. Notifications being dispatched.',
            'data' => $bloodRequest,
        ], 201);
    }

    // ── Blood Stock ───────────────────────────────────

    public function bloodStock(Request $request, BloodStockService $service): JsonResponse
    {
        $request->validate([
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric|min:1|max:500',
        ]);

        if ($request->blood_group) {
            $results = $service->searchAvailability(
                $request->blood_group,
                $request->latitude,
                $request->longitude,
                $request->input('radius', 50)
            );
        } else {
            $results = Hospital::with('bloodInventory')->get()->map(fn($h) => [
                'hospital' => $h->hospital_name,
                'city' => $h->city,
                'stock' => $h->bloodInventory->pluck('units_available', 'blood_group'),
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }

    // ── Heatmap Data ──────────────────────────────────

    public function heatmapData(): JsonResponse
    {
        $requests = BloodRequest::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('latitude', 'longitude', 'blood_group', 'urgency', 'created_at')
            ->latest()
            ->limit(500)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $requests,
        ]);
    }

    // ── QR Code Lookup ────────────────────────────────

    public function qrLookup(string $code): JsonResponse
    {
        $donation = Donation::where('qr_code', $code)
            ->with('donor.user', 'hospital')
            ->first();

        if (!$donation) {
            return response()->json(['success' => false, 'message' => 'Invalid QR code.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'qr_code' => $donation->qr_code,
                'blood_group' => $donation->blood_group,
                'donor_name' => $donation->donor->user->name,
                'hospital' => $donation->hospital->hospital_name,
                'donation_date' => $donation->donation_date->format('Y-m-d'),
                'expiry_date' => $donation->expiry_date?->format('Y-m-d'),
                'is_expired' => $donation->isExpired(),
                'status' => $donation->status,
            ],
        ]);
    }

    // ── Chatbot ───────────────────────────────────────

    public function chatbot(Request $request, ChatbotService $service): JsonResponse
    {
        $request->validate(['message' => 'required|string|max:500']);

        return response()->json([
            'success' => true,
            'response' => $service->getResponse($request->message),
        ]);
    }

    // ── Leaderboard ───────────────────────────────────

    public function leaderboard(): JsonResponse
    {
        $donors = \App\Models\Donor::with('user')
            ->orderByDesc('total_donations')
            ->limit(20)
            ->get()
            ->map(fn($d) => [
                'rank' => null,
                'name' => $d->user->name,
                'blood_group' => $d->blood_group,
                'total_donations' => $d->total_donations,
                'reputation_score' => $d->reputation_score,
                'city' => $d->city,
            ])
            ->values()
            ->map(function ($item, $index) {
                $item['rank'] = $index + 1;
                return $item;
            });

        return response()->json([
            'success' => true,
            'data' => $donors,
        ]);
    }
}
