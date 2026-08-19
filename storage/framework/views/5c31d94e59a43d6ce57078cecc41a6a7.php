

<?php $__env->startSection('title', 'Purchase Approval'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="mb-4">
        <h3>Purchase Approvals</h3>
        <p class="text-muted">Update status and approve pending purchases</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Approval Panel -->
            <div id="purchase-approval-container">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> 
                    Select a purchase from the list to approve
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <!-- Purchase List Sidebar -->
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pending Purchases</h5>
                    <span class="badge bg-primary" id="purchase-count">0</span>
                </div>
                <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                    <div id="pending-purchases-list" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.purchase-status-item {
    padding: 12px;
    border-left: 4px solid #ccc;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 4px;
    background-color: #f8f9fa;
}

.purchase-status-item:hover {
    background-color: #e7f3ff;
    border-left-color: #007bff;
    transform: translateX(4px);
}

.purchase-status-item.active {
    background-color: #e7f3ff;
    border-left-color: #007bff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.purchase-row-content {
    font-size: 0.9rem;
}

.purchase-row-invoice {
    font-weight: 600;
    color: #333;
}

.purchase-row-supplier {
    color: #666;
    font-size: 0.85rem;
}

.purchase-row-status {
    display: inline-block;
    font-size: 0.75rem;
    margin-top: 4px;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get initial purchase ID from URL params
    const urlParams = new URLSearchParams(window.location.search);
    const initialPurchaseId = urlParams.get('id');

    // Fetch and display pending purchases
    fetch('/admin/api/purchases/pending/list')
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('pending-purchases-list');
            const count = document.getElementById('purchase-count');

            if (data.data && data.data.length > 0) {
                count.textContent = data.data.length;
                list.innerHTML = data.data.map(purchase => `
                    <div class="purchase-status-item ${initialPurchaseId == purchase.id ? 'active' : ''}" data-purchase-id="${purchase.id}" onclick="selectPurchase(${purchase.id})">
                        <div class="purchase-row-invoice">#${purchase.invoice_number}</div>
                        <div class="purchase-row-supplier">${purchase.supplier}</div>
                        <div class="purchase-row-status">
                            <span class="badge bg-${purchase.status_color}">${purchase.status_label}</span>
                            <span class="text-muted ms-2">₱${parseFloat(purchase.total_amount).toLocaleString()}</span>
                        </div>
                    </div>
                `).join('');

                // Load initial purchase if ID in URL
                if (initialPurchaseId) {
                    selectPurchase(initialPurchaseId);
                }
            } else {
                count.textContent = '0';
                list.innerHTML = '<div class="alert alert-success">No pending purchases!</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            list.innerHTML = '<div class="alert alert-danger">Failed to load purchases</div>';
        });

    window.selectPurchase = function(purchaseId) {
        // Update active class
        document.querySelectorAll('.purchase-status-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-purchase-id="${purchaseId}"]`).classList.add('active');

        // Load purchase approval component
        loadApprovalComponent(purchaseId);
    };

    window.loadApprovalComponent = function(purchaseId) {
        const container = document.getElementById('purchase-approval-container');
        
        // Fetch purchase data
        fetch(`/admin/api/purchases/${purchaseId}`)
            .then(response => response.json())
            .then(purchase => {
                // Create basic approval UI using HTML instead of React for simplicity
                container.innerHTML = createApprovalHTML(purchase);
                attachStatusChangeHandlers(purchase.id);
            })
            .catch(error => {
                console.error('Error:', error);
                container.innerHTML = '<div class="alert alert-danger">Failed to load purchase details</div>';
            });
    };

    window.createApprovalHTML = function(purchase) {
        const isDeliveredAndPaid = purchase.status === 2 || purchase.status === 3;

        const statusButtons = `
            <button type="button" class="btn btn-outline-secondary w-100 text-start mb-2 status-btn" 
                data-status="0" ${purchase.status === 0 ? 'disabled' : ''}>
                Pending
                ${purchase.status === 0 ? '<i class="fas fa-check float-end text-success"></i>' : ''}
            </button>
            <button type="button" class="btn btn-outline-info w-100 text-start mb-2 status-btn" 
                data-status="1" ${purchase.status === 1 ? 'disabled' : ''}>
                In Progress
                ${purchase.status === 1 ? '<i class="fas fa-check float-end text-success"></i>' : ''}
            </button>
            <button type="button" class="btn btn-outline-success w-100 text-start mb-2 status-btn" 
                data-status="3" ${isDeliveredAndPaid ? 'disabled' : ''}>
                Delivered & Paid
                ${isDeliveredAndPaid ? '<i class="fas fa-check float-end text-success"></i>' : ''}
            </button>
            <button type="button" class="btn btn-outline-danger w-100 text-start mb-2 status-btn" 
                data-status="4" ${purchase.status === 4 ? 'disabled' : ''}>
                Returned
                ${purchase.status === 4 ? '<i class="fas fa-check float-end text-success"></i>' : ''}
            </button>
        `;

        return `
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Purchase Approval - Invoice: ${purchase.invoice_number}</h5>
                </div>
                <div class="card-body">
                    <div id="approval-message"></div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Current Status</h6>
                            <div class="mb-3">
                                <span class="badge bg-secondary">${purchase.invoice_number}</span>
                            </div>
                            <p class="text-muted">
                                <small>Amount: <strong>₱${parseFloat(purchase.total_amount).toLocaleString()}</strong></small>
                            </p>
                            <p class="text-muted">
                                <small>Vendor: <strong>${purchase.vendor_name || '-'}</strong></small>
                            </p>
                            <p class="text-muted">
                                <small>Date: <strong>${new Date(purchase.date).toLocaleDateString()}</strong></small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Update Status</h6>
                            <div id="status-buttons">
                                ${statusButtons}
                            </div>
                        </div>
                    </div>

                    ${purchase.items && purchase.items.length > 0 ? `
                        <div class="mt-4">
                            <h6>Items in this Purchase</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Purchase Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${purchase.items.map(item => `
                                            <tr>
                                                <td>${item.medicine?.name || 'N/A'}</td>
                                                <td>${item.quantity}</td>
                                                <td>₱${parseFloat(item.purchase_price).toLocaleString()}</td>
                                                <td>₱${(parseFloat(item.purchase_price) * item.quantity).toLocaleString()}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    };

    window.attachStatusChangeHandlers = function(purchaseId) {
        document.querySelectorAll('.status-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const status = this.dataset.status;
                updatePurchaseStatus(purchaseId, status);
            });
        });
    };

    window.updatePurchaseStatus = function(purchaseId, status) {
        const messageDiv = document.getElementById('approval-message');
        
        fetch(`/admin/purchase/${purchaseId}/update-status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageDiv.innerHTML = `<div class="alert alert-success alert-dismissible fade show">${data.message}<button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button></div>`;
                
                // Reload the component after 1 second
                setTimeout(() => {
                    loadApprovalComponent(purchaseId);
                    // Reload the purchase list
                    location.reload();
                }, 1500);
            } else {
                messageDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            messageDiv.innerHTML = '<div class="alert alert-danger">Failed to update status</div>';
        });
    };
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\purchase\approval.blade.php ENDPATH**/ ?>