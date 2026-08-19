<?php $__env->startSection('title', 'Create Customer'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-body">
    <form action="<?php echo e(route('backend.admin.customers.store')); ?>" method="post" class="accountForm"
      enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Name
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter title" name="name"
              value="<?php echo e(old('name')); ?>" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Phone
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter phone" name="phone"
              value="<?php echo e(old('phone')); ?>" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Address
            </label>
            <input type="text" class="form-control" placeholder="Enter Address" name="address"
              value="<?php echo e(old('Address')); ?>">
          </div>
          <div class="mb-3 col-md-6">
            <label for="customer_type" class="form-label">
              Customer Type
              <span class="text-danger">*</span>
            </label>
            <select class="form-control" name="customer_type" id="customer_type" required>
              <option value="" disabled selected>Select Customer Type</option>
              <option value="retail" <?php echo e(old('customer_type') == 'retail' ? 'selected' : ''); ?>>
                Retail (Walk-in customers)
              </option>
              <option value="inpatient" <?php echo e(old('customer_type') == 'inpatient' ? 'selected' : ''); ?>>
                Inpatient (Admitted in hospital)
              </option>
              <option value="outpatient" <?php echo e(old('customer_type') == 'outpatient' ? 'selected' : ''); ?>>
                Outpatient (Appointment with doctor)
              </option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Create</button>
          </div>
        </div>
      </div>
      <!-- /.card-body -->
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\customers\create.blade.php ENDPATH**/ ?>