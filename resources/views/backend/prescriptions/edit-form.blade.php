@extends('backend.master')

@section('title', 'Edit Prescription')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Prescription #{{ $prescription->prescription_number }}</h3>
        <div class="card-tools">
            <a href="{{ route('backend.admin.prescriptions.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('backend.admin.prescriptions.update', $prescription) }}" method="POST" id="prescriptionForm">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="customer_id" class="form-label">Customer (Inpatient/Outpatient) <span class="text-danger">*</span></label>
                    <select class="form-control select2 @error('customer_id') is-invalid @enderror" 
                            name="customer_id" id="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id', $prescription->customer_id) == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ ucfirst($customer->customer_type) }})
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="prescriber_id" class="form-label">Prescriber/Doctor <span class="text-danger">*</span></label>
                    <select class="form-control select2 @error('prescriber_id') is-invalid @enderror" 
                            name="prescriber_id" id="prescriber_id" required>
                        <option value="">Select Prescriber</option>
                        @foreach ($prescribers as $prescriber)
                        <option value="{{ $prescriber->id }}" {{ old('prescriber_id', $prescription->prescriber_id) == $prescriber->id ? 'selected' : '' }}>
                            {{ $prescriber->name }} - {{ $prescriber->clinic_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('prescriber_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="issue_date" class="form-label">Issue Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('issue_date') is-invalid @enderror" 
                           name="issue_date" value="{{ old('issue_date', $prescription->issue_date->format('Y-m-d')) }}" required>
                    @error('issue_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="expiry_date" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                           name="expiry_date" value="{{ old('expiry_date', $prescription->expiry_date->format('Y-m-d')) }}" required>
                    @error('expiry_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="total_refills" class="form-label">Total Refills Allowed <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('total_refills') is-invalid @enderror" 
                           name="total_refills" value="{{ old('total_refills', $prescription->total_refills) }}" min="0" required>
                    @error('total_refills')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label class="form-label">Refills Used</label>
                    <input type="text" class="form-control" value="{{ $prescription->refills_used }}" disabled>
                </div>

                <div class="mb-3 col-md-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              name="notes" rows="2">{{ old('notes', $prescription->notes) }}</textarea>
                    @error('notes')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <hr>

            <h5 class="mb-3">
                <i class="fas fa-pills"></i> Prescription Items
                <button type="button" class="btn btn-sm btn-success float-end" id="addItemBtn">
                    <i class="fas fa-plus"></i> Add Medicine
                </button>
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Medicine <span class="text-danger">*</span></th>
                            <th>Dosage <span class="text-danger">*</span></th>
                            <th>Frequency</th>
                            <th>Quantity <span class="text-danger">*</span></th>
                            <th>Instructions</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        @forelse($prescription->items as $index => $item)
                        <tr class="item-row">
                            <td>
                                <select class="form-control form-control-sm medicine_id" name="items[{{ $index }}][medicine_id]" required>
                                    <option value="">Select Medicine</option>
                                    @foreach ($medicines as $medicine)
                                    <option value="{{ $medicine->id }}" {{ $item->medicine_id == $medicine->id ? 'selected' : '' }}>
                                        {{ $medicine->name }} ({{ $medicine->sku }})
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[{{ $index }}][dosage]" 
                                       value="{{ $item->dosage }}" placeholder="e.g., 500mg" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[{{ $index }}][frequency]" 
                                       value="{{ $item->frequency }}" placeholder="e.g., Once daily">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" name="items[{{ $index }}][quantity]" 
                                       value="{{ $item->quantity }}" min="1" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[{{ $index }}][instructions]" 
                                       value="{{ $item->instructions }}" placeholder="e.g., With food">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger removeItemBtn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr class="item-row">
                            <td>
                                <select class="form-control form-control-sm medicine_id" name="items[0][medicine_id]" required>
                                    <option value="">Select Medicine</option>
                                    @foreach ($medicines as $medicine)
                                    <option value="{{ $medicine->id }}">{{ $medicine->name }} ({{ $medicine->sku }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[0][dosage]" 
                                       placeholder="e.g., 500mg" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[0][frequency]" 
                                       placeholder="e.g., Once daily">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" name="items[0][quantity]" 
                                       min="1" value="1" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[0][instructions]" 
                                       placeholder="e.g., With food">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger removeItemBtn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Prescription
                </button>
                <a href="{{ route('backend.admin.prescriptions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let itemCount = {{ count($prescription->items) }};

    $('#addItemBtn').click(function() {
        const newRow = `
            <tr class="item-row">
                <td>
                    <select class="form-control form-control-sm medicine_id" name="items[${itemCount}][medicine_id]" required>
                        <option value="">Select Medicine</option>
                        @foreach ($medicines as $medicine)
                        <option value="{{ $medicine->id }}">{{ $medicine->name }} ({{ $medicine->sku }})</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="items[${itemCount}][dosage]" 
                           placeholder="e.g., 500mg" required>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="items[${itemCount}][frequency]" 
                           placeholder="e.g., Once daily">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm" name="items[${itemCount}][quantity]" 
                           min="1" value="1" required>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="items[${itemCount}][instructions]" 
                           placeholder="e.g., With food">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger removeItemBtn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#itemsBody').append(newRow);
        itemCount++;
        attachRemoveHandler();
    });

    function attachRemoveHandler() {
        $('.removeItemBtn').off('click').on('click', function() {
            $(this).closest('tr').remove();
        });
    }

    // Initialize remove handlers
    attachRemoveHandler();

    // Initialize select2 for dropdowns
    $('.select2').select2({
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
</section>
</content>
</invoke>