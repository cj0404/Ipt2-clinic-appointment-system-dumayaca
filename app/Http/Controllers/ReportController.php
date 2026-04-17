<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateAppointmentReportJob;
use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $this->filters($request);
        $query = $this->query($filters);

        return Inertia::render('Reports/Index', [
            'filters' => $filters,
            'appointments' => $query->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])->get(),
            'summary' => [
                'totalAppointments' => (clone $query)->count(),
                'appointmentsPerDoctor' => Appointment::query()
                    ->selectRaw('doctor_id, COUNT(*) as total')
                    ->with('doctor.user:id,name')
                    ->groupBy('doctor_id')
                    ->orderByDesc('total')
                    ->get()
                    ->map(fn ($row) => [
                        'doctor' => $row->doctor?->user?->name ?? 'Unknown',
                        'total' => $row->total,
                    ]),
                'monthlyStats' => Appointment::query()
                    ->selectRaw("DATE_FORMAT(appointment_date, '%Y-%m') as month, COUNT(*) as total")
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get()
                    ->map(fn ($row) => [
                        'month' => Carbon::createFromFormat('Y-m', $row->month)->format('M Y'),
                        'total' => $row->total,
                    ]),
            ],
        ]);
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->filters($request);
        $appointments = $this->query($filters)->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])->get();

        $rows = $appointments->map(function (Appointment $appointment) {
            $svg = QrCode::format('svg')->size(72)->generate(route('appointments.show', $appointment));

            return [
                'appointment' => $appointment,
                'qr' => 'data:image/svg+xml;base64,'.base64_encode($svg),
            ];
        });

        return Pdf::loadView('reports.appointments-pdf', [
            'appointments' => $rows,
            'generatedAt' => now()->format('M d, Y h:i A'),
            'filters' => $filters,
        ])->download('clinic-appointments-report.pdf');
    }

    public function queuePdf(Request $request): RedirectResponse
    {
        GenerateAppointmentReportJob::dispatch($this->filters($request), $request->user()->email);

        return back()->with('success', 'Report generation has been queued.');
    }

    public function preview(Request $request)
    {
        $filters = $this->filters($request);
        $appointments = $this->query($filters)->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])->get();

        return response()->json([
            'totalAppointments' => $appointments->count(),
            'appointments' => $appointments->take(50), // Limit for preview
            'filters' => $filters,
        ]);
    }

    private function filters(Request $request): array
    {
        return [
            'status' => $request->string('status')->toString(),
            'doctor_id' => $request->string('doctor_id')->toString(),
            'from' => $request->string('from')->toString(),
            'to' => $request->string('to')->toString(),
        ];
    }

    private function query(array $filters)
    {
        return Appointment::query()
            ->when($filters['status'], fn ($query, $status) => $query->where('status', $status))
            ->when($filters['doctor_id'], fn ($query, $doctorId) => $query->where('doctor_id', $doctorId))
            ->when($filters['from'], fn ($query, $from) => $query->whereDate('appointment_date', '>=', $from))
            ->when($filters['to'], fn ($query, $to) => $query->whereDate('appointment_date', '<=', $to));
    }
}
