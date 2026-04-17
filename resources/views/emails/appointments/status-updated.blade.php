<x-mail::message>
# Appointment Update

Hi {{ $appointment->patient->user->name }},

Your appointment status has been updated.

- Doctor: {{ $appointment->doctor->user->name }}
- Schedule: {{ $appointment->appointment_date->format('M d, Y h:i A') }}
- New Status: {{ ucfirst($appointment->status->value) }}
- Notes: {{ $appointment->notes ?: 'No additional notes.' }}

<x-mail::button :url="route('appointments.show', $appointment)">
Open Appointment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
