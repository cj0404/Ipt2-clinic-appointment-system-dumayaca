<?php

namespace App\Observers;

use App\Jobs\SendAppointmentEmailJob;
use App\Models\Appointment;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        SendAppointmentEmailJob::dispatch($appointment->id, 'created');
    }

    public function updated(Appointment $appointment): void
    {
        if ($appointment->wasChanged(['status', 'appointment_date'])) {
            SendAppointmentEmailJob::dispatch($appointment->id, 'updated');
        }
    }
}
