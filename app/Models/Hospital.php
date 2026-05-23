<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hospital_name',
        'license_number',
        'address',
        'city',
        'state',
        'latitude',
        'longitude',
        'contact_number',
        'emergency_number',
        'operating_hours',
        'is_blood_bank',
        'reputation_score',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_blood_bank' => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodInventory()
    {
        return $this->hasMany(BloodInventory::class);
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    // ── Scopes ────────────────────────────────────────

    public function scopeNearby($query, float $lat, float $lng, float $radiusKm = 50)
    {
        // Simple bounding box approximation for SQLite compatibility
        $latDelta = $radiusKm / 111.0;
        $lngDelta = $radiusKm / (111.0 * cos(deg2rad($lat)));

        return $query->whereNotNull('latitude')
                     ->whereNotNull('longitude')
                     ->whereBetween('latitude', [$lat - $latDelta, $lat + $latDelta])
                     ->whereBetween('longitude', [$lng - $lngDelta, $lng + $lngDelta]);
    }

    public function scopeBloodBanks($query)
    {
        return $query->where('is_blood_bank', true);
    }

    // ── Helpers ───────────────────────────────────────

    public function getStockForGroup(string $bloodGroup): int
    {
        $inventory = $this->bloodInventory()->where('blood_group', $bloodGroup)->first();
        return $inventory ? $inventory->units_available : 0;
    }
}
