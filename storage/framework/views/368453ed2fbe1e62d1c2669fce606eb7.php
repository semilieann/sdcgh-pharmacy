

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 d-inline-block mr-3">Batch Stock Approvals</h1>
            <span class="badge badge-warning">Pending Review</span>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pending Batch Stocks Awaiting Approval</h5>
                    <div class="card-tools">
                        <button class="btn btn-sm btn-success" id="selectAll" onclick="toggleSelectAll()">
                            <i class="fas fa-check-square"></i> Select All
                        </button>
                        <button class="btn btn-sm btn-primary" onclick="approveBatchStocks()">
                            <i class="fas fa-check"></i> Approve Selected
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="rejectBatchStocks()">
                            <i class="fas fa-times"></i> Reject Selected
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <table id="batchStocksTable" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="checkAll" onchange="toggleSelectAll()">
                                </th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Batch Number</th>
                                <th>Quantity</th>
                                <th>Expiry Date</th>
                                <th>Supplier</th>
                                <th>Purchase Invoice</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Approve Batch Stock</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to approve this batch stock?</p>
                <div id="batchDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="confirmApprove()">Approve</button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Reject Batch Stock</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to reject this batch stock?</p>
                <div id="rejectDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmReject()">Reject</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

<script>
let selectedBatches = [];
let toApproveId = null;
let toRejectId = null;

$(function () {
    $('#batchStocksTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?php echo e(route('backend.admin.batch-stocks.approvals.index')); ?>",
            data: function (d) {
                d.ajax = true;
            }
        },
        columns: [
            {data: 'id', orderable: false, searchable: false, render: function(data) {
                return '<input type="checkbox" class="batch-checkbox" value="' + data + '" onchange="updateSelected()">';
            }},
            {data: 'product_name', name: 'product_name'},
            {data: 'product_sku', name: 'product_sku'},
            {data: 'batch_number', name: 'batch_number'},
            {data: 'quantity', name: 'quantity'},
            {data: 'expire_date', name: 'expire_date'},
            {data: 'supplier', name: 'supplier'},
            {data: 'purchase_invoice', name: 'purchase_invoice'},
            {data: 'approval_status', name: 'approval_status', orderable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
});

function updateSelected() {
    selectedBatches = $('.batch-checkbox:checked').map(function() {
        return $(this).val();
    }).get();
    console.log('Selected:', selectedBatches);
}

function toggleSelectAll() {
    const isChecked = $('#checkAll').is(':checked');
    $('.batch-checkbox').prop('checked', isChecked);
    updateSelected();
}

function approveBatch(id) {
    toApproveId = id;
    $('#batchDetails').html('Approving batch stock #' + id);
    $('#approveModal').modal('show');
}

function rejectBatch(id) {
    toRejectId = id;
    $('#rejectDetails').html('Rejecting batch stock #' + id);
    $('#rejectModal').modal('show');
}

function approveBatchStocks() {
    if (selectedBatches.length === 0) {
        alert('Please select at least one batch stock');
        return;
    }
    
    $.ajax({
        url: "<?php echo e(route('backend.admin.batch-stocks.approvals.approve')); ?>",
        type: 'POST',
        data: {
            batch_stock_ids: selectedBatches,
            _token: '<?php echo e(csrf_token()); ?>'
        },
        success: function(response) {
            if (response.success) {
                alert(response.message);
                $('#batchStocksTable').DataTable().ajax.reload();
                selectedBatches = [];
            }
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseJSON.message);
        }
    });
}

function rejectBatchStocks() {
    if (selectedBatches.length === 0) {
        alert('Please select at least one batch stock');
        return;
    }
    
    $.ajax({
        url: "<?php echo e(route('backend.admin.batch-stocks.approvals.reject')); ?>",
        type: 'POST',
        data: {
            batch_stock_ids: selectedBatches,
            _token: '<?php echo e(csrf_token()); ?>'
        },
        success: function(response) {
            if (response.success) {
                alert(response.message);
                $('#batchStocksTable').DataTable().ajax.reload();
                selectedBatches = [];
            }
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseJSON.message);
        }
    });
}

function confirmApprove() {
    approveBatchStocks([toApproveId]);
    $('#approveModal').modal('hide');
}

function confirmReject() {
    rejectBatchStocks([toRejectId]);
    $('#rejectModal').modal('hide');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\batch-stocks\approval\index.blade.php ENDPATH**/ ?>