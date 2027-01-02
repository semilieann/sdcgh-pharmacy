@extends('backend.master')

@section('title', 'Appointments')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Appointment Requests</h3>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Requested</th>
                    <th>Patient</th>
                    <th>Contact</th>
                    <th>Preferred Schedule</th>
                    <th>Doctor</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->created_at->format('d M, Y h:i A') }}</td>
                        <td>{{ $appointment->full_name }}</td>
                        <td>
                            {{ $appointment->phone }}
                            @if($appointment->email)
                                <br>{{ $appointment->email }}
                            @endif
                        </td>
                        <td>{{ $appointment->preferred_date->format('d M, Y') }}<br>{{ $appointment->preferred_time }}</td>
                        <td>{{ $appointment->prescriber->name ?? 'Any available' }}</td>
                        <td style="white-space: pre-line;">{{ $appointment->reason }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No appointment requests yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
