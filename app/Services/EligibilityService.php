<?php

namespace App\Services;

use App\Models\Donor;
use Carbon\Carbon;

class EligibilityService
{
    /**
     * Check if a donor is eligible to donate.
     */
    public function isEligible(Donor $donor): bool
    {
        return $donor->isEligible();
    }

    /**
     * Get eligibility status with details.
     */
    public function getEligibilityStatus(Donor $donor): array
    {
        $isEligible = $donor->isEligible();
        $nextDate = $donor->nextEligibleDate();
        $daysRemaining = $donor->cooldownDaysRemaining();

        return [
            'is_eligible' => $isEligible,
            'last_donation_date' => $donor->last_donation_date?->format('Y-m-d'),
            'cooldown_days' => $donor->gender === 'female' ? 120 : 90,
            'days_remaining' => $daysRemaining,
            'next_eligible_date' => $nextDate?->format('Y-m-d'),
            'message' => $isEligible
                ? 'You are eligible to donate blood.'
                : "You need to wait {$daysRemaining} more days before your next donation.",
        ];
    }

    /**
     * Mark donor as having donated and update their record.
     */
    public function recordDonation(Donor $donor): void
    {
        $donor->update([
            'last_donation_date' => Carbon::now(),
            'total_donations' => $donor->total_donations + 1,
            'is_available' => false, // Auto mark unavailable after donation
        ]);
    }
}
