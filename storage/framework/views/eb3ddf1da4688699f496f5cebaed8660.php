<?php $__env->startSection('title', 'Purchase'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('purchase_create')): ?>
  <div class="mt-n5 mb-3 d-flex justify-content-end">
    <button id="bulk-delete-btn" class="btn btn-danger mr-2" style="display:none;">
      <i class="fas fa-trash"></i> Delete Selected (<span id="selected-count">0</span>)
    </button>
    <a href="<?php echo e(route('backend.admin.purchase.create')); ?>" class="btn bg-gradient-primary">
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
                <th>Supplier Name</th>
                <th>Vendor Name</th>
                <th>Invoice No</th>
                <th>ID</th>
                <th>Batch No</th>
                <th>Returned</th>
                <th>Total <?php echo e(currency()->symbol??''); ?></th>
                <th>Date</th>
                <th>Status</th>
                <th data-orderable="false">
                  Action
                </th>
              </tr>
            </thead>
          </table>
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
        url: "<?php echo e(route('backend.admin.purchase.index')); ?>"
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
          data: 'supplier_name',
          name: 'supplier_name'
        },
        {
          data: 'vendor',
          name: 'vendor'
        },
        {
          data: 'invoice_number',
          name: 'invoice_number'
        },
        {
          data: 'id',
          name: 'id'
        },
        {
          data: 'batch_no',
          name: 'batch_no'
        },
        {
          data: 'returned',
          name: 'returned'
        },
        {
          data: 'total',
          name: 'total',
        },
        {
          data: 'created_at',
          name: 'created_at'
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

    // Handle delete button click
    $(document).on('click', '.delete-purchase', function(e) {
      e.preventDefault();
      const purchaseId = $(this).data('purchase-id');
      const deleteRoute = $(this).data('route');
      
      if (confirm('Are you sure you want to delete this purchase? This action cannot be undone.')) {
        $.ajax({
          url: deleteRoute,
          method: 'DELETE',
          data: {
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              alert('Purchase deleted successfully');
              // Reload the table
              $('#datatables').DataTable().ajax.reload();
            }
          },
          error: function(xhr) {
            const errorMsg = xhr.responseJSON?.message || 'Error deleting purchase';
            alert(errorMsg);
          }
        });
      }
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
      if (!confirm('Are you sure you want to delete ' + ids.length + ' purchase(s)? This cannot be undone.')) return;

      $.ajax({
        url: "<?php echo e(route('backend.admin.purchase.bulk-delete')); ?>",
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
          alert(xhr.responseJSON?.message || 'Error deleting purchases');
        }
      });
    });
  });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\purchase\index.blade.php ENDPATH**/ ?>