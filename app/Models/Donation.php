<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'hospital_id',
        'blood_request_id',
        'blood_group',
        'units',
        'status',
        'donation_date',
        'expiry_date',
        'qr_code',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Donation $donation) {
            if (!$donation->qr_code) {
                $donation->qr_code = 'BLD-' . strtoupper(Str::random(12));
            }
            if (!$donation->expiry_date && $donation->donation_date) {
                // Blood units typically expire in 42 days
                $donation->expiry_date = $donation->donation_date->copy()->addDays(42);
            }
        });
    }

    // ── Relationships ─────────────────────────────────

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function bloodRequest()
    {
        return $this->belongsTo(BloodRequest::class);
    }

    // ── Helpers ───────────────────────────────────────

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getQrCodeUrl(): string
    {
        // Using Google Charts API for QR generation (no ext-gd needed)
        $data = urlencode(json_encode([
            'code' => $this->qr_code,
            'donor_id' => $this->donor_id,
            'blood_group' => $this->blood_group,
            'collected' => $this->donation_date?->format('Y-m-d'),
            'expires' => $this->expiry_date?->format('Y-m-d'),
        ]));

        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$data}";
    }
}
