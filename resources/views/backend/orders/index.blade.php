@extends('backend.master')

@section('title', 'Sale')

@php
  $returned = request()->routeIs('backend.admin.orders.returned');
@endphp

@section('content')
@include('backend.layouts.list-page', [
  'heading' => $returned ? 'Returned sales' : 'Sales',
  'createUrl' => null,
  'searchHint' => $returned ? 'Search customer, medicine or batch' : 'Search customer, invoice or batch',
  'tabs' => [
    ['All sales', route('backend.admin.orders.index'), !$returned],
    ['Returned sales', route('backend.admin.orders.returned'), $returned],
  ],
  'columns' => $returned
    ? ['Medicine', 'Customer', 'Sale ID', 'Batch', 'Bought', 'Returned', 'Sale amount', 'Returned amount', 'Date', 'Reason', '']
    : ['Customer', 'Invoice', 'Sale ID', 'Items', 'Batch', 'Discount', 'Total', 'Status', ''],
])
@endsection

@push('script')
<script>
  $(function() {
    const amount = { render: (value) => peso(value) };
    const action = { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null };

    @if ($returned)
    listTable("{{ route('backend.admin.orders.returned') }}", [
      {
        data: 'product',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value, row.batch_number),
      },
      {
        data: 'customer',
        render: (value, type, row) => `${listCell.text(value)} <small>(sale ${listCell.text(row.saleId)})</small>`,
      },
      { data: 'saleId', visible: false },
      { data: 'batch_number', visible: false },
      { data: 'original_qty' },
      { data: 'return_qty' },
      { data: 'original_amount', ...amount },
      { data: 'return_amount', ...amount },
      // Dates arrive as text, so sorting them would be by month name. Newest sales come first instead.
      { data: 'date', orderable: false },
      { data: 'return_reason', className: 'col-wide', render: (value) => listCell.text(listCell.plain(value)) },
      action,
    ], [[2, 'desc']]);
    @else
    const tones = { Paid: 'good', Due: 'bad' };

    listTable("{{ route('backend.admin.orders.index') }}", [
      {
        data: 'customer',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value, row.invoice_number),
      },
      { data: 'invoice_number', visible: false },
      { data: 'saleId' },
      { data: 'item' },
      { data: 'batch_number' },
      { data: 'discount', ...amount },
      { data: 'total', ...amount },
      {
        data: 'status',
        render: (value) => $(value).filter('.badge').get()
          .map((badge) => listCell.tag(badge.textContent, tones[badge.textContent] ?? 'warn')).join(' '),
      },
      action,
    ], [[2, 'desc']]);
    @endif
  });
</script>
@endpush
