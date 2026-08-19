

<?php $__env->startSection('title', 'Return Details'); ?>

<?php $__env->startSection('content'); ?>
<section class="content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h2>
                    <i class="fas fa-undo mr-2"></i>Return Details
                </h2>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'customer'): ?>
                                <i class="fas fa-undo mr-2 text-danger"></i>Customer Return
                            <?php else: ?>
                                <i class="fas fa-arrow-left mr-2 text-warning"></i>Supplier Return
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Reference</h6>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'customer'): ?>
                                    <p class="lead">Order #<?php echo e($return->order_id); ?></p>
                                <?php else: ?>
                                    <p class="lead">Purchase #<?php echo e($return->purchase_id); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'customer'): ?>
                                        Customer
                                    <?php else: ?>
                                        Supplier
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </h6>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'customer'): ?>
                                    <p class="lead"><?php echo e($return->order->customer->name ?? 'N/A'); ?></p>
                                <?php else: ?>
                                    <p class="lead"><?php echo e($return->purchase->supplier->name ?? 'N/A'); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Product</h6>
                                <p class="lead"><?php echo e($return->product->name ?? 'N/A'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Quantity</h6>
                                <p class="lead">
                                    <span class="badge badge-lg <?php echo e($type === 'customer' ? 'badge-danger' : 'badge-warning'); ?>">
                                        <?php echo e($return->return_quantity); ?> units
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Amount</h6>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'customer'): ?>
                                    <p class="lead text-danger">
                                        <?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * ($return->total / $return->quantity), 2)); ?>

                                    </p>
                                <?php else: ?>
                                    <p class="lead text-warning">
                                        <?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * $return->price, 2)); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Date</h6>
                                <p class="lead"><?php echo e($return->updated_at->format('M d, Y H:i')); ?></p>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <h6 class="text-muted">Return Reason</h6>
                            <div class="border-left border-4 <?php echo e($type === 'customer' ? 'border-danger' : 'border-warning'); ?> pl-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                                    <p><?php echo e($return->return_reason); ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No reason provided</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo e(route('backend.admin.returns.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Returns
                        </a>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Return Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Original Quantity</span>
                                <span class="info-box-number"><?php echo e($return->quantity); ?></span>
                            </div>
                        </div>

                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Returned Quantity</span>
                                <span class="info-box-number"><?php echo e($return->return_quantity); ?></span>
                            </div>
                        </div>

                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Remaining Quantity</span>
                                <span class="info-box-number"><?php echo e($return->quantity - $return->return_quantity); ?></span>
                            </div>
                        </div>

                        <div class="info-box no-shadow">
                            <div class="info-box-content">
                                <span class="info-box-text">Return Percentage</span>
                                <span class="info-box-number">
                                    <?php echo e(number_format(($return->return_quantity / $return->quantity) * 100, 1)); ?>%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\returns\show.blade.php ENDPATH**/ ?>