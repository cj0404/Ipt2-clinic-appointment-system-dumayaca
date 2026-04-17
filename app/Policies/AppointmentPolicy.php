<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Doctor, UserRole::Patient], true);
    }

    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if ($user->role === UserRole::Doctor) {
            return $appointment->doctor?->user_id === $user->id;
        }

        return $appointment->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Patient], true);
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if ($user->role === UserRole::Doctor) {
            return $appointment->doctor?->user_id === $user->id;
        }

        return $appointment->patient?->user_id === $user->id
            && $appointment->status->value === 'pending';
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->role === UserRole::Admin
            || ($user->role === UserRole::Patient
                && $appointment->patient?->user_id === $user->id
                && $appointment->status->value === 'pending');
    }
}
