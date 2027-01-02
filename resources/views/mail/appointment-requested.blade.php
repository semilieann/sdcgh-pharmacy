<!DOCTYPE html>
<html>

<body style="font-family: Helvetica, Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2 style="color: #00466a;">New appointment request</h2>
    <p><strong>Patient:</strong> {{ $appointment->full_name }}</p>
    <p><strong>Phone:</strong> {{ $appointment->phone }}</p>
    <p><strong>Email:</strong> {{ $appointment->email ?? 'Not given' }}</p>
    <p><strong>Preferred schedule:</strong> {{ $appointment->preferred_date->format('l, d M Y') }}, {{ $appointment->preferred_time }}</p>
    <p><strong>Doctor:</strong> {{ $appointment->prescriber->name ?? 'Any available' }}</p>
    <p><strong>Reason:</strong><br>{!! nl2br(e($appointment->reason ?? 'Not given')) !!}</p>
    <p><a href="{{ route('backend.admin.appointments.index') }}">View all appointment requests</a></p>
    <p style="color: #888; font-size: 0.9em;">{{ readConfig('site_name') }}</p>
</body>

</html>
