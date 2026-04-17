<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AppointmentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Appointment::class);

        $user = $request->user()->load(['doctor', 'patient']);
        $filters = [
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
            'doctor_id' => $request->string('doctor_id')->toString(),
            'from' => $request->string('from')->toString(),
            'to' => $request->string('to')->toString(),
        ];

        $appointments = Appointment::query()
            ->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])
            ->when($user->isDoctor(), fn ($query) => $query->where('doctor_id', $user->doctor->id))
            ->when($user->isPatient(), fn ($query) => $query->where('patient_id', $user->patient->id))
            ->when($filters['search'], function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('reason', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('doctor.user', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'], fn ($query, $status) => $query->where('status', $status))
            ->when($filters['doctor_id'], fn ($query, $doctorId) => $query->where('doctor_id', $doctorId))
            ->when($filters['from'], fn ($query, $from) => $query->whereDate('appointment_date', '>=', $from))
            ->when($filters['to'], fn ($query, $to) => $query->whereDate('appointment_date', '<=', $to))
            ->latest('appointment_date')
            ->get();

        $statsQuery = Appointment::query()
            ->when($user->isDoctor(), fn ($query) => $query->where('doctor_id', $user->doctor->id))
            ->when($user->isPatient(), fn ($query) => $query->where('patient_id', $user->patient->id));

        return Inertia::render('Appointments/Index', [
            'filters' => $filters,
            'appointments' => $appointments,
            'doctors' => Doctor::with('user:id,name,email')->orderBy('specialization')->get(),
            'patients' => $user->isAdmin() ? Patient::with('user:id,name,email')->orderByDesc('id')->get() : [],
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'pending' => (clone $statsQuery)->where('status', AppointmentStatus::Pending)->count(),
                'confirmed' => (clone $statsQuery)->where('status', AppointmentStatus::Confirmed)->count(),
                'completed' => (clone $statsQuery)->where('status', AppointmentStatus::Completed)->count(),
            ],
            'can' => [
                'create' => $user->can('create', Appointment::class),
                'manageAll' => $user->isAdmin(),
                'manageStatus' => $user->isDoctor() || $user->isAdmin(),
            ],
        ]);
    }

    public function adminIndex(Request $request): Response
    {
        $this->authorize('viewAny', Appointment::class);

        $filters = [
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
            'doctor_id' => $request->string('doctor_id')->toString(),
            'patient_id' => $request->string('patient_id')->toString(),
            'from' => $request->string('from')->toString(),
            'to' => $request->string('to')->toString(),
        ];

        $appointments = Appointment::query()
            ->whereHas('doctor.user')
            ->whereHas('patient.user')
            ->with(['doctor.user:id,name,email', 'patient.user:id,name,email'])
            ->when($filters['search'], function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('reason', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('doctor.user', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'], fn ($query, $status) => $query->where('status', $status))
            ->when($filters['doctor_id'], fn ($query, $doctorId) => $query->where('doctor_id', $doctorId))
            ->when($filters['patient_id'], fn ($query, $patientId) => $query->where('patient_id', $patientId))
            ->when($filters['from'], fn ($query, $from) => $query->whereDate('appointment_date', '>=', $from))
            ->when($filters['to'], fn ($query, $to) => $query->whereDate('appointment_date', '<=', $to))
            ->latest('appointment_date')
            ->paginate(25);

        $statsQuery = Appointment::query();

        return Inertia::render('Admin/Appointments/Index', [
            'filters' => $filters,
            'appointments' => $appointments,
            'doctors' => Doctor::with('user:id,name,email')->orderBy('specialization')->get(),
            'patients' => Patient::select('patients.*')->join('users', 'patients.user_id', '=', 'users.id')
                ->with('user:id,name,email')->orderBy('users.name')->get(),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'pending' => (clone $statsQuery)->where('status', AppointmentStatus::Pending)->count(),
                'confirmed' => (clone $statsQuery)->where('status', AppointmentStatus::Confirmed)->count(),
                'completed' => (clone $statsQuery)->where('status', AppointmentStatus::Completed)->count(),
            ],
        ]);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $user = $request->user()->load('patient');

        $appointment = Appointment::create([
            'doctor_id' => $request->validated('doctor_id'),
            'patient_id' => $user->isPatient() ? $user->patient->id : $request->validated('patient_id'),
            'appointment_date' => $request->validated('appointment_date'),
            'status' => $request->validated('status', AppointmentStatus::Pending->value),
            'reason' => $request->validated('reason'),
            'symptoms' => $request->validated('symptoms'),
            'notes' => $request->validated('notes'),
            'qr_token' => (string) Str::uuid(),
        ]);

        return response()->json([
            'message' => 'Appointment booked successfully.',
            'appointment' => $appointment->load(['doctor.user:id,name,email', 'patient.user:id,name,email']),
        ], 201);
    }

    public function show(Appointment $appointment): Response
{
    $this->authorize('view', $appointment);

    $appointment->load(['doctor.user:id,name,email', 'patient.user:id,name,email']);

    $qrSvg = QrCode::format('svg')->size(180)->generate(
        URL::signedRoute('appointments.show', ['appointment' => $appointment->id])
    );

    $user = request()->user();

    // Admin sees admin show page
    if ($user->isAdmin()) {
        return Inertia::render('Admin/Appointments/Show', [
            'appointment' => $appointment,
            'qrCode' => base64_encode($qrSvg),
        ]);
    }

    // Doctor + Patient see normal show page
    return Inertia::render('Appointments/Show', [
        'appointment' => $appointment,
        'qrCode' => base64_encode($qrSvg),
    ]);
}

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): JsonResponse
    {
        $appointment->update($request->validated());

        return response()->json([
            'message' => 'Appointment updated successfully.',
            'appointment' => $appointment->fresh()->load(['doctor.user:id,name,email', 'patient.user:id,name,email']),
        ]);
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        $this->authorize('delete', $appointment);

        $appointment->delete();

        return response()->json([
            'message' => 'Appointment deleted successfully.',
        ]);
    }
}
