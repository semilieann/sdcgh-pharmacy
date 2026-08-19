

<?php $__env->startSection('title', 'Edit Prescription'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Prescription #<?php echo e($prescription->prescription_number); ?></h3>
        <div class="card-tools">
            <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('backend.admin.prescriptions.update', $prescription)); ?>" method="POST" id="prescriptionForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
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
                        <option value="<?php echo e($customer->id); ?>" <?php echo e(old('customer_id', $prescription->customer_id) == $customer->id ? 'selected' : ''); ?>>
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
                        <option value="<?php echo e($prescriber->id); ?>" <?php echo e(old('prescriber_id', $prescription->prescriber_id) == $prescriber->id ? 'selected' : ''); ?>>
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
                           name="issue_date" value="<?php echo e(old('issue_date', $prescription->issue_date->format('Y-m-d'))); ?>" required>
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
                           name="expiry_date" value="<?php echo e(old('expiry_date', $prescription->expiry_date->format('Y-m-d'))); ?>" required>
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
                           name="total_refills" value="<?php echo e(old('total_refills', $prescription->total_refills)); ?>" min="0" required>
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

                <div class="mb-3 col-md-6">
                    <label class="form-label">Refills Used</label>
                    <input type="text" class="form-control" value="<?php echo e($prescription->refills_used); ?>" disabled>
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
                              name="notes" rows="2"><?php echo e(old('notes', $prescription->notes)); ?></textarea>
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
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="item-row">
                            <td>
                                <select class="form-control form-control-sm medicine_id" name="items[<?php echo e($index); ?>][medicine_id]" required>
                                    <option value="">Select Medicine</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($medicine->id); ?>" <?php echo e($item->medicine_id == $medicine->id ? 'selected' : ''); ?>>
                                        <?php echo e($medicine->name); ?> (<?php echo e($medicine->sku); ?>)
                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[<?php echo e($index); ?>][dosage]" 
                                       value="<?php echo e($item->dosage); ?>" placeholder="e.g., 500mg" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[<?php echo e($index); ?>][frequency]" 
                                       value="<?php echo e($item->frequency); ?>" placeholder="e.g., Once daily">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" name="items[<?php echo e($index); ?>][quantity]" 
                                       value="<?php echo e($item->quantity); ?>" min="1" required>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="items[<?php echo e($index); ?>][instructions]" 
                                       value="<?php echo e($item->instructions); ?>" placeholder="e.g., With food">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger removeItemBtn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr class="item-row">
                            <td>
                                <select class="form-control form-control-sm medicine_id" name="items[0][medicine_id]" required>
                                    <option value="">Select Medicine</option>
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
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-footer mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Prescription
                </button>
                <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    let itemCount = <?php echo e(count($prescription->items)); ?>;

    $('#addItemBtn').click(function() {
        const newRow = `
            <tr class="item-row">
                <td>
                    <select class="form-control form-control-sm medicine_id" name="items[${itemCount}][medicine_id]" required>
                        <option value="">Select Medicine</option>
                        <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($medicine->id); ?>"><?php echo e($medicine->name); ?> (<?php echo e($medicine->sku); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopPush(); ?>
</section>
</content>
</invoke>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\edit-form.blade.php ENDPATH**/ ?>