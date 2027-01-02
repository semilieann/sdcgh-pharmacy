@extends('backend.master')

@section('title', 'Customers')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Customers',
  'createUrl' => auth()->user()->can('customer_create') ? route('backend.admin.customers.create') : null,
  'createLabel' => 'Add customer',
  'searchHint' => 'Search name or phone',
  'columns' => [
    'Name',
    'Phone',
    'Address',
    'Type',
    'Added',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable("{{ route('backend.admin.customers.index') }}", [
      {
        data: 'name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value),
      },
      { data: 'phone' },
      { data: 'address' },
      {
        data: 'customer_type',
        render: (value, type, row) => listCell.tag(value)
          + (Number(row.is_senior_citizen) ? ' ' + listCell.tag('Senior', 'good') : ''),
      },
      { data: 'created_at' },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[0, 'asc']]);
  });
</script>
@endpush
