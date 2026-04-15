@extends('backend.master')

@section('title', 'Create Prescription')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create New Prescription</h3>
        <div class="card-tools">
            <a href="{{ route('backend.admin.prescriptions.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('backend.admin.prescriptions.store') }}" method="POST" id="prescriptionForm">
            @csrf
            
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="customer_id" class="form-label">Customer (Inpatient/Outpatient) <span class="text-danger">*</span></label>
                    <select class="form-control select2 @error('customer_id') is-invalid @enderror" 
                            name="customer_id" id="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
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
                        <option value="{{ $prescriber->id }}" {{ old('prescriber_id') == $prescriber->id ? 'selected' : '' }}>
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
                           name="issue_date" value="{{ old('issue_date', now()->format('Y-m-d')) }}" required>
                    @error('issue_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="expiry_date" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                           name="expiry_date" value="{{ old('expiry_date') }}" required>
                    @error('expiry_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="total_refills" class="form-label">Total Refills Allowed <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('total_refills') is-invalid @enderror" 
                           name="total_refills" value="{{ old('total_refills', 0) }}" min="0" required>
                    @error('total_refills')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-12">
                    <label for="diagnosis" class="form-label">Diagnosis/Medical Condition <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('diagnosis') is-invalid @enderror" 
                              name="diagnosis" rows="2" placeholder="Enter patient diagnosis or medical condition" required>{{ old('diagnosis') }}</textarea>
                    @error('diagnosis')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              name="notes" rows="2">{{ old('notes') }}</textarea>
                    @error('notes')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <hr>

            <h5 class="mb-4">
                <i class="fas fa-pills"></i> <strong>Medicines</strong>
                <small class="text-muted">(Add all medicines you want to prescribe)</small>
                <button type="button" class="btn btn-sm btn-success float-end" id="addItemBtn">
                    <i class="fas fa-plus"></i> Add Another Medicine
                </button>
            </h5>

            <div class="alert alert-info d-none" id="emptyAlert">
                <i class="fas fa-info-circle"></i> Please add at least one medicine to the prescription.
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 35%">Medicine <span class="text-danger">*</span></th>
                            <th style="width: 15%">Dosage <span class="text-danger">*</span></th>
                            <th style="width: 15%">Frequency</th>
                            <th style="width: 12%">Quantity <span class="text-danger">*</span></th>
                            <th style="width: 15%">Instructions</th>
                            <th style="width: 8%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr class="item-row">
                            <td>
                                <select class="form-control form-control-sm medicine-select" name="items[0][medicine_id]" required>
                                    <option value="">-- Select Medicine --</option>
                                    @foreach ($medicines as $medicine)
                                    <option value="{{ $medicine->id }}" data-sku="{{ $medicine->sku }}" data-stock="{{ $medicine->quantity }}">
                                        {{ $medicine->name }} ({{ $medicine->sku }})
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[0][dosage]" 
                                       placeholder="e.g., 500mg" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[0][frequency]" 
                                       placeholder="e.g., Twice daily">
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
                                <button type="button" class="btn btn-sm btn-danger removeItemBtn" title="Remove medicine">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Prescription
                </button>
                <a href="{{ route('backend.admin.prescriptions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let itemCount = 1;
    const medicinesData = @json($medicines ?? []);

    // Initialize Select2 on existing selects
    initializeSelect2();

    function initializeSelect2() {
        $('.medicine-select').select2({
            placeholder: '-- Search & Select Medicine --',
            allowClear: true,
            width: '100%',
            matcher: function(params, data) {
                if ($.trim(params.term) === '') {
                    return data;
                }
                if (typeof data.text === 'undefined') {
                    return null;
                }
                const searchTerm = params.term.toLowerCase();
                if (data.text.toLowerCase().indexOf(searchTerm) > -1) {
                    return data;
                }
                return null;
            }
        });
    }

    $('#addItemBtn').click(function() {
        const medicineOptions = medicinesData.map(medicine => 
            `<option value="${medicine.id}" data-sku="${medicine.sku}" data-stock="${medicine.quantity}">
                ${medicine.name} (${medicine.sku})
            </option>`
        ).join();

        const newRow = `
            <tr class="item-row">
                <td>
                    <select class="form-control form-control-sm medicine-select" name="items[${itemCount}][medicine_id]" required>
                        <option value="">-- Select Medicine --</option>
                        ${medicineOptions}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="items[${itemCount}][dosage]" 
                           placeholder="e.g., 500mg" required>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="items[${itemCount}][frequency]" 
                           placeholder="e.g., Twice daily">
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
                    <button type="button" class="btn btn-sm btn-danger removeItemBtn" title="Remove medicine">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#itemsBody').append(newRow);
        itemCount++;
        
        // Initialize Select2 on the new select
        $('.medicine-select').last().select2({
            placeholder: '-- Search & Select Medicine --',
            allowClear: true,
            width: '100%'
        });
        
        attachRemoveHandler();
    });

    function attachRemoveHandler() {
        $('.removeItemBtn').off('click').on('click', function() {
            const rowCount = $('#itemsBody tr').length;
            if (rowCount > 1) {
                $(this).closest('tr').remove();
            } else {
                alert('You must have at least one medicine in the prescription.');
                return false;
            }
        });
    }

    // Initialize remove handlers
    attachRemoveHandler();

    // Initialize Select2 for basic dropdowns
    $('.select2').select2({
        allowClear: true,
        width: '100%'
    });

    // Form validation
    $('#prescriptionForm').on('submit', function(e) {
        const rowCount = $('#itemsBody tr').length;
        if (rowCount === 0) {
            e.preventDefault();
            alert('Please add at least one medicine to the prescription.');
            return false;
        }

        // Validate all required fields in rows
        let hasError = false;
        $('#itemsBody tr').each(function(index) {
            const medicineSelect = $(this).find('select[name*="medicine_id"]');
            const dosageInput = $(this).find('input[name*="dosage"]');
            const quantityInput = $(this).find('input[name*="quantity"]');

            if (!medicineSelect.val()) {
                medicineSelect.addClass('is-invalid');
                hasError = true;
            }
            if (!dosageInput.val()) {
                dosageInput.addClass('is-invalid');
                hasError = true;
            }
            if (!quantityInput.val() || quantityInput.val() < 1) {
                quantityInput.addClass('is-invalid');
                hasError = true;
            }
        });

        if (hasError) {
            e.preventDefault();
            alert('Please fill in all required fields in the medicines table.');
            return false;
        }
    });
});
</script>
@endpush
@endsection
