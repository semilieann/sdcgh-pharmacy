

<?php $__env->startSection('title', 'Edit Purchase'); ?>

<?php $__env->startSection('content'); ?>
<div id="purchase-edit" data-purchase-id="<?php echo e($purchase->id); ?>"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<style>
  #purchase-edit {
    display: block;
    min-height: 100vh;
    width: 100%;
  }
  
  .react-datepicker-wrapper {
    width: 100%;
    box-sizing: border-box;
  }
  
  .batch-number-readonly {
    background-color: #f5f5f5;
    cursor: not-allowed;
  }
  
  /* Style for read-only date inputs in batch info */
  .form-control-sm[readonly] {
    background-color: #f8f9fa;
    cursor: not-allowed;
    color: #6c757d;
  }
  
  .badge {
    font-size: 0.9rem;
    padding: 0.5rem;
  }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\purchase\edit-form.blade.php ENDPATH**/ ?>