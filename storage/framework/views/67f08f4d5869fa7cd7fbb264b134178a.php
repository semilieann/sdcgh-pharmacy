<?php $__env->startSection('title', 'POS - SDCGH Pharmacy'); ?>
<?php $__env->startSection('content'); ?>
<div id="cart"></div>
<?php $__env->startPush('style'); ?>
<style>
    .products-card-container {
        max-height: calc(100vh - 260px);
        /* Fill remaining viewport height minus navbar/search bar */
        overflow-y: auto;
        /* Enable vertical scrolling */
        overflow-x: hidden;
        /* Hide horizontal scrolling */
        border: 1px solid #ddd;
        /* Optional: add a border for better visibility */
        padding: 10px;
        /* Optional: add some padding */
    }

    .product-name {
        margin-bottom: 0;
        /* Remove default bottom margin */
        font-weight: bold;
        /* Make the name bold */
        overflow: hidden;
        /* Hide any overflow */
        white-space: normal;
        /* Allow wrapping */
        text-overflow: ellipsis;
    }

    .product-details p {
        margin: 0;
        max-height: 3.6em;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .loading-more {
        text-align: center;
        /* Center the loading message */
        padding: 10px;
        /* Add some padding */
        font-weight: bold;
        /* Make the text bold */
    }

    .responsive-table {
        overflow-x: auto;
    }

    .qty {
        /* Hides the default number input spinner */
        -moz-appearance: textfield;
        /* Firefox */
        -webkit-appearance: none;
        /* Chrome/Safari */
        appearance: none;
        /* Standard */
    }

    .qty::-webkit-inner-spin-button,
    .qty::-webkit-outer-spin-button {
        display: none;
        /* Hides the spin buttons */
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\cart\index.blade.php ENDPATH**/ ?>