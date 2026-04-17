<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role->value) {
            'admin' => redirect()->route('admin.dashboard'),
            'doctor' => redirect()->route('doctor.dashboard'),
            default => redirect()->route('patient.dashboard'),
        };
    }

    public function admin(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalUsers' => \App\Models\User::count(),
                'totalAppointments' => Appointment::count(),
                'totalDoctors' => Doctor::count(),
                'totalPatients' => Patient::count(),
                'pendingAppointments' => Appointment::where('status', AppointmentStatus::Pending)->count(),
                'todayAppointments' => Appointment::whereDate('appointment_date', today())->count(),
                'completedThisMonth' => Appointment::where('status', AppointmentStatus::Completed)
                    ->whereMonth('appointment_date', now()->month)
                    ->whereYear('appointment_date', now()->year)
                    ->count(),
                'cancellationRate' => $this->calculateCancellationRate(),
            ],
            'appointmentsPerDoctor' => Doctor::withCount('appointments')
                ->with('user:id,name')
                ->orderByDesc('appointments_count')
                ->get()
                ->map(fn (Doctor $doctor) => [
                    'id' => $doctor->id,
                    'name' => $doctor->user->name,
                    'specialization' => $doctor->specialization,
                    'count' => $doctor->appointments_count,
                ]),
            'monthlyStats' => $this->monthlyStats(),
            'recentAppointments' => Appointment::with(['doctor.user:id,name', 'patient.user:id,name'])
                ->latest('appointment_date')
                ->take(8)
                ->get(),
        ]);
    }

    private function calculateCancellationRate(): string
    {
        $totalAppointments = Appointment::count();
        if ($totalAppointments === 0) {
            return '0%';
        }

        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();
        $rate = round(($cancelledAppointments / $totalAppointments) * 100, 1);

        return $rate . '%';
    }

    public function doctor(Request $request): Response
    {
        $doctor = $request->user()->doctor;

        abort_unless($doctor, 404);

        return Inertia::render('Doctor/Dashboard', [
            'stats' => [
                'totalAppointments' => $doctor->appointments()->count(),
                'pendingAppointments' => $doctor->appointments()->where('status', AppointmentStatus::Pending)->count(),
                'confirmedAppointments' => $doctor->appointments()->where('status', AppointmentStatus::Confirmed)->count(),
                'completedAppointments' => $doctor->appointments()->where('status', AppointmentStatus::Completed)->count(),
            ],
            'upcomingAppointments' => $doctor->appointments()
                ->with('patient.user:id,name,email')
                ->where('appointment_date', '>=', now())
                ->orderBy('appointment_date')
                ->take(10)
                ->get(),
            'monthlyStats' => $this->monthlyStats($doctor->id),
        ]);
    }

    public function patient(Request $request): Response
    {
        $patient = $request->user()->patient;

        abort_unless($patient, 404);

        return Inertia::render('Patient/Dashboard', [
            'stats' => [
                'totalAppointments' => $patient->appointments()->count(),
                'upcomingAppointments' => $patient->appointments()->where('appointment_date', '>=', now())->count(),
                'confirmedAppointments' => $patient->appointments()->where('status', AppointmentStatus::Confirmed)->count(),
                'completedAppointments' => $patient->appointments()->where('status', AppointmentStatus::Completed)->count(),
            ],
            'appointments' => $patient->appointments()
                ->with('doctor.user:id,name,email')
                ->latest('appointment_date')
                ->take(8)
                ->get(),
            'doctorDirectory' => Doctor::with('user:id,name,email')
                ->orderBy('specialization')
                ->get(),
        ]);
    }

    private function monthlyStats(?int $doctorId = null): array
    {
        return Appointment::query()
            ->when($doctorId, fn ($query) => $query->where('doctor_id', $doctorId))
            ->selectRaw("DATE_FORMAT(appointment_date, '%Y-%m') as month, COUNT(*) as total")
            ->where('appointment_date', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(fn ($row) => [
                'month' => Carbon::createFromFormat('Y-m', $row->month)->format('M Y'),
                'total' => $row->total,
            ])
            ->all();
    }
}
