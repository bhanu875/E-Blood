<?php

namespace App\Listeners;

use App\Events\EmergencyRequestCreated;
use App\Jobs\ProcessEmergencyRequest;
use Illuminate\Contracts\Queue\ShouldQueue;

class HandleEmergencyRequest implements ShouldQueue
{
    public function handle(EmergencyRequestCreated $event): void
    {
        ProcessEmergencyRequest::dispatch($event->bloodRequest);
    }
}
