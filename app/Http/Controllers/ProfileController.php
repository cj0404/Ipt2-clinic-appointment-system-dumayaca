<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user()->load(['doctor', 'patient']);

        return Inertia::render('Profile/Edit', [
            'profile' => [
                'user' => $user,
                'doctor' => $user->doctor,
                'patient' => $user->patient,
            ],
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $avatarPath = $request->file('avatar')?->store('profiles', 'public');

        if ($user->isPatient() && $user->patient) {
            $user->patient->update([
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'emergency_contact' => $validated['emergency_contact'] ?? null,
                'profile_photo_path' => $avatarPath ?? $user->patient->profile_photo_path,
            ]);
        }

        if ($user->isDoctor() && $user->doctor) {
            $user->doctor->update([
                'phone' => $validated['phone'] ?? null,
                'specialization' => $validated['specialization'],
                'license_number' => $validated['license_number'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'consultation_fee' => $validated['consultation_fee'] ?? null,
                'available_from' => $validated['available_from'] ?? null,
                'available_to' => $validated['available_to'] ?? null,
                'profile_photo_path' => $avatarPath ?? $user->doctor->profile_photo_path,
            ]);
        }

        return Redirect::route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user()->load(['doctor', 'patient']);

        Auth::logout();

        if ($user->doctor?->profile_photo_path) {
            Storage::disk('public')->delete($user->doctor->profile_photo_path);
        }

        if ($user->patient?->profile_photo_path) {
            Storage::disk('public')->delete($user->patient->profile_photo_path);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
