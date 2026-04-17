<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@clinic.test',
        ], [
            'name' => 'Clinic Admin',
            'role' => UserRole::Admin,
            'phone' => '09170000001',
            'password' => Hash::make('password'),
        ]);

        $doctorUser = User::updateOrCreate([
            'email' => 'doctor@clinic.test',
        ], [
            'name' => 'Dr. Camille Torres',
            'role' => UserRole::Doctor,
            'phone' => '09170000002',
            'password' => Hash::make('password'),
        ]);

        $doctor = Doctor::updateOrCreate([
            'user_id' => $doctorUser->id,
        ], [
            'specialization' => 'Cardiology',
            'license_number' => 'LIC-123456',
            'bio' => 'Focused on patient-centered cardiac care and preventive consultations.',
            'phone' => '09170000002',
            'consultation_fee' => '1500',
            'available_from' => '09:00',
            'available_to' => '17:00',
        ]);

        $patientUser = User::updateOrCreate([
            'email' => 'patient@clinic.test',
        ], [
            'name' => 'Mia Santos',
            'role' => UserRole::Patient,
            'phone' => '09170000003',
            'password' => Hash::make('password'),
        ]);

        $patient = Patient::updateOrCreate([
            'user_id' => $patientUser->id,
        ], [
            'phone' => '09170000003',
            'gender' => 'Female',
            'address' => 'Quezon City',
            'emergency_contact' => 'Noah Santos - 09178888888',
        ]);

        Appointment::updateOrCreate([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'reason' => 'Initial consultation',
        ], [
            'appointment_date' => now()->addDays(2),
            'status' => AppointmentStatus::Confirmed,
            'symptoms' => 'Shortness of breath and fatigue.',
            'notes' => 'Bring prior lab results.',
            'qr_token' => (string) Str::uuid(),
        ]);
    }
}
