<?php

namespace App\Events;

use App\Models\BloodRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmergencyRequestCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public BloodRequest $bloodRequest)
    {
    }
}
