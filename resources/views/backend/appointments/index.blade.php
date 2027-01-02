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
                    <div><a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->phone) }}">{{ $item->phone }}</a></div>
                    @endif
                    @if ($item->email)
                    <div>{{ $item->email }}</div>
                    @endif
                </td>
                @if ($tab === 'questions')
                <td class="col-wide" data-label="Message"><div class="list-note">{{ $item->message }}</div>
                    @if ($canReply && $item->replied_at)
                    <div class="reply-sent">
                        <small>Replied {{ $item->replied_at->format('M d, Y h:i A') }}{{ $item->repliedBy ? ' by ' . $item->repliedBy->name : '' }}</small>
                        <div class="list-note">{{ $item->reply }}</div>
                    </div>
                    @elseif ($canReply && $item->email)
                    @php $key = "reply_{$item->id}"; @endphp
                    <details class="reply" @if ($errors->has($key)) open @endif>
                        <summary class="list-btn"><i class="fas fa-reply"></i> Reply by email</summary>
                        <form method="POST" action="{{ route('backend.admin.appointments.messages.reply', $item) }}">
                            @csrf
                            <label for="{{ $key }}">Your reply to {{ $item->email }}</label>
                            <textarea id="{{ $key }}" name="{{ $key }}" rows="5" maxlength="5000" required>{{ old($key) }}</textarea>
                            <button type="submit" class="list-btn">Send reply</button>
                        </form>
                    </details>
                    @elseif ($canReply)
                    <small class="reply-none">No email address was given. Please call or text instead.</small>
                    @endif
                </td>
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

@push('style')
<style>
    .reply,
    .reply-sent {
        margin-top: 12px;
    }

    .reply summary {
        cursor: pointer;
        list-style: none;
    }

    .reply summary::-webkit-details-marker {
        display: none;
    }

    .reply[open] summary {
        display: none;
    }

    .reply label {
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 400 !important;
        color: var(--muted);
        overflow-wrap: anywhere;
    }

    .reply textarea {
        display: block;
        width: 100%;
        margin-bottom: 10px;
        padding: 10px 12px;
        font-size: 16px;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 8px;
    }

    .reply-sent {
        padding: 10px 12px;
        background: var(--page);
        border-radius: 8px;
    }

    .reply-sent small,
    .reply-none {
        display: block;
        color: var(--muted);
    }

    .reply-none {
        margin-top: 8px;
    }
</style>
@endpush

@push('script')
<script>
    // One click sends one email
    document.querySelectorAll('.reply form').forEach((form) => {
        form.addEventListener('submit', () => form.querySelector('button').disabled = true);
    });
</script>
@endpush
