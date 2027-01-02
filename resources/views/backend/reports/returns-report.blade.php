@extends('backend.master')

@section('title', 'Returns Report')

@section('content')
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
                  <strong>Returns Report ({{$start_date}} - {{$end_date}})</strong><br>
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
                    <h3>{{ $customerReturnQty }}</h3>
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
                    <h3>{{ currency()->symbol ?? '' }}{{ number_format($customerReturnValue, 2) }}</h3>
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
                    <h3>{{ $supplierReturnQty }}</h3>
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
                    <h3>{{ currency()->symbol ?? '' }}{{ number_format($supplierReturnValue, 2) }}</h3>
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
                        <th>Unit Price ({{currency()->symbol??''}})</th>
                        <th>Return Value ({{currency()->symbol??''}})</th>
                        <th>Return Reason</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($customerReturns as $index => $return)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                          <a href="{{ route('backend.admin.orders.show', $return->order->id) }}" target="_blank">
                            #{{ $return->order->id }}
                          </a>
                        </td>
                        <td>{{ $return->order->customer->name ?? '-' }}</td>
                        <td>{{ $return->product->name }}</td>
                        <td>
                          <span class="badge badge-danger">{{ $return->return_quantity }}</span>
                        </td>
                        <td>{{ number_format($return->total / $return->quantity, 2, '.', ',') }}</td>
                        <td><strong>{{ number_format($return->return_quantity * ($return->total / $return->quantity), 2, '.', ',') }}</strong></td>
                        <td>
                          @if($return->return_reason)
                            <span class="badge badge-secondary">{{ $return->return_reason }}</span>
                          @else
                            <small class="text-muted">-</small>
                          @endif
                        </td>
                        <td>{{ $return->updated_at->format('d-m-Y') }}</td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="9" class="text-center"><em class="text-muted">No customer returns found.</em></td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <!-- Customer Returns Summary -->
                @if($customerReturns->count() > 0)
                <div class="row mt-3 border-top pt-3">
                  <div class="col-md-6">
                    <h6><strong>Customer Returns Summary</strong></h6>
                    <ul class="list-unstyled">
                      <li>Total Items Returned: <strong>{{ $customerReturnQty }}</strong></li>
                      <li>Total Return Value: <strong>{{ currency()->symbol ?? '' }}{{ number_format($customerReturnValue, 2) }}</strong></li>
                    </ul>
                  </div>
                </div>
                @endif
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
                        <th>Unit Price ({{currency()->symbol??''}})</th>
                        <th>Return Value ({{currency()->symbol??''}})</th>
                        <th>Return Reason</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($supplierReturns as $index => $return)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                          <a href="{{ route('backend.admin.purchase.show', $return->purchase->id) }}" target="_blank">
                            #{{ $return->purchase->id }}
                          </a>
                        </td>
                        <td>{{ $return->purchase->supplier->name ?? '-' }}</td>
                        <td>{{ $return->product->name }}</td>
                        <td>
                          <span class="badge badge-danger">{{ $return->return_quantity }}</span>
                        </td>
                        <td>{{ number_format($return->price, 2, '.', ',') }}</td>
                        <td><strong>{{ number_format($return->return_quantity * $return->purchase_price, 2, '.', ',') }}</strong></td>
                        <td>
                          @if($return->return_reason)
                            <span class="badge badge-secondary">{{ $return->return_reason }}</span>
                          @else
                            <small class="text-muted">-</small>
                          @endif
                        </td>
                        <td>{{ $return->updated_at->format('d-m-Y') }}</td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="9" class="text-center"><em class="text-muted">No supplier returns found.</em></td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <!-- Supplier Returns Summary -->
                @if($supplierReturns->count() > 0)
                <div class="row mt-3 border-top pt-3">
                  <div class="col-md-6">
                    <h6><strong>Supplier Returns Summary</strong></h6>
                    <ul class="list-unstyled">
                      <li>Total Items Returned: <strong>{{ $supplierReturnQty }}</strong></li>
                      <li>Total Return Value: <strong>{{ currency()->symbol ?? '' }}{{ number_format($supplierReturnValue, 2) }}</strong></li>
                    </ul>
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- Grand Total Section -->
            @if($totalReturnQty > 0)
            <div class="row mt-4 border-top pt-3">
              <div class="col-md-4 offset-md-4">
                <table class="table table-sm">
                  <tr>
                    <th>Total Items Returned:</th>
                    <td class="text-right"><strong>{{ $totalReturnQty }}</strong></td>
                  </tr>
                  <tr>
                    <th>Total Return Value:</th>
                    <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($totalReturnValue, 2) }}</strong></td>
                  </tr>
                </table>
              </div>
            </div>
            @endif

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

@push('script')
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
      window.location.href = '{{ route("backend.admin.returns.report") }}?start_date=' + startDate + '&end_date=' + endDate;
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
@endpush
