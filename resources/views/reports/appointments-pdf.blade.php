<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Appointments Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; }
        .header { margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 6px; }
        .meta { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 8px; vertical-align: top; }
        th { background: #eff6ff; text-align: left; }
        .qr img { width: 56px; height: 56px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Clinic Appointment Report</div>
        <div class="meta">Generated at: {{ $generatedAt }}</div>
        <div class="meta">Filters: Status {{ $filters['status'] ?: 'Any' }}, Date {{ $filters['from'] ?: 'Any' }} to {{ $filters['to'] ?: 'Any' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Doctor</th>
                <th>Patient</th>
                <th>Schedule</th>
                <th>Status</th>
                <th>Reason</th>
                <th>QR</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $row)
                <tr>
                    <td>{{ $row['appointment']->doctor->user->name }}</td>
                    <td>{{ $row['appointment']->patient->user->name }}</td>
                    <td>{{ $row['appointment']->appointment_date->format('M d, Y h:i A') }}</td>
                    <td>{{ ucfirst($row['appointment']->status->value) }}</td>
                    <td>{{ $row['appointment']->reason }}</td>
                    <td class="qr">
                        @if ($row['qr'])
                            <img src="{{ $row['qr'] }}" alt="QR">
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
