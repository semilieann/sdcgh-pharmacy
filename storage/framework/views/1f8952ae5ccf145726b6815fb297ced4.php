

<?php $__env->startSection('title', 'Prescriptions'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Prescriptions List</h3>
        <div class="card-tools">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('prescription_create')): ?>
            <a href="<?php echo e(route('backend.admin.prescriptions.create')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create Prescription
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover" id="prescriptionTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Prescription #</th>
                    <th>Customer</th>
                    <th>Prescriber</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Refills</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->startPush('script'); ?>
<script>
$(document).ready(function() {
    $('#prescriptionTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "<?php echo e(route('backend.admin.prescriptions.index')); ?>",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'prescription_number', name: 'prescription_number'},
            {data: 'customer', name: 'customer'},
            {data: 'prescriber', name: 'prescriber'},
            {data: 'issue_date', name: 'issue_date'},
            {data: 'expiry_date', name: 'expiry_date'},
            {data: 'refills', name: 'refills'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\index.blade.php ENDPATH**/ ?>