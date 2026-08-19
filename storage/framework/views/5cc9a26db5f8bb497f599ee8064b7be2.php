

<?php $__env->startSection('title', 'Create Prescription'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create New Prescription</h3>
        <div class="card-tools">
            <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('backend.admin.prescriptions.store')); ?>" method="POST" id="prescriptionForm">
            <?php echo csrf_field(); ?>
            
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="customer_id" class="form-label">Customer (Inpatient/Outpatient) <span class="text-danger">*</span></label>
                    <select class="form-control select2 <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                            name="customer_id" id="customer_id" required>
                        <option value="">Select Customer</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($customer->id); ?>" <?php echo e(old('customer_id') == $customer->id ? 'selected' : ''); ?>>
                            <?php echo e($customer->name); ?> (<?php echo e(ucfirst($customer->customer_type)); ?>)
                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-6">
                    <label for="prescriber_id" class="form-label">Prescriber/Doctor <span class="text-danger">*</span></label>
                    <select class="form-control select2 <?php $__errorArgs = ['prescriber_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                            name="prescriber_id" id="prescriber_id" required>
                        <option value="">Select Prescriber</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $prescribers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescriber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($prescriber->id); ?>" <?php echo e(old('prescriber_id') == $prescriber->id ? 'selected' : ''); ?>>
                            <?php echo e($prescriber->name); ?> - <?php echo e($prescriber->clinic_name); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['prescriber_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-6">
                    <label for="issue_date" class="form-label">Issue Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control <?php $__errorArgs = ['issue_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           name="issue_date" value="<?php echo e(old('issue_date', now()->format('Y-m-d'))); ?>" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['issue_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-6">
                    <label for="expiry_date" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control <?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           name="expiry_date" value="<?php echo e(old('expiry_date')); ?>" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-6">
                    <label for="total_refills" class="form-label">Total Refills Allowed <span class="text-danger">*</span></label>
                    <input type="number" class="form-control <?php $__errorArgs = ['total_refills'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           name="total_refills" value="<?php echo e(old('total_refills', 0)); ?>" min="0" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['total_refills'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-12">
                    <label for="diagnosis" class="form-label">Diagnosis/Medical Condition</label>
                    <textarea class="form-control <?php $__errorArgs = ['diagnosis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              name="diagnosis" rows="2" placeholder="Enter patient diagnosis or medical condition"><?php echo e(old('diagnosis')); ?></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['diagnosis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              name="notes" rows="2"><?php echo e(old('notes')); ?></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mb-3 col-md-12">
                    <label class="form-label">Prescriber's E-Signature <span class="text-danger">*</span></label>
                    <div class="border rounded p-3" style="background-color: #f9f9f9;">
                        <canvas id="signaturePad" class="w-100 border rounded" style="border: 2px solid #dee2e6 !important; display: block; cursor: crosshair; background-color: white; min-height: 150px;"></canvas>
                        <small class="text-muted d-block mt-2">Sign in the box above by clicking and dragging your mouse</small>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-warning" id="clearSignature">
                                <i class="fas fa-trash"></i> Clear Signature
                            </button>
                        </div>
                    </div>
                    <input type="hidden" id="signatureData" name="e_signature" value="">
                    <div class="invalid-feedback d-block" id="signatureError" style="display: none;">
                        Please provide a signature for the prescription
                    </div>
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
                                <select class="form-control form-control-sm" id="items-0-medicine-id" name="items[0][medicine_id]" required>
                                    <option value="">-- Select Medicine --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($medicine->id); ?>"><?php echo e($medicine->name); ?> (<?php echo e($medicine->sku); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
$(document).ready(function() {
    let itemCount = 1;
    
    // Store HTML of initial row medicine select
    const initialSelectHTML = document.getElementById('items-0-medicine-id').outerHTML;
    
    console.log('Initial setup complete');

    // Initialize Signature Pad
    const canvas = document.getElementById('signaturePad');
    const signatureData = document.getElementById('signatureData');
    
    // Set canvas size to match display size
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext('2d').scale(ratio, ratio);
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    
    const signaturePad = new SignaturePad(canvas, {
        penColor: '#000000',
        minWidth: 1.5,
        maxWidth: 2.5,
    });

    // Clear Signature Button
    $('#clearSignature').click(function(e) {
        e.preventDefault();
        signaturePad.clear();
        signatureData.value = '';
    });

    // Add Item Button Click
    $(document).on('click', '#addItemBtn', function(e) {
        e.preventDefault();
        
        // Create new select HTML by replacing IDs
        let newSelectHTML = initialSelectHTML
            .replace(/items-0-medicine-id/g, 'items-' + itemCount + '-medicine-id')
            .replace(/items\[0\]/g, 'items[' + itemCount + ']')
            .replace(/id="items-\d+-medicine-id"/g, ''); // Remove ID from clones
        
        const newRow = '<tr class="item-row">' +
            '<td>' + newSelectHTML + '</td>' +
            '<td><input type="text" class="form-control form-control-sm" name="items[' + itemCount + '][dosage]" placeholder="e.g., 500mg" required></td>' +
            '<td><input type="text" class="form-control form-control-sm" name="items[' + itemCount + '][frequency]" placeholder="e.g., Twice daily"></td>' +
            '<td><input type="number" class="form-control form-control-sm" name="items[' + itemCount + '][quantity]" min="1" value="1" required></td>' +
            '<td><input type="text" class="form-control form-control-sm" name="items[' + itemCount + '][instructions]" placeholder="e.g., With food"></td>' +
            '<td><button type="button" class="btn btn-sm btn-danger removeItemBtn"><i class="fas fa-trash"></i></button></td>' +
            '</tr>';
        
        $('#itemsBody').append(newRow);
        console.log('New row ' + itemCount + ' added');
        
        itemCount++;
    });

    // Remove Item Button Click
    $(document).on('click', '.removeItemBtn', function(e) {
        e.preventDefault();
        const rowCount = $('#itemsBody tr').length;
        if (rowCount > 1) {
            $(this).closest('tr').remove();
        } else {
            alert('You must have at least one medicine in the prescription.');
        }
    });

    // Form validation
    $('#prescriptionForm').on('submit', function(e) {
        let isValid = true;
        
        // Check if signature is empty
        if (signaturePad.isEmpty()) {
            isValid = false;
            $('#signatureError').show();
        } else {
            signatureData.value = signaturePad.toDataURL('image/png');
            $('#signatureError').hide();
        }
        
        $('#itemsBody tr').each(function() {
            const medicineSelect = $(this).find('select[name*="medicine_id"]');
            const dosageInput = $(this).find('input[name*="dosage"]');
            const quantityInput = $(this).find('input[name*="quantity"]');

            if (!medicineSelect.val()) {
                isValid = false;
            }
            if (!dosageInput.val()) {
                isValid = false;
            }
            if (!quantityInput.val() || quantityInput.val() < 1) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            if (signaturePad.isEmpty()) {
                alert('Please provide a signature and fill in all required fields.');
            } else {
                alert('Please fill in all required fields: Medicine, Dosage, and Quantity.');
            }
        }
    });

    // Initialize Select2 for other dropdowns (not medicine selects)
    $('.select2').select2({
        allowClear: true,
        width: '100%'
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\create.blade.php ENDPATH**/ ?>