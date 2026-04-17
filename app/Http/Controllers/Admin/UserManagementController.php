<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->with(['doctor', 'patient'])
            ->when($search, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Users/Index', [
            'filters' => ['search' => $search],
            'users' => $users,
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', UserRole::class, 'in:admin,doctor,patient'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone' => $validated['phone'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $user->update($updateData);

        // Handle role change auto-create Doctor/Patient
        if ($validated['role'] === UserRole::Doctor->value && ! $user->doctor) {
            Doctor::create([
                'user_id' => $user->id,
                'specialization' => 'General Practice',
                'phone' => $user->phone,
            ]);
        }

        if ($validated['role'] === UserRole::Patient->value && ! $user->patient) {
            Patient::create([
                'user_id' => $user->id,
                'phone' => $user->phone,
            ]);
        }

        return response()->json([
            'message' => 'User updated successfully.',
            'user' => $user->fresh()->load(['doctor', 'patient']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['required', UserRole::class, 'in:admin,doctor,patient'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'phone' => $validated['phone'],
        ]);

        if ($validated['role'] === UserRole::Doctor) {
            Doctor::create([
                'user_id' => $user->id,
                'specialization' => 'General Practice',
                'phone' => $validated['phone'],
            ]);
        }

        if ($validated['role'] === UserRole::Patient) {
            Patient::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'],
            ]);
        }

        return response()->json([
            'message' => 'User created successfully.',
            'user' => $user->load(['doctor', 'patient']),
        ]);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'user' => $user->load(['doctor', 'patient']),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        // abort_if(auth()->id() === $user->id, 422, 'You cannot delete your own account.');

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully.',
        ]);
    }
}

