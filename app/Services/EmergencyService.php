<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\EmergencyAlert;
use App\Events\EmergencyRequestCreated;
use App\Notifications\EmergencyBloodRequest;
use Illuminate\Support\Facades\Log;

class EmergencyService
{
    protected DonorMatchingService $matchingService;

    public function __construct(DonorMatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    /**
     * Create an emergency blood request and dispatch notifications.
     */
    public function createEmergencyRequest(array $data): BloodRequest
    {
        $data['is_emergency'] = true;
        $data['urgency'] = $data['urgency'] ?? 'critical';
        $data['status'] = 'pending';

        $request = BloodRequest::create($data);

        // Dispatch event for async processing
        event(new EmergencyRequestCreated($request));

        return $request;
    }

    /**
     * Process emergency: find and notify matching donors + hospitals.
     */
    public function processEmergency(BloodRequest $request): array
    {
        $notifiedDonors = 0;
        $notifiedHospitals = 0;

        // Find matching donors
        $donors = $this->matchingService->findMatchingDonors(
            $request->blood_group,
            $request->latitude,
            $request->longitude,
            radiusKm: 100, // Wider radius for emergencies
            limit: 50
        );

        foreach ($donors as $donor) {
            try {
                $donor->user->notify(new EmergencyBloodRequest($request));

                EmergencyAlert::create([
                    'blood_request_id' => $request->id,
                    'notified_user_id' => $donor->user_id,
                    'channel' => 'database',
                    'status' => 'sent',
                ]);

                $notifiedDonors++;
            } catch (\Exception $e) {
                Log::error("Failed to notify donor {$donor->id}: " . $e->getMessage());
            }
        }

        // Notify nearby hospitals
        if ($request->latitude && $request->longitude) {
            $hospitals = Hospital::nearby($request->latitude, $request->longitude, 100)->get();
        } else {
            $hospitals = Hospital::bloodBanks()->limit(10)->get();
        }

        foreach ($hospitals as $hospital) {
            try {
                $hospital->user->notify(new EmergencyBloodRequest($request));

                EmergencyAlert::create([
                    'blood_request_id' => $request->id,
                    'notified_user_id' => $hospital->user_id,
                    'channel' => 'database',
                    'status' => 'sent',
                ]);

                $notifiedHospitals++;
            } catch (\Exception $e) {
                Log::error("Failed to notify hospital {$hospital->id}: " . $e->getMessage());
            }
        }

        Log::info("Emergency #{$request->id}: Notified {$notifiedDonors} donors, {$notifiedHospitals} hospitals");

        return [
            'request_id' => $request->id,
            'donors_notified' => $notifiedDonors,
            'hospitals_notified' => $notifiedHospitals,
        ];
    }
}
