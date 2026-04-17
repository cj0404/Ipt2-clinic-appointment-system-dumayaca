<?php

namespace App\Jobs;

use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateAppointmentReportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $filters,
        public string $requestedBy,
    ) {
    }

    public function handle(): void
    {
        $appointments = Appointment::query()
            ->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])
            ->when($this->filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($this->filters['doctor_id'] ?? null, fn ($query, $doctorId) => $query->where('doctor_id', $doctorId))
            ->when($this->filters['from'] ?? null, fn ($query, $from) => $query->whereDate('appointment_date', '>=', $from))
            ->when($this->filters['to'] ?? null, fn ($query, $to) => $query->whereDate('appointment_date', '<=', $to))
            ->latest('appointment_date')
            ->get();

        $pdf = Pdf::loadView('reports.appointments-pdf', [
            'appointments' => $appointments->map(fn ($appointment) => [
                'appointment' => $appointment,
                'qr' => null,
            ]),
            'generatedAt' => now()->format('M d, Y h:i A'),
            'filters' => $this->filters,
        ])->output();

        Storage::disk('public')->put(
            'reports/appointment-report-'.now()->timestamp.'.pdf',
            $pdf
        );
    }
}
