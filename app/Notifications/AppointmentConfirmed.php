<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Appointment Confirmed - e-Blood')
            ->greeting('Your appointment has been confirmed!')
            ->line("**Hospital:** {$this->appointment->hospital->hospital_name}")
            ->line("**Date:** {$this->appointment->appointment_date->format('M d, Y')}")
            ->line("**Time:** {$this->appointment->time_slot}")
            ->line('Please arrive 10 minutes before your scheduled time.')
            ->action('View Appointment', url('/donor/appointments'))
            ->line('Thank you for being a lifesaver!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'appointment_confirmed',
            'appointment_id' => $this->appointment->id,
            'hospital_name' => $this->appointment->hospital->hospital_name,
            'date' => $this->appointment->appointment_date->format('Y-m-d'),
            'time' => $this->appointment->time_slot,
            'message' => 'Your donation appointment has been confirmed.',
        ];
    }
}
