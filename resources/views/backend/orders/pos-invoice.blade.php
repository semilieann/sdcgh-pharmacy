@extends('backend.master')
@section('title', 'Receipt_'.$order->id)
@section('content')

<div class="card">
  <!-- Main content -->
  <div class="receipt-container mt-0" id="printable-section" style="max-width: {{ $maxWidth}}; font-size: 12px; font-family: 'Courier New', Courier, monospace;">

    {{-- Header --}}
    <div class="text-center">
      @if(readConfig('is_show_logo_invoice'))
      <img src="{{ assetImage(readconfig('site_logo')) }}" height="30" width="70" alt="Logo"><br>
      @endif
      @if(readConfig('is_show_site_invoice'))
      <strong style="font-size:14px;">{{ readConfig('site_name') }}</strong><br>
      @endif
      @if(readConfig('is_show_address_invoice')){{ readConfig('contact_address') }}<br>@endif
      @if(readConfig('is_show_phone_invoice')){{ readConfig('contact_phone') }}<br>@endif
      @if(readConfig('is_show_email_invoice')){{ readConfig('contact_email') }}<br>@endif
    </div>
    <hr>

    {{-- Items --}}
    <table style="width:100%;">
      <tbody>
        @foreach ($order->products as $item)
        <tr>
          <td colspan="2">{{ $item->product->name }}</td>
        </tr>
        <tr>
          @if($item->item_discount_percent > 0)
          @php $beforeSenior = $item->sub_total - $item->discount; @endphp
          <td>&nbsp;&nbsp;{{ $item->quantity }}x{{ number_format($beforeSenior / $item->quantity, 2) }}</td>
          <td class="text-right">{{ number_format($beforeSenior, 2) }}</td>
          @else
          <td>&nbsp;&nbsp;{{ $item->quantity }}x{{ $item->discounted_price }}</td>
          <td class="text-right">{{ number_format($item->total, 2) }}</td>
          @endif
        </tr>
        @if($item->vat_exemption > 0)
        <tr>
          <td>&nbsp;&nbsp;Less VAT (12%)</td>
          <td class="text-right">-{{ number_format($item->vat_exemption, 2) }}</td>
        </tr>
        @endif
        @if($item->item_discount_percent > 0)
        <tr>
          <td>&nbsp;&nbsp;Senior Discount ({{ (float) $item->item_discount_percent }}%)</td>
          <td class="text-right">-{{ number_format($item->item_discount, 2) }}</td>
        </tr>
        @endif
        @endforeach
      </tbody>
    </table>
    <hr>

    {{-- Totals --}}
    <table style="width:100%;">
      <tr>
        <td style="padding-left:12px;">SUBTOTAL</td>
        <td class="text-right">{{ number_format($order->sub_total, 2) }}</td>
      </tr>
      @if($order->discount > 0)
      <tr>
        <td style="padding-left:12px;">DISCOUNT</td>
        <td class="text-right">-{{ number_format($order->discount, 2) }}</td>
      </tr>
      @endif
      <tr>
        <td><strong>AMOUNT TO PAY</strong></td>
        <td class="text-right"><strong>{{ number_format($order->total, 2) }}</strong></td>
      </tr>
      <tr>
        <td style="padding-left:12px;">CASH</td>
        <td class="text-right">{{ number_format($order->paid, 2) }}</td>
      </tr>
      <tr>
        <td style="padding-left:12px;">CHANGE</td>
        <td class="text-right">{{ number_format(max(0, $order->paid - $order->total), 2) }}</td>
      </tr>
    </table>
    <hr>

    <div>Total number of items sold = {{ $order->products->sum('quantity') }}</div>

    @if($order->discount > 0)
    <hr>
    <div><strong>YOU SAVED:</strong></div>
    <table style="width:100%;">
      <tr>
        <td>TOTAL DISCOUNTS</td>
        <td class="text-right">{{ number_format($order->discount, 2) }}</td>
      </tr>
    </table>
    @endif

    @php
      $vatSale = $order->vat > 0 ? $order->vat / 12 * 112 : 0;
      $vatExempt = max(0, round($order->total - $vatSale, 2));
      // Ignore the centavo lost when the VAT was rounded
      $vatExempt = $order->products->sum('vat_exemption') > 0 ? $vatExempt : 0;
    @endphp
    @if($order->vat > 0 || $vatExempt > 0)
    <hr>
    <table style="width:100%;">
      <tr>
        <th style="text-align:left;">TAX CODE</th>
        <th style="text-align:right;">AMOUNT</th>
        <th style="text-align:right;">VAT AMT</th>
      </tr>
      <tr>
        <td>VAT SALE</td>
        <td class="text-right">{{ number_format($order->total - $order->vat - $vatExempt, 2) }}</td>
        <td class="text-right">{{ number_format($order->vat, 2) }}</td>
      </tr>
      <tr>
        <td>VAT EXEMPT</td>
        <td class="text-right">{{ number_format($vatExempt, 2) }}</td>
        <td class="text-right">0.00</td>
      </tr>
      <tr>
        <td>ZERO RATED</td>
        <td class="text-right">0.00</td>
        <td class="text-right">0.00</td>
      </tr>
      <tr>
        <td><strong>TOTAL</strong></td>
        <td class="text-right"><strong>{{ number_format($order->total - $order->vat, 2) }}</strong></td>
        <td class="text-right"><strong>{{ number_format($order->vat, 2) }}</strong></td>
      </tr>
    </table>
    @endif
    <hr>

    {{-- Cashier / Invoice Info --}}
    <div>CASHIER NAME: {{ strtoupper($order->user->name ?? auth()->user()->name) }}</div>
    <div>Sales Invoice No.: {{ $order->invoice_number ?? str_pad($order->id, 11, '0', STR_PAD_LEFT) }}</div>
    <div>{{ date('H:i:s') }} &nbsp; {{ date('d-M-Y') }}</div>
    <hr>

    <div class="text-center">
      <strong>"THIS SERVES AS YOUR SALES INVOICE"</strong>
    </div>
    <hr>

    {{-- Buyer Info --}}
    <div>BUYER'S NAME&nbsp;: _______________________</div>
    <div>ADDRESS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: _______________________</div>
    <div>TIN&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: _______________________</div>
    <div>BUS. STYLE&nbsp;&nbsp;: _______________________</div>
    <hr>

    <div style="font-size:11px; text-align:center;">
      For any concerns on our products and services, please ask our Store Manager.
      To replace/exchange merchandise present this receipt. Subject to standard
      provisions on consumer protection and product warranty.
    </div>
    <hr>

    {{-- Barcode --}}
    <div style="text-align:center;">
      <svg id="invoice-barcode" style="max-width:100%; display:inline-block;"></svg>
      <div style="font-size:10px; margin-top:2px;">{{ $order->invoice_number ?? str_pad($order->id, 11, '0', STR_PAD_LEFT) }}</div>
    </div>

  </div>

  <!-- Print Button -->
  <div class="text-center mt-3 no-print pb-3">
    <button type="button" onclick="window.print()" class="btn bg-gradient-primary text-white"><i class="fas fa-print"></i> Print</button>
    <button type="button" class="btn bg-danger text-white" data-toggle="modal" data-target="#returnModal"><i class="fas fa-undo"></i> Create Return</button>
  </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-undo mr-2"></i>Create Return - Order #{{ $order->id }}
        </h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="returnForm">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="bg-light">
                <tr>
                  <th>Product</th>
                  <th>Qty Purchased</th>
                  <th>Return Qty</th>
                  <th>Return Reason</th>
                </tr>
              </thead>
              <tbody>
                @foreach($order->products as $item)
                <tr>
                  <td>
                    <strong>{{ $item->product->name }}</strong>
                    <input type="hidden" name="return_items[{{ $loop->index }}][order_product_id]" value="{{ $item->id }}">
                  </td>
                  <td class="text-center">{{ $item->quantity }}</td>
                  <td>
                    <input type="number" name="return_items[{{ $loop->index }}][quantity]" 
                           class="form-control form-control-sm"
                           min="0" max="{{ $item->quantity }}" 
                           placeholder="0">
                  </td>
                  <td>
                    <input type="text" name="return_items[{{ $loop->index }}][reason]" 
                           class="form-control form-control-sm"
                           placeholder="Defective, wrong item...">
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="submitReturn">
          <i class="fas fa-check mr-2"></i>Process Return
        </button>
      </div>
    </div>
  </div>
</div>

@push('script')
<script src="{{ asset('plugins/jsbarcode/JsBarcode.all.min.js') }}"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var invoiceNo = '{{ $order->invoice_number ?? str_pad($order->id, 11, "0", STR_PAD_LEFT) }}';
    JsBarcode('#invoice-barcode', invoiceNo, {
      format: 'CODE128',
      width: 1.2,
      height: 40,
      displayValue: false,
      margin: 0
    });
  });
</script>
<script>
  document.getElementById('submitReturn').addEventListener('click', function() {
    const formData = new FormData(document.getElementById('returnForm'));
    const returnItems = [];
    
    document.querySelectorAll('input[name^="return_items"]').forEach(input => {
      const name = input.getAttribute('name');
      const match = name.match(/return_items\[(\d+)\]\[(\w+)\]/);
      if (match) {
        const index = parseInt(match[1]);
        const field = match[2];
        
        if (!returnItems[index]) {
          returnItems[index] = {};
        }
        returnItems[index][field] = input.value;
      }
    });
    
    // Filter out empty returns
    const validReturns = returnItems.filter(item => item && parseInt(item.quantity) > 0);
    
    if (validReturns.length === 0) {
      alert('Please enter at least one return quantity');
      return;
    }
    
    // Send to server
    fetch('{{ route("backend.admin.process-order-return", $order->id) }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ returns: validReturns })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Return processed successfully');
        location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      alert('Error processing return: ' + error);
    });
  });

  window.print();
</script>
@endpush
@endsection

@push('style')
<style>
  .receipt-container {
    border: 1px dotted #000;
    padding: 8px;
  }

  hr {
    border: none;
    border-top: 1px dashed #000;
    margin: 5px 0;
  }

  table {
    width: 100%;
  }

  td,
  th {
    padding: 2px 0;
  }

  .text-right {
    text-align: right;
  }

  @media print {
    @page {
      margin-top: 5px !important;
      margin-left: 0px !important;
      padding-left: 0px !important;
    }

    footer {
      display: none !important;
    }
  }
</style>
@endpush