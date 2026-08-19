

<?php $__env->startSection('title', 'Prescribers'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Prescribers List</h3>
        <div class="card-tools">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('prescriber_create')): ?>
            <a href="<?php echo e(route('backend.admin.prescribers.create')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Prescriber
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover" id="prescriberTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>License #</th>
                    <th>Specialization</th>
                    <th>Clinic Name</th>
                    <th>Phone</th>
                    <th>Email</th>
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
    $('#prescriberTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: "<?php echo e(route('backend.admin.prescribers.index')); ?>",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'image', name: 'image'},
            {data: 'name', name: 'name'},
            {data: 'license_number', name: 'license_number'},
            {data: 'specialization', name: 'specialization'},
            {data: 'clinic_name', name: 'clinic_name'},
            {data: 'phone', name: 'phone'},
            {data: 'email', name: 'email'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescribers\index.blade.php ENDPATH**/ ?>