@extends('backend.master')

@section('title', 'Prescription Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Prescription #{{ $prescription->prescription_number }}</h3>
                <div class="card-tools">
                    @can('prescription_view')
                    <a href="{{ route('backend.admin.prescriptions.exportPdf', $prescription) }}" class="btn btn-sm btn-success" target="_blank">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    @endcan
                    @can('prescription_update')
                    <a href="{{ route('backend.admin.prescriptions.edit', $prescription) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    @endcan
                    <a href="{{ route('backend.admin.prescriptions.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Customer</h6>
                        <p class="mb-0">
                            <strong>{{ $prescription->customer->name }}</strong>
                            <br>
                            <small class="text-secondary">{{ ucfirst($prescription->customer->customer_type) }}</small>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Prescriber</h6>
                        <p class="mb-0">
                            <strong>{{ $prescription->prescriber->name }}</strong>
                            <br>
                            <small class="text-secondary">
                                Lic: {{ $prescription->prescriber->license_number }} | 
                                {{ $prescription->prescriber->clinic_name }}
                            </small>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <h6 class="text-muted">Issue Date</h6>
                        <p class="mb-0"><strong>{{ $prescription->issue_date->format('M d, Y') }}</strong></p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Expiry Date</h6>
                        <p class="mb-0"><strong>{{ $prescription->expiry_date->format('M d, Y') }}</strong></p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Status</h6>
                        <p class="mb-0">
                            @if($prescription->status === 'active' && $prescription->expiry_date < today())
                                <span class="badge bg-warning">Expired</span>
                            @else
                                <span class="badge bg-{{ match($prescription->status) { 'active' => 'success', 'expired' => 'warning', 'completed' => 'secondary', default => 'secondary' } }}">
                                    {{ ucfirst($prescription->status) }}
                                </span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Refills</h6>
                        <p class="mb-0">
                            <strong>{{ $prescription->refills_used }} / {{ $prescription->total_refills }}</strong>
                            <br>
                            <small class="badge bg-info">{{ $prescription->getRemainingRefills() }} left</small>
                        </p>
                    </div>
                </div>

                @if($prescription->notes)
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted">Notes</h6>
                    <p class="mb-0">{{ $prescription->notes }}</p>
                </div>
                @endif

                <hr>

                <h5 class="mb-3"><i class="fas fa-pills"></i> Prescribed Medicines</h5>

                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Qty</th>
                                <th>Instructions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prescription->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->medicine->name }}</strong>
                                    <br>
                                    <small class="text-secondary">{{ $item->medicine->sku }}</small>
                                </td>
                                <td>{{ $item->dosage }}</td>
                                <td>{{ $item->frequency ?? '-' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->instructions ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No items in prescription</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header bg-info">
                <h5 class="mb-0">Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Created At</h6>
                    <p class="mb-0">{{ $prescription->created_at->format('M d, Y - h:i A') }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Last Modified</h6>
                    <p class="mb-0">{{ $prescription->updated_at->format('M d, Y - h:i A') }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Prescription ID</h6>
                    <p class="mb-0 font-monospace">{{ $prescription->id }}</p>
                </div>

                @if($prescription->isValid())
                <div class="alert alert-success mb-0" role="alert">
                    <i class="fas fa-check-circle"></i> Prescription is valid and can be used
                </div>
                @else
                <div class="alert alert-warning mb-0" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> Prescription is expired or no refills remaining
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
