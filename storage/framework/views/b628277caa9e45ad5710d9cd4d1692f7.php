

<?php $__env->startSection('title', 'Returns Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="mt-n5 mb-3 d-flex justify-content-end">
    <div class="form-group">
      <div class="input-group">
        <button type="button" class="btn btn-default float-right" id="daterange-btn">
          <i class="far fa-calendar-alt"></i> Filter by date
          <i class="fas fa-caret-down"></i>
        </button>
      </div>
    </div>
  </div>
  <div class="card-body p-2 p-md-4 pt-0">
    <div class="row g-4">
      <div class="col-md-12">
        <div class="card-body p-0">
          <section class="invoice">
            <!-- Header row -->
            <div class="row invoice-info">
              <div class="col-sm-4">
              </div>
              <div class="col-sm-4">
                <address>
                  <strong>Returns Report (<?php echo e($start_date); ?> - <?php echo e($end_date); ?>)</strong><br>
                </address>
              </div>
              <div class="col-sm-2">
              </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
              <div class="col-md-3">
                <div class="small-box bg-info">
                  <div class="inner">
                    <h3><?php echo e($customerReturnQty); ?></h3>
                    <p>Customer Returns (Qty)</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-undo"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="small-box bg-warning">
                  <div class="inner">
                    <h3><?php echo e(currency()->symbol ?? ''); ?><?php echo e(number_format($customerReturnValue, 2)); ?></h3>
                    <p>Customer Returns (Value)</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-money-bill"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="small-box bg-danger">
                  <div class="inner">
                    <h3><?php echo e($supplierReturnQty); ?></h3>
                    <p>Supplier Returns (Qty)</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-undo"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="small-box bg-secondary">
                  <div class="inner">
                    <h3><?php echo e(currency()->symbol ?? ''); ?><?php echo e(number_format($supplierReturnValue, 2)); ?></h3>
                    <p>Supplier Returns (Value)</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-money-bill"></i>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabs for Customer and Supplier Returns -->
            <ul class="nav nav-tabs" id="returnsTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab">
                  <i class="fas fa-undo mr-2"></i> Customer Returns
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier" type="button" role="tab">
                  <i class="fas fa-box-open mr-2"></i> Supplier Returns
                </button>
              </li>
            </ul>

            <!-- Customer Returns Table -->
            <div class="tab-content" id="returnsTabContent">
              <div class="tab-pane fade show active" id="customer" role="tabpanel">
                <div class="table-responsive mt-3">
                  <table class="table table-hover">
                    <thead class="table-light">
                      <tr>
                        <th data-orderable="false">#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Return Qty</th>
                        <th>Unit Price (<?php echo e(currency()->symbol??''); ?>)</th>
                        <th>Return Value (<?php echo e(currency()->symbol??''); ?>)</th>
                        <th>Return Reason</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $customerReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                      <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td>
                          <a href="<?php echo e(route('backend.admin.orders.show', $return->order->id)); ?>" target="_blank">
                            #<?php echo e($return->order->id); ?>

                          </a>
                        </td>
                        <td><?php echo e($return->order->customer->name ?? '-'); ?></td>
                        <td><?php echo e($return->product->name); ?></td>
                        <td>
                          <span class="badge badge-danger"><?php echo e($return->return_quantity); ?></span>
                        </td>
                        <td><?php echo e(number_format($return->total / $return->quantity, 2, '.', ',')); ?></td>
                        <td><strong><?php echo e(number_format($return->return_quantity * ($return->total / $return->quantity), 2, '.', ',')); ?></strong></td>
                        <td>
                          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                            <span class="badge badge-secondary"><?php echo e($return->return_reason); ?></span>
                          <?php else: ?>
                            <small class="text-muted">-</small>
                          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td><?php echo e($return->updated_at->format('d-m-Y')); ?></td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <tr>
                        <td colspan="9" class="text-center"><em class="text-muted">No customer returns found.</em></td>
                      </tr>
                      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                  </table>
                </div>

                <!-- Customer Returns Summary -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($customerReturns->count() > 0): ?>
                <div class="row mt-3 border-top pt-3">
                  <div class="col-md-6">
                    <h6><strong>Customer Returns Summary</strong></h6>
                    <ul class="list-unstyled">
                      <li>Total Items Returned: <strong><?php echo e($customerReturnQty); ?></strong></li>
                      <li>Total Return Value: <strong><?php echo e(currency()->symbol ?? ''); ?><?php echo e(number_format($customerReturnValue, 2)); ?></strong></li>
                    </ul>
                  </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              </div>

              <!-- Supplier Returns Table -->
              <div class="tab-pane fade" id="supplier" role="tabpanel">
                <div class="table-responsive mt-3">
                  <table class="table table-hover">
                    <thead class="table-light">
                      <tr>
                        <th data-orderable="false">#</th>
                        <th>Purchase ID</th>
                        <th>Supplier</th>
                        <th>Product</th>
                        <th>Return Qty</th>
                        <th>Unit Price (<?php echo e(currency()->symbol??''); ?>)</th>
                        <th>Return Value (<?php echo e(currency()->symbol??''); ?>)</th>
                        <th>Return Reason</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $supplierReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                      <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td>
                          <a href="<?php echo e(route('backend.admin.purchase.show', $return->purchase->id)); ?>" target="_blank">
                            #<?php echo e($return->purchase->id); ?>

                          </a>
                        </td>
                        <td><?php echo e($return->purchase->supplier->name ?? '-'); ?></td>
                        <td><?php echo e($return->product->name); ?></td>
                        <td>
                          <span class="badge badge-danger"><?php echo e($return->return_quantity); ?></span>
                        </td>
                        <td><?php echo e(number_format($return->price, 2, '.', ',')); ?></td>
                        <td><strong><?php echo e(number_format($return->return_quantity * $return->price, 2, '.', ',')); ?></strong></td>
                        <td>
                          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                            <span class="badge badge-secondary"><?php echo e($return->return_reason); ?></span>
                          <?php else: ?>
                            <small class="text-muted">-</small>
                          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td><?php echo e($return->updated_at->format('d-m-Y')); ?></td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <tr>
                        <td colspan="9" class="text-center"><em class="text-muted">No supplier returns found.</em></td>
                      </tr>
                      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                  </table>
                </div>

                <!-- Supplier Returns Summary -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($supplierReturns->count() > 0): ?>
                <div class="row mt-3 border-top pt-3">
                  <div class="col-md-6">
                    <h6><strong>Supplier Returns Summary</strong></h6>
                    <ul class="list-unstyled">
                      <li>Total Items Returned: <strong><?php echo e($supplierReturnQty); ?></strong></li>
                      <li>Total Return Value: <strong><?php echo e(currency()->symbol ?? ''); ?><?php echo e(number_format($supplierReturnValue, 2)); ?></strong></li>
                    </ul>
                  </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              </div>
            </div>

            <!-- Grand Total Section -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalReturnQty > 0): ?>
            <div class="row mt-4 border-top pt-3">
              <div class="col-md-4 offset-md-4">
                <table class="table table-sm">
                  <tr>
                    <th>Total Items Returned:</th>
                    <td class="text-right"><strong><?php echo e($totalReturnQty); ?></strong></td>
                  </tr>
                  <tr>
                    <th>Total Return Value:</th>
                    <td class="text-right"><strong><?php echo e(currency()->symbol ?? ''); ?><?php echo e(number_format($totalReturnValue, 2)); ?></strong></td>
                  </tr>
                </table>
              </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Print Button -->
            <div class="row no-print mt-4">
              <div class="col-12">
                <button type="button" onclick="window.print()" class="btn btn-success float-right">
                  <i class="fas fa-print"></i> Print
                </button>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
  $(function() {
    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
      $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
      
      // Format dates for the URL
      var startDate = start.format('YYYY-MM-DD');
      var endDate = end.format('YYYY-MM-DD');
      
      // Redirect with date parameters
      window.location.href = '<?php echo e(route("backend.admin.returns.report")); ?>?start_date=' + startDate + '&end_date=' + endDate;
    }

    $('#daterange-btn').daterangepicker(
      {
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: start,
        endDate: end
      },
      cb
    );

    cb(start, end);
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\reports\returns-report.blade.php ENDPATH**/ ?>