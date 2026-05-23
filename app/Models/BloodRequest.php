<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hospital_id',
        'blood_group',
        'units_needed',
        'urgency',
        'status',
        'patient_name',
        'notes',
        'latitude',
        'longitude',
        'contact_number',
        'is_emergency',
        'needed_by',
        'fulfilled_at',
    ];

    protected function casts(): array
    {
        return [
            'is_emergency' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'needed_by' => 'datetime',
            'fulfilled_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function emergencyAlerts()
    {
        return $this->hasMany(EmergencyAlert::class);
    }

    // ── Scopes ────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeEmergency($query)
    {
        return $query->where('is_emergency', true);
    }

    public function scopeCritical($query)
    {
        return $query->where('urgency', 'critical');
    }
}
