

<?php $__env->startSection('title', 'Daily Prescriptions Report'); ?>

<?php $__env->startSection('content'); ?>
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
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $prescribers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescriber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($prescriber->id); ?>" 
                                >
                                <?php echo e($prescriber->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" name="from_date" id="date_from" 
                           value="<?php echo e(request('from_date')); ?>" onchange="this.form.submit()">
                </div>

                <div class="col-md-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" name="to_date" id="date_to" 
                           value="<?php echo e(request('to_date')); ?>" onchange="this.form.submit()">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <a href="<?php echo e(route('prescriptions.daily-list')); ?>" class="btn btn-outline-secondary w-100">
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
                <i class="fas fa-list"></i> Prescriptions (Total: <?php echo e($totalPrescriptions); ?>)
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescriptionsByDate->isEmpty()): ?>
                <div class="alert alert-info m-3">
                    <i class="fas fa-info-circle"></i> No prescriptions found for the selected filters.
                </div>
            <?php else: ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $prescriptionsByDate; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $prescriberGroups): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border-bottom">
                        <!-- Date Header -->
                        <div class="bg-light p-3 border-bottom sticky-top" style="top: 0; z-index: 10;">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo e(\Carbon\Carbon::parse($date)->format('l, F j, Y')); ?>

                                <span class="badge bg-primary float-end">
                                    <?php echo e($prescriberGroups->sum(fn($items) => $items->count())); ?> prescription<?php echo e($prescriberGroups->sum(fn($items) => $items->count()) != 1 ? 's' : ''); ?>

                                </span>
                            </h6>
                        </div>

                        <!-- Prescriber Groups for this Date -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $prescriberGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescriberName => $prescriptions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="table-responsive" style="border-bottom: 1px solid #dee2e6;">
                                <!-- Prescriber Header -->
                                <div class="p-3 bg-white">
                                    <h6 class="mb-2 text-primary">
                                        <i class="fas fa-user-md"></i> <?php echo e($prescriberName); ?>

                                        <span class="badge bg-secondary ms-2">
                                            <?php echo e($prescriptions->count()); ?> prescription<?php echo e($prescriptions->count() != 1 ? 's' : ''); ?>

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
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo e($prescription->prescription_number); ?></strong>
                                                </td>
                                                <td>
                                                    <?php echo e($prescription->customer->name); ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->customer->phone): ?>
                                                        <br><small class="text-muted"><?php echo e($prescription->customer->phone); ?></small>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                        <div class="small mb-1">
                                                            <strong><?php echo e($item->medicine->name); ?></strong><br>
                                                            Dosage: <?php echo e($item->dosage); ?>

                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->frequency): ?>
                                                                | <?php echo e($item->frequency); ?>

                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            | Qty: <?php echo e($item->quantity); ?>

                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                        <span class="text-muted">No items</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->diagnosis): ?>
                                                        <small><?php echo e(Str::limit($prescription->diagnosis, 50)); ?></small>
                                                    <?php else: ?>
                                                        <span class="text-muted text-center">—</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($prescription->status):
                                                        case ('active'): ?>
                                                            <span class="badge bg-success">Active</span>
                                                            <?php break; ?>
                                                        <?php case ('expired'): ?>
                                                            <span class="badge bg-danger">Expired</span>
                                                            <?php break; ?>
                                                        <?php case ('dispensed'): ?>
                                                            <span class="badge bg-info">Dispensed</span>
                                                            <?php break; ?>
                                                        <?php default: ?>
                                                            <span class="badge bg-secondary"><?php echo e(ucfirst($prescription->status)); ?></span>
                                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark">
                                                        <?php echo e($prescription->total_refills); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="<?php echo e(route('prescriptions.show', $prescription->id)); ?>" 
                                                           class="btn btn-outline-primary" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="<?php echo e(route('prescriptions.edit', $prescription->id)); ?>" 
                                                           class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="POST" 
                                                              action="<?php echo e(route('prescriptions.destroy', $prescription->id)); ?>" 
                                                              style="display:inline;" 
                                                              onsubmit="return confirm('Delete this prescription?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    No prescriptions for this prescriber on this date.
                                                </td>
                                            </tr>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Prescriptions</h5>
                    <h2 class="text-primary mb-0"><?php echo e($totalPrescriptions); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Active Prescriptions</h5>
                    <h2 class="text-success mb-0"><?php echo e($activePrescriptions); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Expired Prescriptions</h5>
                    <h2 class="text-danger mb-0"><?php echo e($expiredPrescriptions); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted">Unique Prescribers</h5>
                    <h2 class="text-info mb-0"><?php echo e($uniquePrescriberCount); ?></h2>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\daily-list.blade.php ENDPATH**/ ?>