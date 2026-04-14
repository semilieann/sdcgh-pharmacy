@extends('backend.master')

@section('title', 'Purchase View')

@section('content')
<div class="card">
  <div class="card-header bg-primary">
    <h3 class="card-title">Purchase View - <strong>#{{ $purchase->id }}</strong></h3>
    <div class="card-tools">
      <a href="{{ route('backend.admin.purchase.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Purchases
      </a>
    </div>
  </div>
  <div class="card-body p-2 p-md-4 pt-3">
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-muted">Supplier Name</span>
            <span class="info-box-number">{{ $purchase->supplier->name }}</span>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-muted">Invoice Number</span>
            <span class="info-box-number">{{ $purchase->invoice_number ?? 'N/A' }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-6">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-muted">Purchase Date</span>
            <span class="info-box-number">{{ \Carbon\Carbon::parse($purchase->date)->format('M d, Y') }}</span>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-muted">Status</span>
            <span class="badge bg-{{ $purchase->status->badgeColor() }} info-box-number">{{ $purchase->status->label() }}</span>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-12">
        <div class="card-body table-responsive p-0" id="table_data">
          <table id="datatables" class="table table-bordered text-center">
            <thead>
              <tr>
                <th data-orderable="false">#</th>
                <th>Product</th>
                <th>Purchase Price{{currency()->symbol??''}}</th>
                <th>Batch Number</th>
                <th>
                  Quantity
                </th>
                <th>
                  Sub Total{{currency()->symbol??''}}
                </th>
              </tr>
            </thead>
            <tbody>
              @foreach ($purchase->items as $key => $item)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ currency()->symbol ?? '' }}{{ number_format($item->purchase_price, 2) }}</td>
                <td>{{ $item->batch_number ?? 'N/A' }}</td>
                <td>{{ $item->quantity }} {{optional($item->product->unit)->short_name}}</td>
                <td>
                  @php
                    $subtotal = $item->purchase_price * $item->quantity;
                    // Apply item-level discount if exists
                    if ($item->discount_value) {
                      if ($item->discount_type === 'percentage') {
                        $subtotal -= ($subtotal * $item->discount_value / 100);
                      } else {
                        $subtotal -= $item->discount_value;
                      }
                    }
                  @endphp
                  {{ currency()->symbol ?? '' }}{{ number_format($subtotal, 2) }}
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="row">
      <!-- Left column with notes -->
      <div class="col-md-6">
        @if($purchase->note)
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h5 class="card-title">Notes</h5>
          </div>
          <div class="card-body">
            <p class="text-muted">{{ $purchase->note }}</p>
          </div>
        </div>
        @endif
      </div>
      
      <!-- Right column with financial summary -->
      <div class="col-md-6">
        <div class="card card-success card-outline">
          <div class="card-header">
            <h5 class="card-title">Financial Summary</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              @php
                // Calculate actual gross total from items
                $grossTotal = $purchase->items->sum(function($item) {
                  return $item->purchase_price * $item->quantity;
                });
                
                // Extract VAT: Net = Gross / 1.12
                $netSubTotal = $grossTotal / 1.12;
                $vatExtracted = $grossTotal - $netSubTotal;
              @endphp
              <table class="table table-borderless">
                <tr>
                  <th style="width: 60%">Gross Total:</th>
                  <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($grossTotal, 2) }}</strong></td>
                </tr>
                <tr>
                  <th>VAT (12% extracted):</th>
                  <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($vatExtracted, 2) }}</strong></td>
                </tr>
                <tr>
                  <th>Subtotal (Net):</th>
                  <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($netSubTotal, 2) }}</strong></td>
                </tr>
                <tr>
                  <th>Discount:</th>
                  <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($purchase->discount_value, 2) }}</strong></td>
                </tr>
                <tr>
                  <th>Shipping:</th>
                  <td class="text-right"><strong>{{ currency()->symbol ?? '' }}{{ number_format($purchase->shipping, 2) }}</strong></td>
                </tr>
                <tr class="bg-light">
                  <th>Total:</th>
                  <td class="text-right"><strong class="text-success" style="font-size: 18px;">{{ currency()->symbol ?? '' }}{{ number_format($netSubTotal + $vatExtracted - $purchase->discount_value + $purchase->shipping, 2) }}</strong></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- <div class="row no-print">
      <div class="col-12">
        <button type="button" onclick="window.print()" class="btn btn-success float-right"><i class="fas fa-print"></i> Print</a>
        </button>
      </div>
    </div> -->
  </div>
</div>
@endsection


@push('script')
@endpush