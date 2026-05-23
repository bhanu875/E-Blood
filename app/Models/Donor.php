<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blood_group',
        'latitude',
        'longitude',
        'address',
        'city',
        'state',
        'last_donation_date',
        'is_available',
        'gender',
        'health_notes',
        'total_donations',
        'reputation_score',
        'last_active_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'last_donation_date' => 'date',
            'is_available' => 'boolean',
            'last_active_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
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

    // ── Eligibility Logic ─────────────────────────────

    /**
     * Check if donor is eligible to donate based on cooldown rules.
     * Male: 90 days, Female: 120 days
     */
    public function isEligible(): bool
    {
        if (!$this->last_donation_date) {
            return true;
        }

        $cooldownDays = $this->gender === 'female' ? 120 : 90;
        $nextEligibleDate = Carbon::parse($this->last_donation_date)->addDays($cooldownDays);

        return Carbon::now()->gte($nextEligibleDate);
    }

    /**
     * Get the next eligible date for donation.
     */
    public function nextEligibleDate(): ?Carbon
    {
        if (!$this->last_donation_date) {
            return null;
        }

        $cooldownDays = $this->gender === 'female' ? 120 : 90;
        return Carbon::parse($this->last_donation_date)->addDays($cooldownDays);
    }

    /**
     * Get remaining cooldown days.
     */
    public function cooldownDaysRemaining(): int
    {
        $nextDate = $this->nextEligibleDate();
        if (!$nextDate || Carbon::now()->gte($nextDate)) {
            return 0;
        }
        return Carbon::now()->diffInDays($nextDate);
    }

    public function campaignParticipants()
    {
        return $this->hasMany(CampaignParticipant::class);
    }

    // ── Scopes ────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByBloodGroup($query, string $bloodGroup)
    {
        return $query->where('blood_group', $bloodGroup);
    }

    public function scopeEligible($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('last_donation_date')
              ->orWhere(function ($q2) {
                  $q2->where('gender', '!=', 'female')
                     ->where('last_donation_date', '<=', Carbon::now()->subDays(90));
              })
              ->orWhere(function ($q2) {
                  $q2->where('gender', 'female')
                     ->where('last_donation_date', '<=', Carbon::now()->subDays(120));
              });
        });
    }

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
}
