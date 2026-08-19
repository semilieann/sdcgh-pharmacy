<?php $__env->startSection('title', 'Collection'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-body">
    <form action="<?php echo e(route('backend.admin.due.collection',$order->id)); ?>" method="post" class="accountForm">
      <?php echo csrf_field(); ?>
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-3">
            <label for="title" class="form-label">
              Name
            </label>
            <p><?php echo e($order->customer->name); ?></p>
          </div>
          <div class="mb-3 col-md-3">
            <label for="title" class="form-label">
              Order
            </label>
            <p># <?php echo e($order->id); ?></p>
          </div>
          <div class="mb-3 col-md-3">
            <label for="title" class="form-label">
              Total
            </label>
            <p><?php echo e($order->total); ?></p>
          </div>
          <div class="mb-3 col-md-3">
            <label for="title" class="form-label">
              Due
            </label>
            <p><?php echo e($order->due); ?></p>
          </div>
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Collection Amount <span class="text-danger">*</span>
            </label>
            <input type="number" class="form-control" placeholder="Enter amount" value="<?php echo e($order->due); ?>" name="amount" required min="1" max="<?php echo e($order->due); ?>">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Submit</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\orders\collection\create.blade.php ENDPATH**/ ?>