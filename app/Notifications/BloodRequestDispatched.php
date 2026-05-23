<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BloodRequestDispatched extends Notification
{
    use Queueable;

    protected $bloodRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(BloodRequest $bloodRequest)
    {
        $this->bloodRequest = $bloodRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚨 EMERGENCY COMMAND: Blood Request Dispatch')
            ->greeting('Hello ' . $notifiable->name)
            ->line('An emergency blood request has been approved by the Admin and dispatched to your hospital.')
            ->line('**Request ID:** #' . $this->bloodRequest->id)
            ->line('**Patient:** ' . $this->bloodRequest->patient_name)
            ->line('**Blood Group:** ' . $this->bloodRequest->blood_group)
            ->line('**Units:** ' . $this->bloodRequest->units_needed)
            ->line('This is a mandatory dispatch. Please prepare the units for pickup immediately.')
            ->action('View Request Details', route('hospital.requests'))
            ->line('Thank you for your cooperation in saving lives.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'request_id' => $this->bloodRequest->id,
            'blood_group' => $this->bloodRequest->blood_group,
            'units' => $this->bloodRequest->units_needed,
            'message' => "🚨 MANDATORY DISPATCH: #{$this->bloodRequest->id} for {$this->bloodRequest->blood_group} ({$this->bloodRequest->units_needed} units).",
            'type' => 'emergency_dispatch'
        ];
    }
}
