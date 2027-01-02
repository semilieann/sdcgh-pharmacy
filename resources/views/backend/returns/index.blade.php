@extends('backend.master')

@section('title', 'Returns Management')

@php
  $supplier = $type === 'supplier';
@endphp

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Returns',
  'createUrl' => route('backend.admin.returns.create', $type),
  'createLabel' => 'New return',
  'searchHint' => $supplier ? 'Search medicine or supplier' : 'Search medicine or customer',
  'tabs' => [
    ['From customers', route('backend.admin.returns.index'), !$supplier],
    ['To suppliers', route('backend.admin.returns.index', ['type' => 'supplier']), $supplier],
  ],
  'note' => 'Total value: ₱' . number_format($returns->sum('value'), 2),
  'columns' => ['Medicine', $supplier ? 'Supplier' : 'Customer', $supplier ? 'Purchase ID' : 'Sale ID', 'Returned', 'Value', 'Date', 'Reason', ''],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable(null, [
      { data: 'product', className: 'col-main', render: (value, type, row) => listCell.media(listCell.initial(value), value, row.party) },
      { data: 'party', visible: false },
      { data: 'reference' },
      { data: 'quantity' },
      { data: 'value', render: (value) => peso(value) },
      { data: 'date', plain: (value, row, type) => type === 'sort' || type === 'type' ? row.sort_date : value },
      { data: 'reason', className: 'col-wide' },
      {
        data: 'url',
        className: 'col-action',
        orderable: false,
        searchable: false,
        render: (value) => `<a class="btn" href="${listCell.text(value)}"><i class="fas fa-eye"></i> View return</a>`,
      },
    ], [[5, 'desc']], { serverSide: false, processing: false, data: @json($returns) });
  });
</script>
@endpush
