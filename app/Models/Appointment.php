<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'hospital_id',
        'blood_request_id',
        'appointment_date',
        'time_slot',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'time_slot' => 'string',
        ];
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

    // ── Scopes ────────────────────────────────────────

    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
                     ->whereIn('status', ['pending', 'confirmed'])
                     ->orderBy('appointment_date')
                     ->orderBy('time_slot');
    }

    public function scopeForSlot($query, string $date, string $timeSlot, int $hospitalId)
    {
        return $query->where('appointment_date', $date)
                     ->where('time_slot', $timeSlot)
                     ->where('hospital_id', $hospitalId)
                     ->whereIn('status', ['pending', 'confirmed']);
    }
}
