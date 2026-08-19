<?php $__env->startSection('title', 'Product Purchase'); ?>

<?php $__env->startSection('content'); ?>
<div id="purchase"></div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('style'); ?>
<style>
  #purchase {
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
  window.currencySymbol = '<?php echo e(currency()->symbol ?? "₱"); ?>';
  // Ensure purchase_id parameter is in URL for React component detection
  const urlParams = new URLSearchParams(window.location.search);
  const purchaseId = urlParams.get('purchase_id');
  if (purchaseId && !window.location.search.includes('purchase_id')) {
    const newUrl = window.location.pathname + '?purchase_id=' + purchaseId;
    window.history.replaceState({}, document.title, newUrl);
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\purchase\create.blade.php ENDPATH**/ ?>