@extends('backend.master')

@section('title', 'Notifications')

@php
    // Icon and color of each type
    $looks = [
        'expiring' => ['fa-clock', 'warn'],
        'low_stock' => ['fa-exclamation-triangle', 'warn'],
        'out_of_stock' => ['fa-box-open', 'bad'],
        'purchase_approval' => ['fa-clipboard-check', 'good'],
        'batch_approval_completed' => ['fa-check-circle', 'good'],
        'appointment' => ['fa-calendar-check', 'good'],
        'contact_message' => ['fa-envelope', 'good'],
    ];
@endphp

@section('content')
@include('backend.layouts.list-styles')
<div class="list-page">
    <div class="list-head">
        <h1>Notifications</h1>
        @if ($newCount)
        <form method="POST" action="{{ route('backend.admin.notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="list-btn"><i class="fas fa-check"></i> Mark all as read</button>
        </form>
        @endif
        @if ($allCount > $newCount)
        <form method="POST" action="{{ route('backend.admin.notifications.delete-read') }}" data-confirm="Delete all the notifications you have read?">
            @csrf
            @method('DELETE')
            <button type="submit" class="list-link">Delete read</button>
        </form>
        @endif
    </div>

    @if ($needsUpdate)
    <p class="list-tag warn">Alerts for appointments and messages are not being saved yet because the database needs an update.</p>
    @endif

    <nav class="list-tabs">
        <a href="{{ route('backend.admin.notifications.list') }}" @class(['active' => $tab === 'all'])>All ({{ $allCount }})</a>
        <a href="{{ route('backend.admin.notifications.list', ['tab' => 'new']) }}" @class(['active' => $tab === 'new'])>New ({{ $newCount }})</a>
    </nav>

    @forelse ($notifications as $notification)
    @php [$icon, $tone] = $looks[$notification->type] ?? ['fa-bell', '']; @endphp
    <article @class(['note', 'is-new' => !$notification->is_read])>
        <span class="note-icon list-tag {{ $tone }}"><i class="fas {{ $icon }}"></i></span>
        <div class="note-body">
            <strong>{{ $notification->title }}</strong>
            @if (!$notification->is_read)
            <span class="list-tag good">New</span>
            @endif
            <p>{{ $notification->message }}</p>
            <small>{{ $notification->created_at->format('M d, Y h:i A') }}</small>
            <div class="note-actions">
                <form method="POST" action="{{ route('backend.admin.notifications.click', $notification->id) }}">
                    @csrf
                    <button type="submit" class="list-link">Open</button>
                </form>
                @if (!$notification->is_read)
                <form method="POST" action="{{ route('backend.admin.notifications.mark-as-read', $notification->id) }}">
                    @csrf
                    <button type="submit" class="list-link">Mark as read</button>
                </form>
                @endif
                <form method="POST" action="{{ route('backend.admin.notifications.delete', $notification->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="list-link note-delete" aria-label="Delete"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </article>
    @empty
    <p class="note-empty">{{ $tab === 'new' ? 'Nothing new.' : 'No notifications. Nothing needs attention right now.' }}</p>
    @endforelse

    <div class="list-foot">{{ $notifications->links() }}</div>
</div>
@endsection

@push('style')
<style>
    .note {
        display: flex;
        gap: 12px;
        max-width: 860px;
        margin-bottom: 12px;
        padding: 14px;
        background: var(--surface);
        border: 1px solid transparent;
        border-radius: 12px;
    }

    .note.is-new {
        border-color: var(--accent);
    }

    .note .note-icon {
        display: flex;
        flex: 0 0 44px;
        align-items: center;
        justify-content: center;
        height: 44px;
        font-size: 18px;
        border-radius: 50%;
    }

    .note-body {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .note-body p {
        margin: 4px 0;
    }

    .note-body small {
        font-size: 13px;
        color: var(--muted);
    }

    .note-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .list-page .note-delete {
        color: var(--danger);
    }

    .note-empty {
        padding: 32px 14px;
        color: var(--muted);
        text-align: center;
        background: var(--surface);
        border-radius: 12px;
    }

    /* Two buttons do not fit beside the title on a phone */
    @media (max-width: 575.98px) {
        .list-head h1 {
            flex-basis: 100%;
        }
    }
</style>
@endpush

@push('script')
<script>
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
</script>
@endpush
