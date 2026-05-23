<?php

namespace App\Services;

use App\Models\Donor;
use Illuminate\Support\Collection;

class DonorMatchingService
{
    /**
     * Find matching donors for a blood request.
     *
     * Matches based on:
     * - Blood group compatibility
     * - Availability
     * - Eligibility (cooldown rule)
     * - Distance (Haversine formula)
     * - Last active time (priority to recently active)
     *
     * @param string $bloodGroup
     * @param float|null $latitude
     * @param float|null $longitude
     * @param float $radiusKm
     * @param int $limit
     * @return Collection
     */
    public function findMatchingDonors(
        string $bloodGroup,
        ?float $latitude = null,
        ?float $longitude = null,
        float $radiusKm = 50,
        int $limit = 20
    ): Collection {
        $query = Donor::query()
            ->with('user')
            ->available()
            ->byBloodGroup($bloodGroup)
            ->eligible();

        // Apply distance filter if coordinates provided
        if ($latitude && $longitude) {
            $query->nearby($latitude, $longitude, $radiusKm);
        }

        $donors = $query->limit($limit * 2)->get();

        // Score and sort donors
        $scored = $donors->map(function (Donor $donor) use ($latitude, $longitude) {
            $score = $this->calculateScore($donor, $latitude, $longitude);
            $donor->match_score = $score;
            return $donor;
        });

        return $scored->sortByDesc('match_score')->take($limit)->values();
    }

    /**
     * Calculate a composite matching score for a donor.
     * Higher score = better match.
     */
    protected function calculateScore(Donor $donor, ?float $lat, ?float $lng): float
    {
        $score = 0;

        // Calculate distance in PHP if not set by DB
        if (!isset($donor->distance) && $lat && $lng && $donor->latitude && $donor->longitude) {
            $theta = $lng - $donor->longitude;
            $dist = sin(deg2rad($lat)) * sin(deg2rad($donor->latitude)) +  cos(deg2rad($lat)) * cos(deg2rad($donor->latitude)) * cos(deg2rad($theta));
            $dist = acos($dist);
            $dist = rad2deg($dist);
            $donor->distance = $dist * 60 * 1.1515 * 1.609344;
        }

        // Distance score (max 40 points) — closer = higher
        if ($lat && $lng && isset($donor->distance)) {
            $distanceScore = max(0, 40 - ($donor->distance * 0.8));
            $score += $distanceScore;
        } else {
            $score += 20; // Neutral score if no coordinates
        }

        // Availability score (20 points)
        if ($donor->is_available) {
            $score += 20;
        }

        // Recency score (max 20 points) — recently active donors get priority
        if ($donor->last_active_at) {
            $hoursSinceActive = now()->diffInHours($donor->last_active_at);
            $recencyScore = max(0, 20 - ($hoursSinceActive * 0.5));
            $score += $recencyScore;
        }

        // Reputation score (max 10 points)
        $score += min(10, $donor->reputation_score / 10);

        // Donation history score (max 10 points) — experienced donors
        $score += min(10, $donor->total_donations);

        return round($score, 2);
    }

    /**
     * Get compatible blood groups for a given blood group.
     * (Can receive from these groups)
     */
    public static function getCompatibleGroups(string $bloodGroup): array
    {
        $compatibility = [
            'A+'  => ['A+', 'A-', 'O+', 'O-'],
            'A-'  => ['A-', 'O-'],
            'B+'  => ['B+', 'B-', 'O+', 'O-'],
            'B-'  => ['B-', 'O-'],
            'AB+' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            'AB-' => ['A-', 'B-', 'AB-', 'O-'],
            'O+'  => ['O+', 'O-'],
            'O-'  => ['O-'],
        ];

        return $compatibility[$bloodGroup] ?? [$bloodGroup];
    }
}
