<?php

namespace App\Providers;

use App\Events\EmergencyRequestCreated;
use App\Listeners\HandleEmergencyRequest;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     */
    protected $listen = [
        EmergencyRequestCreated::class => [
            HandleEmergencyRequest::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }
}
