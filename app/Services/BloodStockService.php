<?php

namespace App\Services;

use App\Models\BloodInventory;
use App\Models\Hospital;

class BloodStockService
{
    /**
     * Update blood stock for a hospital.
     */
    public function updateStock(int $hospitalId, string $bloodGroup, int $units): BloodInventory
    {
        $inventory = BloodInventory::firstOrCreate(
            [
                'hospital_id' => $hospitalId,
                'blood_group' => $bloodGroup,
            ],
            [
                'units_available' => 0,
                'units_reserved' => 0,
            ]
        );

        $inventory->units_available += $units;
        
        // Ensure stock doesn't go below zero
        if ($inventory->units_available < 0) {
            $inventory->units_available = 0;
        }

        $inventory->last_updated_at = now();
        $inventory->save();

        return $inventory;
    }

    /**
     * Reserve units from stock.
     */
    public function reserveUnits(int $hospitalId, string $bloodGroup, int $units): bool
    {
        $inventory = BloodInventory::where('hospital_id', $hospitalId)
            ->where('blood_group', $bloodGroup)
            ->first();

        if (!$inventory || $inventory->effective_units < $units) {
            return false;
        }

        $inventory->increment('units_reserved', $units);
        return true;
    }

    /**
     * Release reserved units.
     */
    public function releaseUnits(int $hospitalId, string $bloodGroup, int $units): void
    {
        BloodInventory::where('hospital_id', $hospitalId)
            ->where('blood_group', $bloodGroup)
            ->decrement('units_reserved', $units);
    }

    /**
     * Get stock for a specific hospital.
     */
    public function getHospitalStock(int $hospitalId): array
    {
        $inventory = BloodInventory::where('hospital_id', $hospitalId)->get();

        $allGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $stock = [];

        foreach ($allGroups as $group) {
            $item = $inventory->firstWhere('blood_group', $group);
            $stock[$group] = [
                'available' => $item?->units_available ?? 0,
                'reserved' => $item?->units_reserved ?? 0,
                'effective' => $item?->effective_units ?? 0,
            ];
        }

        return $stock;
    }

    /**
     * Search blood availability across all hospitals.
     */
    public function searchAvailability(string $bloodGroup, ?float $lat = null, ?float $lng = null, float $radiusKm = 50): array
    {
        $query = Hospital::with(['bloodInventory' => function ($q) use ($bloodGroup) {
            $q->where('blood_group', $bloodGroup)
              ->where('units_available', '>', 0);
        }]);

        if ($lat && $lng) {
            $query->nearby($lat, $lng, $radiusKm);
        }

        $hospitals = $query->get()->filter(function ($hospital) use ($bloodGroup) {
            return $hospital->bloodInventory->isNotEmpty();
        });

        return $hospitals->map(function ($hospital) use ($bloodGroup, $lat, $lng) {
            $inv = $hospital->bloodInventory->first();
            
            $distance = $hospital->distance ?? null;
            if (!$distance && $lat && $lng && $hospital->latitude && $hospital->longitude) {
                $theta = $lng - $hospital->longitude;
                $dist = sin(deg2rad($lat)) * sin(deg2rad($hospital->latitude)) +  cos(deg2rad($lat)) * cos(deg2rad($hospital->latitude)) * cos(deg2rad($theta));
                $dist = acos($dist);
                $dist = rad2deg($dist);
                $distance = $dist * 60 * 1.1515 * 1.609344;
            }

            return [
                'hospital_id' => $hospital->id,
                'hospital_name' => $hospital->hospital_name,
                'address' => $hospital->address,
                'city' => $hospital->city,
                'distance' => $distance,
                'units_available' => $inv->units_available,
                'contact' => $hospital->contact_number,
                'latitude' => $hospital->latitude,
                'longitude' => $hospital->longitude,
            ];
        })->values()->toArray();
    }
}
