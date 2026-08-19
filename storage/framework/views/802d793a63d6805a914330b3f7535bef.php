

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 d-inline-block mr-3">Batch Stock Details</h1>
            <span class="badge badge-warning">Pending Approval</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Product Name</strong></label>
                            <p><?php echo e($batchStock->product->name); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>SKU</strong></label>
                            <p><code><?php echo e($batchStock->product->sku); ?></code></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Batch Number</strong></label>
                            <p><code><?php echo e($batchStock->batch_number); ?></code></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Quantity</strong></label>
                            <p><?php echo e($batchStock->quantity); ?> <?php echo e(optional($batchStock->product->unit)->short_name); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Expiry Date</strong></label>
                            <p><?php echo e($batchStock->expire_date ? $batchStock->expire_date->format('d M, Y') : '-'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Category</strong></label>
                            <p><?php echo e(optional($batchStock->product->category)->name); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">Purchase Information</h5>
                </div>
                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($batchStock->purchase): ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Purchase Invoice</strong></label>
                                <p><?php echo e($batchStock->purchase->invoice_number); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Supplier</strong></label>
                                <p><?php echo e(optional($batchStock->purchase->supplier)->name); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Purchase Date</strong></label>
                                <p><?php echo e($batchStock->purchase->date->format('d M, Y')); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Purchase Total</strong></label>
                                <p><?php echo e(currency_symbol()); ?> <?php echo e(number_format($batchStock->purchase->grand_total, 2)); ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">-</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info">
                    <h5 class="card-title text-white">Action</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Batch Status</strong></label>
                        <div>
                            <span class="badge bg-warning">Pending Approval</span>
                        </div>
                    </div>
                    <hr>
                    <button type="button" class="btn btn-success btn-block mb-2" onclick="approveBatch(<?php echo e($batchStock->id); ?>)">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button type="button" class="btn btn-danger btn-block" onclick="rejectBatch(<?php echo e($batchStock->id); ?>)">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    <hr>
                    <a href="<?php echo e(route('backend.admin.batch-stocks.approvals.index')); ?>" class="btn btn-secondary btn-block">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($batchStock->purchase && count($batchStock->purchase->items) > 1): ?>
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">Other Items in Purchase</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $batchStock->purchase->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->id !== $batchStock->purchase_id): ?>
                            <div class="list-group-item">
                                <small class="d-block"><?php echo e($item->product->name); ?></small>
                                <small class="text-muted">Qty: <?php echo e($item->quantity); ?></small>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<style>
    .btn-block {
        display: block;
        width: 100%;
    }
</style>

<script>
    function approveBatch(batchStockId) {
        if (confirm('Approve this batch stock?')) {
            approveBatchStocks([batchStockId]);
        }
    }

    function rejectBatch(batchStockId) {
        if (confirm('Reject this batch stock?')) {
            rejectBatchStocks([batchStockId]);
        }
    }

    function approveBatchStocks(ids) {
        axios.post('<?php echo e(route('backend.admin.batch-stocks.approvals.approve')); ?>', {
            batch_stock_ids: ids,
            '_token': '<?php echo e(csrf_token()); ?>'
        })
        .then(response => {
            alert(response.data.message);
            window.location.href = '<?php echo e(route('backend.admin.batch-stocks.approvals.index')); ?>';
        })
        .catch(error => {
            alert('Error: ' + (error.response?.data?.message || 'Failed to approve batch stocks'));
        });
    }

    function rejectBatchStocks(ids) {
        axios.post('<?php echo e(route('backend.admin.batch-stocks.approvals.reject')); ?>', {
            batch_stock_ids: ids,
            '_token': '<?php echo e(csrf_token()); ?>'
        })
        .then(response => {
            alert(response.data.message);
            window.location.href = '<?php echo e(route('backend.admin.batch-stocks.approvals.index')); ?>';
        })
        .catch(error => {
            alert('Error: ' + (error.response?.data?.message || 'Failed to reject batch stocks'));
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\batch-stocks\approval\show.blade.php ENDPATH**/ ?>