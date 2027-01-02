@extends('backend.master')

@section('title', 'Batch Stock Report')

@php
  $statuses = ['' => 'All', 'valid' => 'Valid', 'expiring_soon' => 'Near expiry', 'expired' => 'Expired'];
  $current = array_key_exists((string) request('status'), $statuses) ? (string) request('status') : '';
@endphp

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Batch stock report',
  'createUrl' => null,
  'searchHint' => 'Search medicine or batch number',
  'exports' => true,
  'tabs' => collect($statuses)->map(fn ($label, $status) => [
    $label,
    route('backend.admin.batch-stock.report', array_filter(['status' => $status])),
    $status === $current,
  ])->values(),
  'columns' => ['Medicine', 'Batch', 'Expires', 'Status', 'Stock', 'Sold', 'Available', 'Sales'],
])

<div class="modal fade" id="sales-modal" tabindex="-1" role="dialog" aria-labelledby="sales-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sales-title"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <ul class="list-group list-group-flush" id="sales-rows"></ul>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
  $(function() {
    const statuses = { danger: ['Expired', 'bad'], warning: ['Near expiry', 'warn'], success: ['Valid', 'good'] };

    const showsAllBatches = @json($current === '');

    // All rows load at once, so Excel, PDF and Print cover the whole list and not just one page
    const table = listTable(null, [
      {
        data: 'product_name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value, row.batch_number),
      },
      { data: 'batch_number', visible: false },
      { data: 'expire_date_formatted' },
      {
        data: 'status_class',
        plain: (value) => statuses[value][0],
        render: (value) => listCell.tag(...statuses[value]),
      },
      {
        data: 'quantity',
        render: (value, type, row) => listCell.text(value)
          + (showsAllBatches && row.product_total > value ? ` <small>of ${row.product_total} in all batches</small>` : ''),
      },
      { data: 'sold_quantity' },
      {
        data: 'available_quantity',
        render: (value) => value > 0 ? listCell.text(value) : listCell.tag(value, 'bad'),
      },
      {
        data: 'sales_history',
        plain: (value) => value.length,
        render: (value) => value.length
          ? `<button type="button" class="list-link">${value.length} ${value.length === 1 ? 'sale' : 'sales'}</button>`
          : 'No sales',
      },
    ], [[0, 'asc']], {
      exports: true,
      serverSide: false,
      ajax: {
        url: "{{ route('backend.admin.batch-stock.report') }}",
        data: { filter: @json($current) },
        dataSrc(rows) {
          const totals = {};
          rows.forEach((row) => totals[row.product_id] = (totals[row.product_id] || 0) + Number(row.quantity));
          return rows.map((row) => ({ ...row, product_total: totals[row.product_id] }));
        },
      },
    });

    $('#datatables').on('click', '.list-link', function() {
      const row = table.row($(this).closest('tr')).data();
      $('#sales-title').text(`${row.product_name}, ${row.batch_number}`);
      $('#sales-rows').html(row.sales_history.map((sale) => `<li class="list-group-item">
        <strong>${listCell.text(sale.customer)}</strong><br>
        ${listCell.text(sale.quantity)} sold on ${listCell.text(sale.date)}<br>
        Invoice ${listCell.text(sale.invoice)}</li>`).join(''));
      $('#sales-modal').modal('show');
    });
  });
</script>
@endpush
