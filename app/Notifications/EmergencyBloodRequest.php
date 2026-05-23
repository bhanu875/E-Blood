<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmergencyBloodRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public BloodRequest $bloodRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $urgencyLabel = strtoupper($this->bloodRequest->urgency);

        return (new MailMessage)
            ->subject("[{$urgencyLabel}] Emergency Blood Request - {$this->bloodRequest->blood_group}")
            ->greeting('🚨 Emergency Blood Request!')
            ->line("**Blood Group Needed:** {$this->bloodRequest->blood_group}")
            ->line("**Units Needed:** {$this->bloodRequest->units_needed}")
            ->line("**Urgency:** {$urgencyLabel}")
            ->line("**Patient:** " . ($this->bloodRequest->patient_name ?? 'Not specified'))
            ->line("**Contact:** " . ($this->bloodRequest->contact_number ?? 'N/A'))
            ->when($this->bloodRequest->notes, function ($message) {
                return $message->line("**Notes:** {$this->bloodRequest->notes}");
            })
            ->action('Respond to Request', url('/donor/requests/' . $this->bloodRequest->id))
            ->line('Your timely response can save a life. Thank you!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'emergency_blood_request',
            'request_id' => $this->bloodRequest->id,
            'blood_group' => $this->bloodRequest->blood_group,
            'units_needed' => $this->bloodRequest->units_needed,
            'urgency' => $this->bloodRequest->urgency,
            'patient_name' => $this->bloodRequest->patient_name,
            'message' => "🚨 Emergency: {$this->bloodRequest->blood_group} blood needed urgently!",
        ];
    }
}
