

<?php $__env->startSection('title', 'Batch Stocks - ' . $medicine->name); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">
      Batch Stocks for <strong><?php echo e($medicine->name); ?></strong>
    </h3>
    <div class="card-tools">
      <a href="<?php echo e(route('backend.admin.medicines.batch-stocks.create', $medicine->id)); ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle"></i> Add Batch Stock
      </a>
      <a href="<?php echo e(route('backend.admin.medicines.index')); ?>" class="btn btn-secondary btn-sm"
>        <i class="fas fa-arrow-left"></i> Back to Medicines
      </a>
    </div>
  </div>
  <div class="card-body">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($batchStocks->count() > 0): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Batch Number</th>
              <th>Quantity</th>
              <th>Expiration Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $batchStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($batch->batch_number); ?></td>
                <td><?php echo e($batch->quantity); ?> <?php echo e(optional($medicine->unit)->short_name); ?></td>
                <td>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($batch->expire_date): ?>
                    <span class="badge <?php echo e($batch->isExpired() ? 'bg-danger' : ($batch->isExpiringSoon() ? 'bg-warning' : 'bg-success')); ?>">
                      <?php echo e($batch->expire_date->format('M d, Y')); ?>

                    </span>
                  <?php else: ?>
                    <span class="badge bg-secondary">No Expiry</span>
                  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($batch->isExpired()): ?>
                    <span class="badge bg-danger"><i class="fas fa-times-circle"></i> EXPIRED</span>
                  <?php elseif($batch->isExpiringSoon()): ?>
                    <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> NEAR EXPIRY</span>
                  <?php else: ?>
                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> VALID</span>
                  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="<?php echo e(route('backend.admin.medicines.batch-stocks.edit', [$medicine->id, $batch->id])); ?>" 
                       class="btn btn-warning btn-sm" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="<?php echo e(route('backend.admin.medicines.batch-stocks.destroy', [$medicine->id, $batch->id])); ?>" 
                          method="POST" style="display:inline;">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('DELETE'); ?>
                      <button type="submit" class="btn btn-danger btn-sm" 
                              onclick="return confirm('Are you sure?')" title="Delete">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </tbody>
          <tfoot>
            <tr class="table-active">
              <td colspan="2" class="text-right"><strong>Total Stock:</strong></td>
              <td><strong><?php echo e($batchStocks->sum('quantity')); ?> <?php echo e(optional($medicine->unit)->short_name); ?></strong></td>
              <td colspan="3"></td>
            </tr>
          </tfoot>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info">
        No batch stocks found for this medicine. <a href="<?php echo e(route('backend.admin.medicines.batch-stocks.create', $medicine->id)); ?>">Add one now</a>
      </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\products\batch-stocks\index.blade.php ENDPATH**/ ?>