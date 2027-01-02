@extends('backend.master')

@section('title', 'Sales Report')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Sales report',
  'createUrl' => null,
  'searchHint' => 'Search customer, invoice or batch',
  'above' => 'backend.reports.sale-totals',
  'exports' => true,
  'columns' => ['Customer', 'Invoice', 'Sale ID', 'Date', 'Items', 'Batch', 'Before discount', 'Discount', 'Total', 'Returned', 'Paid', 'Due', 'Status'],
])
@endsection

@push('script')
<script>
  $(function() {
    const amount = { render: (value) => peso(value) };

    listTable(null, [
      { data: 'customer', className: 'col-main', render: (value, type, row) => listCell.media(listCell.initial(value), value, row.invoice) },
      { data: 'invoice', visible: false },
      { data: 'id', render: (value) => `#${listCell.text(value)}` },
      { data: 'date', plain: (value, row, type) => type === 'sort' || type === 'type' ? row.time : value },
      { data: 'items' },
      { data: 'batches', visible: false },
      { data: 'regular', visible: false },
      { data: 'discount', ...amount },
      { data: 'total', ...amount },
      { data: 'returned', ...amount },
      { data: 'paid', ...amount },
      { data: 'due', ...amount },
      {
        data: 'due',
        name: 'status',
        plain: (value) => value > 0 ? 'Due' : 'Paid',
        render: (value) => value > 0 ? listCell.tag('Due', 'bad') : listCell.tag('Paid', 'good'),
      },
    ], [[2, 'desc']], { exports: true, serverSide: false, processing: false, data: @json($rows) });
  });
</script>
@endpush
