<?php $__env->startSection('title', 'Sale'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-header p-0 border-bottom-0">
    <ul class="nav nav-tabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active" id="sales-tab" data-toggle="pill" href="#all-sales" role="tab">
          <i class="fas fa-shopping-cart mr-2"></i>All Sales
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="returned-tab" data-toggle="pill" href="#returned-sales" role="tab">
          <i class="fas fa-undo mr-2"></i>Returned Sales
        </a>
      </li>
    </ul>
  </div>

  <div class="card-body p-2 p-md-4 pt-0">
    <div class="tab-content">
      <!-- All Sales Tab -->
      <div class="tab-pane fade show active" id="all-sales" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-12">
            <div class="card-body table-responsive p-0" id="table_data">
              <table id="datatables-all-sales" class="table table-hover">
                <thead>
                  <tr>
                    <th data-orderable="false">#</th>
                    <th>SaleId</th>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Batch #</th>
                    <th>Discount <?php echo e(currency()->symbol??''); ?></th>
                    <th>Total <?php echo e(currency()->symbol??''); ?></th>
                    <th>Status</th>
                    <th data-orderable="false">Action</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Returned Sales Tab -->
      <div class="tab-pane fade" id="returned-sales" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-12">
            <div class="card-body table-responsive p-0" id="table_returned">
              <table id="datatables-returned-sales" class="table table-hover">
                <thead>
                  <tr>
                    <th data-orderable="false">#</th>
                    <th>SaleId</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Batch #</th>
                    <th>Original Qty</th>
                    <th>Returned Qty</th>
                    <th>Original Amount <?php echo e(currency()->symbol??''); ?></th>
                    <th>Return Amount <?php echo e(currency()->symbol??''); ?></th>
                    <th>Return Reason</th>
                    <th>Date</th>
                    <th data-orderable="false">Action</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>

<script type="text/javascript">
  $(function() {
    // All Sales Table
    let allSalesTable = $('#datatables-all-sales').DataTable({
      processing: true,
      serverSide: true,
      ordering: true,
      order: [
        [1, 'desc']
      ],
      ajax: {
        url: "<?php echo e(route('backend.admin.orders.index')); ?>",
        data: function(d) {
          d.filter_type = 'all';
        }
      },

      columns: [{
          data: 'DT_RowIndex',
          name: 'DT_RowIndex'
        },
        {
          data: 'saleId',
          name: 'saleId'
        },
        {
          data: 'invoice_number',
          name: 'invoice_number'
        },
        {
          data: 'customer',
          name: 'customer'
        },
        {
          data: 'item',
          name: 'item'
        },
        {
          data: 'batch_number',
          name: 'batch_number'
        },
        {
          data: 'discount',
          name: 'discount'
        },
        {
          data: 'total',
          name: 'total'
        },
        {
          data: 'status',
          name: 'status'
        },
        {
          data: 'action',
          name: 'action'
        },
      ]
    });

    // Returned Sales Table
    let returnedSalesTable = $('#datatables-returned-sales').DataTable({
      processing: true,
      serverSide: true,
      ordering: true,
      order: [
        [1, 'desc']
      ],
      ajax: {
        url: "<?php echo e(route('backend.admin.orders.returned')); ?>"
      },

      columns: [{
          data: 'DT_RowIndex',
          name: 'DT_RowIndex'
        },
        {
          data: 'saleId',
          name: 'saleId'
        },
        {
          data: 'customer',
          name: 'customer'
        },
        {
          data: 'product',
          name: 'product'
        },
        {
          data: 'batch_number',
          name: 'batch_number'
        },
        {
          data: 'original_qty',
          name: 'original_qty'
        },
        {
          data: 'return_qty',
          name: 'return_qty'
        },
        {
          data: 'original_amount',
          name: 'original_amount'
        },
        {
          data: 'return_amount',
          name: 'return_amount'
        },
        {
          data: 'return_reason',
          name: 'return_reason'
        },
        {
          data: 'date',
          name: 'date'
        },
        {
          data: 'action',
          name: 'action'
        },
      ]
    });

    // Reinitialize table when tab changes
    $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
      $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
    });
  });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\orders\index.blade.php ENDPATH**/ ?>