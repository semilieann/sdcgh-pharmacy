

<?php $__env->startSection('title', 'Returns Management'); ?>

<?php $__env->startSection('content'); ?>
<section class="content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">
                        <i class="fas fa-undo mr-2"></i>Returns Management
                    </h2>
                    <small class="text-muted">Track and manage customer and supplier returns</small>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#createCustomerReturnModal">
                        <i class="fas fa-plus mr-2"></i>Create Customer Return
                    </button>
                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#createSupplierReturnModal">
                        <i class="fas fa-plus mr-2"></i>Create Supplier Return
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <h6 class="alert-heading">
                        <i class="fas fa-info-circle mr-2"></i><strong>How to Create Returns?</strong>
                    </h6>
                    <ul class="mb-0 pl-3">
                        <li><strong>Method 1:</strong> Click <strong>"Create Customer Return"</strong> or <strong>"Create Supplier Return"</strong> buttons above</li>
                        <li><strong>Method 2:</strong> From a <strong>POS Invoice</strong> - Click "Create Return" button on the invoice page</li>
                        <li><strong>Method 3:</strong> From a <strong>Purchase Invoice</strong> - Click "Create Return" button on the purchase page</li>
                    </ul>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-undo"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Customer Returns</span>
                        <span class="info-box-number">
                            <?php echo e($customerReturns->count()); ?>

                            <small>(<?php echo e(currency()->symbol); ?><?php echo e(number_format($customerReturnValue, 2)); ?>)</small>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-arrow-left"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Supplier Returns</span>
                        <span class="info-box-number">
                            <?php echo e($supplierReturns->count()); ?>

                            <small>(<?php echo e(currency()->symbol); ?><?php echo e(number_format($supplierReturnValue, 2)); ?>)</small>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-primary">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="returnsTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="customer-tab" data-toggle="pill" href="#customer-returns" role="tab">
                                    <i class="fas fa-undo mr-2"></i>Customer Returns
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="supplier-tab" data-toggle="pill" href="#supplier-returns" role="tab">
                                    <i class="fas fa-arrow-left mr-2"></i>Supplier Returns
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="returnsContent">
                            <!-- Customer Returns Tab -->
                            <div class="tab-pane fade show active" id="customer-returns" role="tabpanel">
                                <h5 class="mb-3">Customer Returns</h5>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($customerReturns->count() > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Customer</th>
                                                    <th>Product</th>
                                                    <th>Return Qty</th>
                                                    <th>Return Value</th>
                                                    <th>Reason</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $customerReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><strong>#<?php echo e($return->order_id); ?></strong></td>
                                                        <td><?php echo e($return->order->customer->name ?? 'N/A'); ?></td>
                                                        <td><?php echo e($return->product->name ?? 'N/A'); ?></td>
                                                        <td>
                                                            <span class="badge badge-danger"><?php echo e($return->return_quantity); ?></span>
                                                        </td>
                                                        <td>
                                                            <strong><?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * ($return->total / $return->quantity), 2)); ?></strong>
                                                        </td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                                                                <small class="text-muted"><?php echo e(Str::limit($return->return_reason, 30)); ?></small>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td><small><?php echo e($return->updated_at->format('M d, Y')); ?></small></td>
                                                        <td>
                                                            <a href="<?php echo e(route('backend.admin.returns.show', [$return->id, 'customer'])); ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-center">
                                        <?php echo e($customerReturns->links('pagination::bootstrap-4')); ?>

                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info text-center py-4">
                                        <i class="fas fa-info-circle mr-2"></i>No customer returns at this time
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Supplier Returns Tab -->
                            <div class="tab-pane fade" id="supplier-returns" role="tabpanel">
                                <h5 class="mb-3">Supplier Returns</h5>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($supplierReturns->count() > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Purchase ID</th>
                                                    <th>Supplier</th>
                                                    <th>Product</th>
                                                    <th>Return Qty</th>
                                                    <th>Return Cost</th>
                                                    <th>Reason</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $supplierReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><strong>#<?php echo e($return->purchase_id); ?></strong></td>
                                                        <td><?php echo e($return->purchase->supplier->name ?? 'N/A'); ?></td>
                                                        <td><?php echo e($return->product->name ?? 'N/A'); ?></td>
                                                        <td>
                                                            <span class="badge badge-warning"><?php echo e($return->return_quantity); ?></span>
                                                        </td>
                                                        <td>
                                                            <strong><?php echo e(currency()->symbol); ?><?php echo e(number_format($return->return_quantity * $return->price, 2)); ?></strong>
                                                        </td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($return->return_reason): ?>
                                                                <small class="text-muted"><?php echo e(Str::limit($return->return_reason, 30)); ?></small>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td><small><?php echo e($return->updated_at->format('M d, Y')); ?></small></td>
                                                        <td>
                                                            <a href="<?php echo e(route('backend.admin.returns.show', [$return->id, 'supplier'])); ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-center">
                                        <?php echo e($supplierReturns->links('pagination::bootstrap-4')); ?>

                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info text-center py-4">
                                        <i class="fas fa-info-circle mr-2"></i>No supplier returns at this time
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Create Customer Return Modal -->
<div class="modal fade" id="createCustomerReturnModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus mr-2"></i>Create Customer Return
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createCustomerReturnForm">
                <div class="modal-body">
                    <!-- Step 1: Enter Invoice Number -->
                    <div class="form-group">
                        <label for="customer_invoice_number"><strong>Invoice # *</strong></label>
                        <input type="text" id="customer_invoice_number" class="form-control" placeholder="Enter invoice number (e.g., INV-20260326-00001)" required>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-lightbulb text-warning mr-2"></i>
                            <strong>Need help?</strong> 
                            <a href="#" id="loadInvoicesList" class="text-primary">Click here to see available invoice numbers</a>
                        </small>
                        <div id="customer_invoices_list" style="display: none;" class="mt-2 p-2 bg-light rounded">
                            <small><strong>Recent Invoices (Click to copy):</strong></small>
                            <ul id="customerInvoicesUL" class="mb-0 pl-3" style="font-size: 0.85rem;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <li style="cursor: pointer; padding: 4px 0;" class="invoice-item" data-invoice="<?php echo e($invoice->invoice_number); ?>">
                                        <strong><?php echo e($invoice->invoice_number); ?></strong> 
                                        <span class="text-muted">- <?php echo e($invoice->customer?->name ?? 'N/A'); ?></span>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <li class="text-muted">No invoices found</li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Step 2: Auto-fetched Customer Info -->
                    <div id="customer_info_section" style="display: none;">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Customer Name</strong></label>
                                    <input type="text" id="customer_name_display" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Invoice Amount</strong></label>
                                    <input type="text" id="customer_amount_display" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><strong>Customer Address</strong></label>
                            <textarea id="customer_address_display" class="form-control" readonly rows="2"></textarea>
                        </div>

                        <hr>
                        <label><strong>Return Item Selection</strong></label>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Product to Return *</label>
                                    <select id="customer_return_product" class="form-control" required>
                                        <option value="">-- Select Product --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Amount *</label>
                                    <input type="text" id="customer_product_amount" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Available Quantity <span id="customer_available_qty" class="badge badge-info">0</span></label>
                                    <input type="number" id="customer_return_quantity" class="form-control" placeholder="Enter quantity to return" min="0" required>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <label><strong>Products in Invoice (Reference)</strong></label>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="customer_products_list">
                                    <tr><td colspan="4" class="text-center text-muted">Products will appear here</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <hr>
                        <label><strong>Return Details</strong></label>
                        <div id="customer_return_summary" class="alert alert-info" style="display: none;">
                            <strong>Total Return Amount: </strong><span id="customer_return_total">0</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Return Reason *</label>
                            <textarea id="customer_return_reason" class="form-control" placeholder="Why is this being returned?" required rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea id="customer_return_notes" class="form-control" placeholder="Additional notes..." rows="2"></textarea>
                        </div>
                    </div>

                    <div id="customer_loading" style="display: none;" class="text-center">
                        <div class="spinner-border text-danger" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Fetching invoice details...</p>
                    </div>

                    <div id="customer_error" style="display: none;" class="alert alert-danger"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="customer_submit_btn" style="display: none;">
                        <i class="fas fa-check mr-2"></i>Create Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Supplier Return Modal -->
<div class="modal fade" id="createSupplierReturnModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-plus mr-2"></i>Create Supplier Return
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createSupplierReturnForm">
                <div class="modal-body">
                    <!-- Step 1: Enter Purchase Number -->
                    <div class="form-group">
                        <label for="supplier_purchase_number"><strong>Purchase # *</strong></label>
                        <input type="text" id="supplier_purchase_number" class="form-control" placeholder="Enter purchase/invoice number (e.g., PO-123)" required>
                        <small class="text-muted">Enter the purchase/invoice number to fetch details</small>
                    </div>

                    <!-- Step 2: Auto-fetched Supplier Info -->
                    <div id="supplier_info_section" style="display: none;">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Supplier Name</strong></label>
                                    <input type="text" id="supplier_name_display" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Purchase Amount</strong></label>
                                    <input type="text" id="supplier_amount_display" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><strong>Supplier Address</strong></label>
                            <textarea id="supplier_address_display" class="form-control" readonly rows="2"></textarea>
                        </div>

                        <hr>
                        <label><strong>Return Details</strong></label>
                        
                        <div class="form-group">
                            <label>Return Amount *</label>
                            <input type="number" id="supplier_return_amount" class="form-control" placeholder="Enter return amount" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label>Return Reason *</label>
                            <textarea id="supplier_return_reason" class="form-control" placeholder="Why is this being returned?" required rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea id="supplier_return_notes" class="form-control" placeholder="Additional notes..." rows="2"></textarea>
                        </div>
                    </div>

                    <div id="supplier_loading" style="display: none;" class="text-center">
                        <div class="spinner-border text-warning" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Fetching purchase details...</p>
                    </div>

                    <div id="supplier_error" style="display: none;" class="alert alert-danger"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning" id="supplier_submit_btn" style="display: none;">
                        <i class="fas fa-check mr-2"></i>Create Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('css'); ?>
<style>
    /* Create Return Modal - Black text for all elements */
    #createCustomerReturnModal {
        color: #000 !important;
    }
    
    #createCustomerReturnModal .form-control {
        color: #000 !important;
        background-color: #fff !important;
    }
    
    #createCustomerReturnModal .form-control[readonly] {
        background-color: #f8f9fa !important;
        color: #000 !important;
        border: 1px solid #ced4da;
    }
    
    #createCustomerReturnModal textarea.form-control {
        color: #000 !important;
        background-color: #fff !important;
    }
    
    #createCustomerReturnModal textarea.form-control[readonly] {
        background-color: #f8f9fa !important;
        color: #000 !important;
        border: 1px solid #ced4da;
    }
    
    #createCustomerReturnModal label {
        color: #000 !important;
    }
    
    #createCustomerReturnModal .modal-body {
        color: #000 !important;
    }
    
    #createCustomerReturnModal table {
        color: #000 !important;
    }
    
    #createCustomerReturnModal .form-control::placeholder {
        color: #6c757d;
    }
    
    #createCustomerReturnModal .alert {
        color: #000 !important;
    }
    
    #createCustomerReturnModal small {
        color: #000 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script>
// ===== INITIALIZE HIDDEN FIELDS =====
// Create customer return form hidden inputs
let customerReturnForm = document.getElementById('createCustomerReturnForm');
if (customerReturnForm) {
    if (!customerReturnForm.querySelector('input[name="order_id"]')) {
        const orderIdInput = document.createElement('input');
        orderIdInput.type = 'hidden';
        orderIdInput.id = 'customer_order_id';
        orderIdInput.name = 'order_id';
        orderIdInput.value = '';
        customerReturnForm.appendChild(orderIdInput);
    }
}

// Create supplier return form hidden inputs  
let supplierReturnForm = document.getElementById('createSupplierReturnForm');
if (supplierReturnForm) {
    if (!supplierReturnForm.querySelector('input[name="purchase_id"]')) {
        const purchaseIdInput = document.createElement('input');
        purchaseIdInput.type = 'hidden';
        purchaseIdInput.id = 'supplier_purchase_id';
        purchaseIdInput.name = 'purchase_id';
        purchaseIdInput.value = '';
        supplierReturnForm.appendChild(purchaseIdInput);
    }
}

// Load available invoices list
function initInvoicesLoader() {
    const link = document.getElementById('loadInvoicesList');
    if (!link) {
        console.warn('loadInvoicesList link not found');
        return;
    }
    
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const invoicesList = document.getElementById('customer_invoices_list');
        
        if (!invoicesList) {
            console.error('Invoices list element not found');
            return;
        }
        
        // Toggle visibility
        if (invoicesList.style.display === 'none') {
            invoicesList.style.display = 'block';
        } else {
            invoicesList.style.display = 'none';
        }
        
        console.log('Invoices list toggled');
    });
    
    // Add click handlers for invoice items
    const invoiceItems = document.querySelectorAll('.invoice-item');
    invoiceItems.forEach(item => {
        item.addEventListener('click', function() {
            const invoiceNumber = this.dataset.invoice;
            const invoiceInput = document.getElementById('customer_invoice_number');
            
            if (invoiceInput) {
                invoiceInput.value = invoiceNumber;
                // Trigger change event to fetch details
                invoiceInput.dispatchEvent(new Event('change', { bubbles: true }));
                // Hide the list after selection
                document.getElementById('customer_invoices_list').style.display = 'none';
            }
        });
        // Add hover effect
        item.style.borderRadius = '4px';
        item.style.transition = 'background-color 0.2s';
        item.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#e8f1f8';
        });
        item.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'transparent';
        });
    });
}

// Initialize when document is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initInvoicesLoader);
} else {
    initInvoicesLoader();
}

// ===== CUSTOMER RETURN MODAL =====
document.getElementById('customer_invoice_number').addEventListener('change', function() {
    const invoiceNumber = this.value.trim();
    
    console.log('Invoice number entered:', invoiceNumber);
    
    if (!invoiceNumber) {
        document.getElementById('customer_info_section').style.display = 'none';
        document.getElementById('customer_error').style.display = 'none';
        document.getElementById('customer_submit_btn').style.display = 'none';
        return;
    }

    const loadingDiv = document.getElementById('customer_loading');
    const errorDiv = document.getElementById('customer_error');
    const infoDiv = document.getElementById('customer_info_section');
    
    loadingDiv.style.display = 'block';
    errorDiv.style.display = 'none';
    infoDiv.style.display = 'none';
    
    console.log('Fetching from: /admin/api/orders/by-invoice/' + invoiceNumber);
    
    const startTime = performance.now();

    // Fetch order details
    fetch(`/admin/api/orders/by-invoice/${encodeURIComponent(invoiceNumber)}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => {
        console.log('Response received:', response.status, response.statusText);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        const endTime = performance.now();
        console.log('Data received in ' + (endTime - startTime).toFixed(0) + 'ms:', data);
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        if (!data.customer) {
            throw new Error('Invalid response: missing customer data');
        }
        
        // Populate ALL fields
        const fields = {
            'customer_name_display': data.customer?.name || 'N/A',
            'customer_address_display': data.customer?.address || 'N/A',
            'customer_amount_display': `<?php echo e(currency()->symbol ?? 'PKR'); ?>${parseFloat(data.total).toFixed(2)}`
        };
        
        for (const [id, value] of Object.entries(fields)) {
            const el = document.getElementById(id);
            if (el) {
                if (id === 'customer_address_display') {
                    el.textContent = value;
                } else {
                    el.value = value;
                }
            }
        }
        
        // Store order ID
        const orderIdField = document.getElementById('customer_order_id');
        if (orderIdField) {
            orderIdField.value = data.id;
        }
        
        console.log('Products to populate:', data.products);
        populateCustomerProducts(data.products || []);
        
        loadingDiv.style.display = 'none';
        infoDiv.style.display = 'block';
        document.getElementById('customer_submit_btn').style.display = 'block';
    })
    .catch(error => {
        console.error('Fetch ERROR:', error);
        loadingDiv.style.display = 'none';
        errorDiv.style.display = 'block';
        errorDiv.innerHTML = `<strong>❌ Error:</strong> ${error.message}`;
        document.getElementById('customer_submit_btn').style.display = 'none';
    });
});

// Function to populate customer products in table and dropdown
function populateCustomerProducts(products) {
    const productsList = document.getElementById('customer_products_list');
    const productDropdown = document.getElementById('customer_return_product');
    const currency = '<?php echo e(currency()->symbol ?? "PKR"); ?>';
    
    console.log('populateCustomerProducts called with:', products);
    
    if (!productsList || !productDropdown) {
        console.error('Product elements not found - customer_products_list:', productsList, 'customer_return_product:', productDropdown);
        return;
    }
    
    if (!products || products.length === 0) {
        console.warn('No products in invoice');
        productsList.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No products in invoice</td></tr>';
        productDropdown.innerHTML = '<option value="">-- No products available --</option>';
        return;
    }

    // Populate dropdown
    let dropdownHtml = '<option value="">-- Select Product --</option>';
    products.forEach((product) => {
        const unitPrice = product.total / product.quantity;
        dropdownHtml += `<option value="${product.id}" data-quantity="${product.quantity}" data-amount="${product.total}" data-unit-price="${unitPrice.toFixed(2)}" data-product-name="${product.product?.name || 'N/A'}">
            ${product.product?.name || 'N/A'} (Qty: ${product.quantity})
        </option>`;
    });
    productDropdown.innerHTML = dropdownHtml;
    console.log('Dropdown populated with', products.length, 'products');

    // Populate reference table
    let tableHtml = '';
    products.forEach((product) => {
        const unitPrice = product.total / product.quantity;
        const productAmount = product.total;
        
        tableHtml += `
            <tr>
                <td>${product.product?.name || 'N/A'}</td>
                <td><span class="badge badge-primary">${product.quantity}</span></td>
                <td>${currency}${unitPrice.toFixed(2)}</td>
                <td><strong>${currency}${productAmount.toFixed(2)}</strong></td>
            </tr>
        `;
    });
    
    productsList.innerHTML = tableHtml;
    console.log('Table populated with', products.length, 'products');
    
    // Add event listener for dropdown change
    productDropdown.addEventListener('change', onCustomerProductSelected);
}

// Handle product selection
function onCustomerProductSelected() {
    const dropdown = document.getElementById('customer_return_product');
    const selectedOption = dropdown.options[dropdown.selectedIndex];
    
    if (!selectedOption.value) {
        document.getElementById('customer_product_amount').value = '';
        document.getElementById('customer_available_qty').textContent = '0';
        document.getElementById('customer_return_quantity').max = '0';
        document.getElementById('customer_return_quantity').value = '';
        return;
    }
    
    const quantity = parseInt(selectedOption.dataset.quantity);
    const amount = parseFloat(selectedOption.dataset.amount);
    const currency = '<?php echo e(currency()->symbol ?? "PKR"); ?>';
    
    // Update amount field
    document.getElementById('customer_product_amount').value = `${currency}${amount.toFixed(2)}`;
    
    // Update available quantity
    document.getElementById('customer_available_qty').textContent = quantity;
    document.getElementById('customer_return_quantity').max = quantity;
    document.getElementById('customer_return_quantity').value = '';
}

// Customer Return Form Submission
document.getElementById('createCustomerReturnForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const invoiceNumber = document.getElementById('customer_invoice_number').value;
    const productDropdown = document.getElementById('customer_return_product');
    const selectedOption = productDropdown.options[productDropdown.selectedIndex];
    const returnQuantity = document.getElementById('customer_return_quantity').value;
    const returnReason = document.getElementById('customer_return_reason').value;
    const notes = document.getElementById('customer_return_notes').value;
    const orderId = document.getElementById('customer_order_id').value;
    const orderProductId = selectedOption.value;

    if (!invoiceNumber || !selectedOption.value || !returnQuantity || !returnReason) {
        alert('⚠️ Please fill in all required fields');
        return;
    }

    const returnQty = parseInt(returnQuantity);
    const availableQty = parseInt(selectedOption.dataset.quantity);
    
    if (returnQty > availableQty) {
        alert(`⚠️ Return quantity cannot exceed available quantity (${availableQty})`);
        return;
    }

    if (returnQty <= 0) {
        alert('⚠️ Please enter a valid return quantity');
        return;
    }

    // Create return record
    const productAmount = parseFloat(selectedOption.dataset.amount);
    const returnAmount = (productAmount / availableQty) * returnQty;
    
    // Show loading state
    const submitBtn = document.getElementById('customer_submit_btn');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    console.log('Submitting return with data:', {
        order_id: parseInt(orderId),
        order_product_id: parseInt(orderProductId),
        return_quantity: returnQty,
        return_reason: returnReason,
        notes: notes,
        csrf_token: csrfToken ? 'Present' : 'MISSING'
    });
    
    // Save return data to database via API
    fetch('/admin/api/returns/customer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || ''
        },
        body: JSON.stringify({
            order_id: parseInt(orderId),
            order_product_id: parseInt(orderProductId),
            return_quantity: returnQty,
            return_reason: returnReason,
            notes: notes || null
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || `HTTP ${response.status}`);
            }).catch(e => {
                throw new Error(`HTTP ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Return saved successfully:', data);
        alert(`✅ Customer Return Recorded!\n\nInvoice #: ${invoiceNumber}\nProduct: ${selectedOption.dataset.productName}\nReturn Qty: ${returnQty}/${availableQty}\nReturn Amount: <?php echo e(currency()->symbol ?? 'PKR'); ?>${returnAmount.toFixed(2)}\n\n✓ Item marked for return successfully!`);
        
        // Reset form and close modal
        this.reset();
        document.getElementById('customer_info_section').style.display = 'none';
        document.getElementById('customer_submit_btn').style.display = 'none';
        $('#createCustomerReturnModal').modal('hide');
        
        // Reload page to show new return in table
        setTimeout(() => location.reload(), 1000);
    })
    .catch(error => {
        console.error('Error saving return:', error);
        alert(`❌ Error saving return: ${error.message}`);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    });
});

// ===== SUPPLIER RETURN MODAL =====
document.getElementById('supplier_purchase_number').addEventListener('change', function() {
    const purchaseNumber = this.value.trim();
    
    if (!purchaseNumber) {
        document.getElementById('supplier_info_section').style.display = 'none';
        document.getElementById('supplier_error').style.display = 'none';
        document.getElementById('supplier_submit_btn').style.display = 'none';
        return;
    }

    document.getElementById('supplier_loading').style.display = 'block';
    document.getElementById('supplier_error').style.display = 'none';
    document.getElementById('supplier_info_section').style.display = 'none';

    // Fetch purchase details from API
    fetch(`/admin/api/purchases/${purchaseNumber}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Purchase not found');
        return response.json();
    })
    .then(data => {
        // Populate supplier info
        document.getElementById('supplier_name_display').value = data.supplier?.name || 'N/A';
        document.getElementById('supplier_address_display').value = data.supplier?.address || 'N/A';
        document.getElementById('supplier_amount_display').value = `${new Intl.NumberFormat().format(data.total_amount)} <?php echo e(currency()->symbol ?? 'PKR'); ?>`;
        
        // Store purchase ID for submission
        document.getElementById('supplier_purchase_id').value = data.id;
        
        document.getElementById('supplier_loading').style.display = 'none';
        document.getElementById('supplier_info_section').style.display = 'block';
        document.getElementById('supplier_submit_btn').style.display = 'block';
    })
    .catch(error => {
        document.getElementById('supplier_loading').style.display = 'none';
        document.getElementById('supplier_error').style.display = 'block';
        document.getElementById('supplier_error').textContent = 'Error: ' + error.message + ' - Please check the purchase number';
        document.getElementById('supplier_submit_btn').style.display = 'none';
    });
});

// Supplier Return Form Submission
document.getElementById('createSupplierReturnForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const purchaseNumber = document.getElementById('supplier_purchase_number').value;
    const returnAmount = document.getElementById('supplier_return_amount').value;
    const returnReason = document.getElementById('supplier_return_reason').value;
    const notes = document.getElementById('supplier_return_notes').value;

    if (!purchaseNumber || !returnAmount || !returnReason) {
        alert('Please fill in all required fields');
        return;
    }

    // Create a simple return record
    const returnData = {
        purchase_number: purchaseNumber,
        supplier_name: document.getElementById('supplier_name_display').value,
        return_amount: parseFloat(returnAmount),
        return_reason: returnReason,
        notes: notes,
        type: 'supplier'
    };

    // For now, log the data since we don't have a dedicated endpoint
    console.log('Return Data:', returnData);
    
    alert('✅ Supplier return recorded:\n\nPurchase #: ' + purchaseNumber + '\nAmount: ' + returnAmount + '\nReason: ' + returnReason + '\n\nNote: This is a simplified form. Integrate with your backend to save to database.');
    
    // Reset form
    this.reset();
    document.getElementById('supplier_info_section').style.display = 'none';
    document.getElementById('supplier_submit_btn').style.display = 'none';
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('style'); ?>
<style>
  /* Make form controls text white for better readability */
  .modal .form-control,
  .modal .form-control:focus,
  .modal textarea.form-control,
  .modal textarea.form-control:focus {
    color: #ffffff;
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
  }

  .modal .form-control::placeholder {
    color: #999999;
  }

  .modal .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
  }

  /* Readonly inputs styling */
  .modal .form-control[readonly] {
    background-color: #e9ecef;
    color: #495057;
  }

  /* Modal input text color for dropdowns and text inputs */
  .modal input[type="text"],
  .modal input[type="number"],
  .modal input[type="email"],
  .modal textarea {
    color: #212529 !important;
  }

  .modal label {
    color: #212529;
    font-weight: 500;
  }

  /* Ensure text is dark for visibility */
  #customer_invoice_number,
  #supplier_purchase_number,
  #customer_return_amount,
  #customer_return_reason,
  #customer_return_notes,
  #supplier_return_amount,
  #supplier_return_reason,
  #supplier_return_notes {
    color: #212529 !important;
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\returns\index.blade.php ENDPATH**/ ?>