<?php

namespace App\Jobs;

use App\Mail\AppointmentCreatedMail;
use App\Mail\AppointmentStatusUpdatedMail;
use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendAppointmentEmailJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $appointmentId,
        public string $type,
    ) {
    }

    public function handle(): void
    {
        $appointment = Appointment::with(['doctor.user', 'patient.user'])->findOrFail($this->appointmentId);

        $mailable = $this->type === 'created'
            ? new AppointmentCreatedMail($appointment)
            : new AppointmentStatusUpdatedMail($appointment);

        Mail::to($appointment->patient->user->email)->send($mailable);
    }
}
