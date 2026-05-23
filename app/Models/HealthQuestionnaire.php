<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthQuestionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'is_eligible',
        'answers',
        'valid_until',
    ];

    protected $casts = [
        'answers' => 'array',
        'is_eligible' => 'boolean',
        'valid_until' => 'datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
