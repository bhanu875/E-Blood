<?php

namespace App\Jobs;

use App\Models\BloodRequest;
use App\Services\EmergencyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessEmergencyRequest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(public BloodRequest $bloodRequest)
    {
        $this->onQueue('emergencies');
    }

    public function handle(EmergencyService $emergencyService): void
    {
        $emergencyService->processEmergency($this->bloodRequest);
    }
}
