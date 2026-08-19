<?php $__env->startSection('title', 'Medicines'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('product_create')): ?>
  <div class="mt-n5 mb-3 d-flex justify-content-end">
    <button id="bulk-delete-btn" class="btn btn-danger mr-2" style="display:none;">
      <i class="fas fa-trash"></i> Delete Selected (<span id="selected-count">0</span>)
    </button>
    <a href="<?php echo e(route('backend.admin.medicines.create')); ?>" class="btn bg-gradient-primary">
      <i class="fas fa-plus-circle"></i>
      Add New
    </a>
  </div>
  <?php endif; ?>
  <div class="card-body p-2 p-md-4 pt-0">
    <div class="row g-4">
      <div class="col-md-12">
        <div class="card-body table-responsive p-0" id="table_data">
          <table id="datatables" class="table table-hover">
            <thead>
              <tr>
                <th data-orderable="false"><input type="checkbox" id="select-all"></th>
                <th data-orderable="false">#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Generic Name</th>
                <th>Batch Number</th>
                <th>Expiration Date</th>
                <th>Price<?php echo e(currency()->symbol??''); ?></th>
                <th>Stock</th>
                <th>Unit</th>
                <th>Status</th>
                <th data-orderable="false"></th>
              </tr>
            </thead>
          </table>
          <!-- Pagination Links -->
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>

<script type="text/javascript">
  $(function() {
    let table = $('#datatables').DataTable({
      processing: true,
      serverSide: true,
      ordering: true,
      ajax: {
        url: "<?php echo e(route('backend.admin.medicines.index')); ?>"
      },

      columns: [{
          data: 'checkbox',
          name: 'checkbox',
          orderable: false,
          searchable: false,
        },
        {
          data: 'DT_RowIndex',
          name: 'DT_RowIndex'
        },
        {
          data: 'image',
          name: 'image'
        },
        {
          data: 'name',
          name: 'name'
        },
        {
          data: 'generic_name',
          name: 'generic_name'
        },
        {
          data: 'batch_number',
          name: 'batch_number'
        },
        {
          data: 'expire_date',
          name: 'expire_date'
        },
        {
          data: 'price',
          name: 'price'
        },
        {
          data: 'quantity',
          name: 'quantity'
        },
        {
          data: 'unit',
          name: 'unit'
        },
        {
          data: 'status',
          name: 'status'
        },
        {
          data: 'action',
          name: 'action'
        },
      ],
    });

    // Select all checkbox
    $('#select-all').on('click', function() {
      $('.row-checkbox').prop('checked', this.checked);
      updateBulkDeleteBtn();
    });

    $(document).on('change', '.row-checkbox', function() {
      $('#select-all').prop('checked', $('.row-checkbox:checked').length === $('.row-checkbox').length);
      updateBulkDeleteBtn();
    });

    function updateBulkDeleteBtn() {
      const count = $('.row-checkbox:checked').length;
      $('#selected-count').text(count);
      $('#bulk-delete-btn').toggle(count > 0);
    }

    $('#bulk-delete-btn').on('click', function() {
      const ids = $('.row-checkbox:checked').map(function() { return $(this).val(); }).get();
      if (ids.length === 0) return;
      if (!confirm('Are you sure you want to delete ' + ids.length + ' medicine(s)? This cannot be undone.')) return;

      $.ajax({
        url: "<?php echo e(route('backend.admin.medicines.bulk-delete')); ?>",
        method: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), ids: ids },
        success: function(response) {
          if (response.success) {
            alert(response.message);
            $('#select-all').prop('checked', false);
            updateBulkDeleteBtn();
            table.ajax.reload();
          }
        },
        error: function(xhr) {
          alert(xhr.responseJSON?.message || 'Error deleting medicines');
        }
      });
    });
  });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\products\index.blade.php ENDPATH**/ ?>