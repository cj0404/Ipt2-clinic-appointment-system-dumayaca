<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();

        $patientsQuery = Patient::query()
            ->join('users', 'patients.user_id', '=', 'users.id')
            ->select('patients.*', 'users.name')
            ->with('user:id,name,email')
            ->when($search, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('patients.phone', 'like', "%{$search}%")
                        ->orWhere('patients.emergency_contact', 'like', "%{$search}%")
                        ->where(function ($userQuery) use ($search) {
                            $userQuery
                                ->where('users.name', 'like', "%{$search}%")
                                ->orWhere('users.email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('users.name', 'asc')
            ->latest('patients.created_at');

        $patients = $patientsQuery->get();

        return Inertia::render('Admin/Patients/Index', [
            'filters' => [
                'search' => $search,
            ],
            'patients' => $patients,
        ]);
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
                'role' => UserRole::Patient,
                'password' => Hash::make($request->validated('password') ?: Str::password(12)),
            ]);

            return Patient::create([
                'user_id' => $user->id,
                'phone' => $request->validated('phone'),
                'gender' => $request->validated('gender'),
                'date_of_birth' => $request->validated('date_of_birth'),
                'emergency_contact' => $request->validated('emergency_contact'),
                'address' => $request->validated('address'),
                'profile_photo_path' => $request->file('profile_photo')?->store('patients', 'public'),
            ]);
        });

        return response()->json([
            'message' => 'Patient created successfully.',
            'patient' => $patient->load('user:id,name,email'),
        ], 201);
    }

    public function update(UpdatePatientRequest $request, Patient $patient): JsonResponse
    {
        DB::transaction(function () use ($request, $patient) {
            $patient->user->update([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
            ]);

            $photoPath = $patient->profile_photo_path;

            if ($request->hasFile('profile_photo')) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }

                $photoPath = $request->file('profile_photo')->store('patients', 'public');
            }

            $patient->update([
                'phone' => $request->validated('phone'),
                'gender' => $request->validated('gender'),
                'date_of_birth' => $request->validated('date_of_birth'),
                'emergency_contact' => $request->validated('emergency_contact'),
                'address' => $request->validated('address'),
                'profile_photo_path' => $photoPath,
            ]);
        });

        return response()->json([
            'message' => 'Patient updated successfully.',
            'patient' => $patient->fresh()->load('user:id,name,email'),
        ]);
    }

    public function destroy(Patient $patient): JsonResponse
    {
        if ($patient->profile_photo_path) {
            Storage::disk('public')->delete($patient->profile_photo_path);
        }

        $patient->user()->delete();

        return response()->json([
            'message' => 'Patient removed successfully.',
        ]);
    }
}
