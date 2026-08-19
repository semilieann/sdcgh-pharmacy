

<?php $__env->startSection('title', 'Batch Stock Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-body p-2 p-md-4 pt-0">
    <div class="row g-3 mb-4 align-items-end">
      <div class="col-md-6">
        <input type="text" id="searchInput" class="form-control" 
               placeholder="Search by Product Name, Batch Number, or Expiry Status"
               style="height: 45px;">
      </div>
      <div class="col-md-3">
        <select id="statusFilter" class="form-control" style="height: 45px;">
          <option value="">All Expiry Status</option>
          <option value="valid">Valid</option>
          <option value="expiring_soon">Near Expiry (30 days)</option>
          <option value="expired">Expired</option>
        </select>
      </div>
      <div class="col-md-3">
        <button id="searchBtn" class="btn bg-gradient-primary w-100" style="height: 45px; font-weight: 600;">
          Search
        </button>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-12">
        <button class="btn btn-success" id="excelBtn">
          <i class="fas fa-download"></i> Download Excel
        </button>
        <button class="btn btn-danger" id="pdfBtn">
          <i class="fas fa-download"></i> Download PDF
        </button>
      </div>
    </div>

    <div id="reportContent">
      <!-- Report will be loaded here -->
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<style>
  .product-section {
    margin-bottom: 30px;
    background: #f9f9f9;
    border-left: 4px solid #007bff;
    padding: 15px;
    border-radius: 4px;
  }

  .product-header {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
  }

  .product-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
  }

  .product-table thead {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
  }

  .product-table th {
    padding: 12px;
    text-align: left;
    font-weight: 600;
    color: #333;
  }

  .product-table td {
    padding: 12px;
    border-bottom: 1px solid #dee2e6;
  }

  .product-table tbody tr:hover {
    background-color: #f5f5f5;
  }

  .badge {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
  }

  .btn-primary {
    background-color: #007bff;
  }

  .sales-history-popup {
    position: relative;
    display: inline-block;
  }

  .sales-details {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    border-radius: 4px;
  }

  .sales-details div {
    background: white;
    word-break: break-word;
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script type="text/javascript">
  $(function() {
    let allData = [];

    // Load report on page load
    loadReport();

    // Search button
    $('#searchBtn').on('click', function() {
      loadReport();
    });

    // Filter buttons
    $('#statusFilter').on('change', function() {
      loadReport();
    });

    // Search on Enter key
    $('#searchInput').on('keypress', function(e) {
      if (e.which == 13) {
        loadReport();
        return false;
      }
    });

    function loadReport() {
      const searchTerm = $('#searchInput').val();
      const statusFilter = $('#statusFilter').val();

      $.ajax({
        url: "<?php echo e(route('backend.admin.batch-stock.report')); ?>",
        type: 'GET',
        data: {
          search: searchTerm,
          filter: statusFilter
        },
        success: function(response) {
          renderReport(response);
        },
        error: function() {
          $('#reportContent').html('<div class="alert alert-danger">Error loading report</div>');
        }
      });
    }

    function renderReport(data) {
      if (!data || data.length === 0) {
        $('#reportContent').html('<div class="alert alert-info">No batch stocks found</div>');
        return;
      }

      // Group data by product
      const grouped = {};
      data.forEach(item => {
        if (!grouped[item.product_id]) {
          grouped[item.product_id] = {
            product_name: item.product_name,
            batches: [],
            totalStock: 0
          };
        }
        grouped[item.product_id].batches.push(item);
        grouped[item.product_id].totalStock += parseInt(item.quantity);
      });

      let html = '';
      $.each(grouped, function(productId, product) {
        html += '<div class="product-section">';
        html += '<div class="product-header">' + product.product_name + ' <span style="color: #666; font-size: 14px;">Total Stock: ' + product.totalStock + '</span></div>';
        html += '<table class="product-table">';
        html += '<thead><tr>';
        html += '<th>Batch #</th>';
        html += '<th>Expiry Date</th>';
        html += '<th>Status</th>';
        html += '<th>Stock</th>';
        html += '<th>Sold</th>';
        html += '<th>Available</th>';
        html += '<th>Sales History</th>';
        html += '</tr></thead>';
        html += '<tbody>';

        product.batches.forEach(batch => {
          const statusClass = batch.status_class || 'secondary';
          const statusText = batch.status_text || 'UNKNOWN';
          
          // Format sales history
          let salesHistoryHtml = '';
          if (batch.sales_history && batch.sales_history.length > 0) {
            salesHistoryHtml = '<div class="sales-history-popup" style="cursor: pointer; text-decoration: underline; color: #007bff;">' + 
                               '<strong>' + batch.sales_history.length + ' sale(s)</strong>' +
                               '<div class="sales-details" style="display: none; position: absolute; background: white; border: 1px solid #ddd; padding: 10px; border-radius: 4px; z-index: 10; min-width: 300px; margin-top: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">';
            batch.sales_history.forEach(sale => {
              salesHistoryHtml += '<div style="padding: 8px; border-bottom: 1px solid #eee; font-size: 12px;">' +
                                  '<strong>Invoice:</strong> ' + sale.invoice + '<br>' +
                                  '<strong>Customer:</strong> ' + sale.customer + '<br>' +
                                  '<strong>Qty:</strong> ' + sale.quantity + '<br>' +
                                  '<strong>Date:</strong> ' + sale.date +
                                  '</div>';
            });
            salesHistoryHtml += '</div></div>';
          } else {
            salesHistoryHtml = '<span style="color: #999;">No sales</span>';
          }
          
          html += '<tr>';
          html += '<td><strong style="color: #0066cc; font-size: 13px;">' + batch.batch_number + '</strong></td>';
          html += '<td>' + batch.expire_date_formatted + '</td>';
          html += '<td><span class="badge bg-' + statusClass + '">' + statusText + '</span></td>';
          html += '<td><strong>' + batch.quantity + '</strong></td>';
          html += '<td><span style="color: #ff6b6b;">' + batch.sold_quantity + '</span></td>';
          html += '<td><strong style="color: #51cf66;">' + batch.available_quantity + '</strong></td>';
          html += '<td style="position: relative;">' + salesHistoryHtml + '</td>';
          html += '</tr>';
        });

        html += '</tbody></table>';
        html += '</div>';
      });

      $('#reportContent').html(html);
    }

    // Handle sales history popup toggle
    $(document).on('click', '.sales-history-popup', function(e) {
      e.stopPropagation();
      $(this).find('.sales-details').slideToggle(200);
      // Hide other popups
      $('.sales-history-popup').not(this).find('.sales-details').slideUp(200);
    });

    // Close popups when clicking outside
    $(document).on('click', function() {
      $('.sales-details').slideUp(200);
    });

    // Export buttons (placeholder)
    $('#excelBtn').on('click', function() {
      alert('Excel export will be implemented');
    });

    $('#pdfBtn').on('click', function() {
      alert('PDF export will be implemented');
    });
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\reports\batch-stock.blade.php ENDPATH**/ ?>