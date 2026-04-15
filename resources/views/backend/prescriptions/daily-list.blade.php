@extends('layouts.app')

@section('title', 'Daily Prescriptions Report')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-1">
                <i class="fas fa-file-prescription"></i> Daily Prescriptions Report
            </h1>
            <p class="text-muted">Prescriptions issued by each prescriber per day</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="prescriber_filter" class="form-label">Filter by Prescriber</label>
                    <select class="form-select" name="prescriber_id" id="prescriber_filter" onchange="this.form.submit()">
                        <option value="">All Prescribers</option>
                        @foreach($prescribers as $prescriber)
                            <option value="{{ $prescriber->id }}" 
                                {{-- request('prescriber_id') == $prescriber->id ? 'selected' : '' --}}>
                                {{ $prescriber->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" name="from_date" id="date_from" 
                           value="{{ request('from_date') }}" onchange="this.form.submit()">
                </div>

                <div class="col-md-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" name="to_date" id="date_to" 
                           value="{{ request('to_date') }}" onchange="this.form.submit()">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('prescriptions.daily-list') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-redo"></i> Reset Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Prescriptions Grouped by Date and Prescriber -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Prescriptions (Total: {{ $totalPrescriptions }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if($prescriptionsByDate->isEmpty())
                <div class="alert alert-info m-3">
                    <i class="fas fa-info-circle"></i> No prescriptions found for the selected filters.
                </div>
            @else
                @foreach($prescriptionsByDate as $date => $prescriberGroups)
                    <div class="border-bottom">
                        <!-- Date Header -->
                        <div class="bg-light p-3 border-bottom sticky-top" style="top: 0; z-index: 10;">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                                <span class="badge bg-primary float-end">
                                    {{ $prescriberGroups->sum(fn($items) => $items->count()) }} prescription{{ $prescriberGroups->sum(fn($items) => $items->count()) != 1 ? 's' : '' }}
                                </span>
                            </h6>
                        </div>

                        <!-- Prescriber Groups for this Date -->
                        @foreach($prescriberGroups as $prescriberName => $prescriptions)
                            <div class="table-responsive" style="border-bottom: 1px solid #dee2e6;">
                                <!-- Prescriber Header -->
                                <div class="p-3 bg-white">
                                    <h6 class="mb-2 text-primary">
                                        <i class="fas fa-user-md"></i> {{ $prescriberName }}
                                        <span class="badge bg-secondary ms-2">
                                            {{ $prescriptions->count() }} prescription{{ $prescriptions->count() != 1 ? 's' : '' }}
                                        </span>
                                    </h6>
                                </div>

                                <!-- Prescriptions Table -->
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 10%;">Rx No.</th>
                                            <th style="width: 15%;">Patient</th>
                                            <th style="width: 25%;">Medicines</th>
                                            <th style="width: 12%;">Diagnosis</th>
                                            <th style="width: 12%;">Status</th>
                                            <th style="width: 10%;">Refills</th>
                                            <th style="width: 12%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($prescriptions as $prescription)
                                            <tr>
                                                <td>
                                                    <strong>{{ $prescription->prescription_number }}</strong>
                                                </td>
                                                <td>
                                                    {{ $prescription->customer->name }}
                                                    @if($prescription->customer->phone)
                                                        <br><small class="text-muted">{{ $prescription->customer->phone }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @forelse($prescription->items as $item)
                                                        <div class="small mb-1">
                                                            <strong>{{ $item->medicine->name }}</strong><br>
                                                            Dosage: {{ $item->dosage }}
                                                            @if($item->frequency)
                                                                | {{ $item->frequency }}
                                                            @endif
                                                            | Qty: {{ $item->quantity }}
                                                        </div>
                                                    @empty
                                                        <span class="text-muted">No items</span>
                                                    @endforelse
                                                </td>
                                                <td>
                                                    @if($prescription->diagnosis)
                                                        <small>{{ Str::limit($prescription->diagnosis, 50) }}</small>
                                                    @else
                                                        <span class="text-muted text-center">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @switch($prescription->status)
                                                        @case('active')
                                                            <span class="badge bg-success">Active</span>
                                                            @break
                                                        @case('expired')
                                                            <span class="badge bg-danger">Expired</span>
                                                            @break
                                                        @case('dispensed')
                                                            <span class="badge bg-info">Dispensed</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">{{ ucfirst($prescription->status) }}</span>
                                                    @endswitch
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark">
                                                        {{ $prescription->total_refills }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('prescriptions.show', $prescription->id) }}" 
                                                           class="btn btn-outline-primary" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('prescriptions.edit', $prescription->id) }}" 
                                                           class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="POST" 
                                                              action="{{ route('prescriptions.destroy', $prescription->id) }}" 
                                                              style="display:inline;" 
                                                              onsubmit="return confirm('Delete this prescription?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    No prescriptions for this prescriber on this date.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Prescriptions</h5>
                    <h2 class="text-primary mb-0">{{ $totalPrescriptions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Active Prescriptions</h5>
                    <h2 class="text-success mb-0">{{ $activePrescriptions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Expired Prescriptions</h5>
                    <h2 class="text-danger mb-0">{{ $expiredPrescriptions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Unique Prescribers</h5>
                    <h2 class="text-info mb-0">{{ $uniquePrescriberCount }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5 !important;
    }
    
    .badge {
        font-size: 0.85rem;
        padding: 0.4rem 0.6rem;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
    }

    .sticky-top {
        position: sticky;
        top: 0;
    }
</style>
@endsection
