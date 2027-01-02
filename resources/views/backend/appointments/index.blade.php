@extends('backend.master')

@section('title', 'Appointments')

@section('content')
@include('backend.layouts.list-styles')
<div class="list-page">
    <div class="list-head">
        <h1>{{ $tab === 'questions' ? 'Messages' : 'Appointment Requests' }}</h1>
    </div>

    @if (is_null($questionCount))
    <p class="list-tag warn">Contact messages are not being saved yet because the database needs an update. They still go to your email.</p>
    @else
    <nav class="list-tabs">
        <a href="{{ route('backend.admin.appointments.index') }}" class="{{ $tab === 'appointments' ? 'active' : '' }}">Appointments ({{ $appointmentCount }})</a>
        <a href="{{ route('backend.admin.appointments.index', ['tab' => 'questions']) }}" class="{{ $tab === 'questions' ? 'active' : '' }}">Messages ({{ $questionCount }})</a>
    </nav>
    @endif

    <table class="list-table dataTable no-footer">
        <thead>
            <tr>
                <th class="sorting_disabled">{{ $tab === 'questions' ? 'From' : 'Patient' }}</th>
                <th class="sorting_disabled">Contact</th>
                @if ($tab === 'questions')
                <th class="sorting_disabled">Message</th>
                <th class="sorting_disabled">Sent</th>
                @else
                <th class="sorting_disabled">Preferred Schedule</th>
                <th class="sorting_disabled">Doctor</th>
                <th class="sorting_disabled">Reason</th>
                <th class="sorting_disabled">Requested</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $item)
            @php $name = $tab === 'questions' ? $item->name : $item->full_name; @endphp
            <tr>
                <td class="col-main">
                    <div class="list-media">
                        <span class="list-initial">{{ mb_strtoupper(mb_substr(trim($name), 0, 1)) }}</span>
                        <strong>{{ $name }}</strong>
                    </div>
                </td>
                <td class="col-wide" data-label="Contact">
                    @if ($item->phone)
                    <div>{{ $item->phone }}</div>
                    @endif
                    @if ($item->email)
                    <div>{{ $item->email }}</div>
                    @endif
                </td>
                @if ($tab === 'questions')
                <td class="col-wide" data-label="Message"><div class="list-note">{{ $item->message }}</div></td>
                <td class="col-wide" data-label="Sent">{{ $item->created_at->format('M d, Y h:i A') }}</td>
                @else
                <td data-label="Preferred Schedule">{{ $item->preferred_date->format('M d, Y') }}<br>{{ $item->preferred_time }}</td>
                <td data-label="Doctor">{{ $item->prescriber->name ?? 'Any available' }}</td>
                <td class="col-wide" data-label="Reason"><div class="list-note">{{ $item->reason ?: '-' }}</div></td>
                <td class="col-wide" data-label="Requested">{{ $item->created_at->format('M d, Y h:i A') }}</td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="6" class="dataTables_empty">{{ $tab === 'questions' ? 'No messages yet.' : 'No appointment requests yet.' }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="list-foot">{{ $requests->links() }}</div>
</div>
@endsection
