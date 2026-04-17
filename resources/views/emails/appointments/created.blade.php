<x-mail::message>
# Appointment Confirmed

Hi {{ $appointment->patient->user->name }},

Your appointment has been created successfully.

- Doctor: {{ $appointment->doctor->user->name }}
- Specialization: {{ $appointment->doctor->specialization }}
- Schedule: {{ $appointment->appointment_date->format('M d, Y h:i A') }}
- Status: {{ ucfirst($appointment->status->value) }}
- Reason: {{ $appointment->reason }}

<x-mail::button :url="route('appointments.show', $appointment)">
View Appointment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
