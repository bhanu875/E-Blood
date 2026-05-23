<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodInventory extends Model
{
    use HasFactory;

    protected $table = 'blood_inventory';

    protected $fillable = [
        'hospital_id',
        'blood_group',
        'units_available',
        'units_reserved',
        'expiry_date',
        'last_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'last_updated_at' => 'datetime',
        ];
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function getEffectiveUnitsAttribute(): int
    {
        return max(0, $this->units_available - $this->units_reserved);
    }
}
