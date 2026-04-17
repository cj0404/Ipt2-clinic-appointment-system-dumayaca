<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DoctorController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();

        $doctorsQuery = Doctor::query()
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->select('doctors.*', 'users.name')
            ->with('user:id,name,email')
            ->when($search, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('doctors.specialization', 'like', "%{$search}%")
                        ->orWhere('doctors.license_number', 'like', "%{$search}%")
                        ->where(function ($userQuery) use ($search) {
                            $userQuery
                                ->where('users.name', 'like', "%{$search}%")
                                ->orWhere('users.email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('users.name', 'asc')
            ->latest('doctors.created_at');

        $doctors = $doctorsQuery->get();

        return Inertia::render('Admin/Doctors/Index', [
            'filters' => [
                'search' => $search,
            ],
            'doctors' => $doctors,
        ]);
    }

    public function store(StoreDoctorRequest $request): JsonResponse
    {
        $doctor = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
                'role' => UserRole::Doctor,
                'password' => Hash::make($request->validated('password') ?: Str::password(12)),
            ]);

            return Doctor::create([
                'user_id' => $user->id,
                'specialization' => $request->validated('specialization'),
                'license_number' => $request->validated('license_number'),
                'bio' => $request->validated('bio'),
                'phone' => $request->validated('phone'),
                'consultation_fee' => $request->validated('consultation_fee'),
                'available_from' => $request->validated('available_from'),
                'available_to' => $request->validated('available_to'),
                'profile_photo_path' => $request->file('profile_photo')?->store('doctors', 'public'),
            ]);
        });

        return response()->json([
            'message' => 'Doctor created successfully.',
            'doctor' => $doctor->load('user:id,name,email'),
        ], 201);
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor): JsonResponse
    {
        DB::transaction(function () use ($request, $doctor) {
            $doctor->user->update([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'phone' => $request->validated('phone'),
            ]);

            $photoPath = $doctor->profile_photo_path;

            if ($request->hasFile('profile_photo')) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }

                $photoPath = $request->file('profile_photo')->store('doctors', 'public');
            }

            $doctor->update([
                'specialization' => $request->validated('specialization'),
                'license_number' => $request->validated('license_number'),
                'bio' => $request->validated('bio'),
                'phone' => $request->validated('phone'),
                'consultation_fee' => $request->validated('consultation_fee'),
                'available_from' => $request->validated('available_from'),
                'available_to' => $request->validated('available_to'),
                'profile_photo_path' => $photoPath,
            ]);
        });

        return response()->json([
            'message' => 'Doctor updated successfully.',
            'doctor' => $doctor->fresh()->load('user:id,name,email'),
        ]);
    }

    public function destroy(Doctor $doctor): JsonResponse
    {
        if ($doctor->profile_photo_path) {
            Storage::disk('public')->delete($doctor->profile_photo_path);
        }

        $doctor->user()->delete();

        return response()->json([
            'message' => 'Doctor removed successfully.',
        ]);
    }
}
