<?php $__env->startSection('title', 'Edit Purchase'); ?>

<?php $__env->startSection('content'); ?>
<div id="purchase-edit"></div>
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
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('script'); ?>
<script>
  // Pass purchase_id to React component via URL parameter
  const purchaseId = <?php echo e($purchase->id); ?>;
  if (!window.location.search.includes('purchase_id')) {
    const newUrl = window.location.pathname + '?purchase_id=' + purchaseId;
    window.history.replaceState({}, document.title, newUrl);
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\purchase\edit.blade.php ENDPATH**/ ?>