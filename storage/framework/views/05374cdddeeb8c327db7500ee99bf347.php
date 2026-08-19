

<?php $__env->startSection('title', 'Global Stock Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-3" style="color: #1e3a8a; font-weight: bold;">Global Stock Overview</h2>
    </div>

    <!-- Search Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('backend.admin.global-stock.overview')); ?>" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="search" class="form-label">Search Products</label>
                    <input type="text" id="search" name="search" class="form-control" 
                           placeholder="Search by name, SKU, or barcode..."
                           value="<?php echo e($searchTerm); ?>">
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="lowStock" name="low_stock" 
                               <?php echo e($showLowStockOnly ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="lowStock">
                            Show Low Stock Only
                        </label>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" style="background-color: #2563eb;">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary h-100" style="border-left: 4px solid #2563eb;">
                <div class="card-body">
                    <div class="font-weight-bold text-primary mb-1" style="color: #6b7280;">Total Products</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;"><?php echo e($totalProducts); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-success h-100" style="border-left: 4px solid #10b981;">
                <div class="card-body">
                    <div class="font-weight-bold text-success mb-1" style="color: #6b7280;">In Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #10b981;"><?php echo e($inStockProducts); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-warning h-100" style="border-left: 4px solid #f59e0b;">
                <div class="card-body">
                    <div class="font-weight-bold text-warning mb-1" style="color: #6b7280;">Low Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #f59e0b;"><?php echo e($lowStockProducts); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-danger h-100" style="border-left: 4px solid #ef4444;">
                <div class="card-body">
                    <div class="font-weight-bold text-danger mb-1" style="color: #6b7280;">Out of Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #ef4444;"><?php echo e($outOfStockProducts); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Stock Levels Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Stock Levels (Aggregated Across All Stores)</h5>
        </div>
        <div class="card-body">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Total Stock</th>
                                <th>Sold</th>
                                <th>Available</th>
                                <th>Batches</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><strong><?php echo e($medicine['name']); ?></strong></td>
                                    <td><code><?php echo e($medicine['sku']); ?></code></td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($medicine['total_quantity']); ?> <?php echo e($medicine['unit']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e($medicine['sold_quantity']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo e($medicine['available_quantity'] == 0 ? 'bg-danger' : ($medicine['available_quantity'] <= 10 ? 'bg-warning' : 'bg-success')); ?>">
                                            <?php echo e($medicine['available_quantity']); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?php echo e($medicine['batches_count']); ?></span>
                                    </td>
                                    <td>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($medicine['available_quantity'] == 0): ?>
                                            <span class="badge bg-danger">Out of Stock</span>
                                        <?php elseif($medicine['available_quantity'] <= 10): ?>
                                            <span class="badge bg-warning text-dark">Low Stock</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">In Stock</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> No products found matching your search criteria.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left-color: #2563eb !important;
    }
    .border-left-success {
        border-left-color: #10b981 !important;
    }
    .border-left-warning {
        border-left-color: #f59e0b !important;
    }
    .border-left-danger {
        border-left-color: #ef4444 !important;
    }
    .card {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\inventory\global-stock-overview.blade.php ENDPATH**/ ?>