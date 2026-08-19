

<?php $__env->startSection('title', 'Prescription Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Prescription #<?php echo e($prescription->prescription_number); ?></h3>
                <div class="card-tools">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('prescription_view')): ?>
                    <a href="<?php echo e(route('backend.admin.prescriptions.exportPdf', $prescription)); ?>" class="btn btn-sm btn-success" target="_blank">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('prescription_update')): ?>
                    <a href="<?php echo e(route('backend.admin.prescriptions.edit', $prescription)); ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('backend.admin.prescriptions.index')); ?>" class="btn btn-sm btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Customer</h6>
                        <p class="mb-0">
                            <strong><?php echo e($prescription->customer->name); ?></strong>
                            <br>
                            <small class="text-secondary"><?php echo e(ucfirst($prescription->customer->customer_type)); ?></small>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Prescriber</h6>
                        <p class="mb-0">
                            <strong><?php echo e($prescription->prescriber->name); ?></strong>
                            <br>
                            <small class="text-secondary">
                                Lic: <?php echo e($prescription->prescriber->license_number); ?> | 
                                <?php echo e($prescription->prescriber->clinic_name); ?>

                            </small>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <h6 class="text-muted">Issue Date</h6>
                        <p class="mb-0"><strong><?php echo e($prescription->issue_date->format('M d, Y')); ?></strong></p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Expiry Date</h6>
                        <p class="mb-0"><strong><?php echo e($prescription->expiry_date->format('M d, Y')); ?></strong></p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Status</h6>
                        <p class="mb-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->status === 'active' && $prescription->expiry_date < today()): ?>
                                <span class="badge bg-warning">Expired</span>
                            <?php else: ?>
                                <span class="badge bg-<?php echo e(match($prescription->status) { 'active' => 'success', 'expired' => 'warning', 'completed' => 'secondary', default => 'secondary' }); ?>">
                                    <?php echo e(ucfirst($prescription->status)); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted">Refills</h6>
                        <p class="mb-0">
                            <strong><?php echo e($prescription->refills_used); ?> / <?php echo e($prescription->total_refills); ?></strong>
                            <br>
                            <small class="badge bg-info"><?php echo e($prescription->getRemainingRefills()); ?> left</small>
                        </p>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->notes): ?>
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted">Notes</h6>
                    <p class="mb-0"><?php echo e($prescription->notes); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($item->medicine->name); ?></strong>
                                    <br>
                                    <small class="text-secondary"><?php echo e($item->medicine->sku); ?></small>
                                </td>
                                <td><?php echo e($item->dosage); ?></td>
                                <td><?php echo e($item->frequency ?? '-'); ?></td>
                                <td><?php echo e($item->quantity); ?></td>
                                <td><?php echo e($item->instructions ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No items in prescription</td>
                            </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    <p class="mb-0"><?php echo e($prescription->created_at->format('M d, Y - h:i A')); ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Last Modified</h6>
                    <p class="mb-0"><?php echo e($prescription->updated_at->format('M d, Y - h:i A')); ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Prescription ID</h6>
                    <p class="mb-0 font-monospace"><?php echo e($prescription->id); ?></p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->isValid()): ?>
                <div class="alert alert-success mb-0" role="alert">
                    <i class="fas fa-check-circle"></i> Prescription is valid and can be used
                </div>
                <?php else: ?>
                <div class="alert alert-warning mb-0" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> Prescription is expired or no refills remaining
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\show.blade.php ENDPATH**/ ?>