@extends('backend.master')

@section('title', 'Vendors')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Vendors',
  'createUrl' => auth()->user()->can('supplier_create') ? route('backend.admin.suppliers.create') : null,
  'createLabel' => 'Add vendor',
  'searchHint' => 'Search name or phone',
  'columns' => [
    'Name',
    'Phone',
    'Address',
    'Added',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable("{{ route('backend.admin.suppliers.index') }}", [
      {
        data: 'name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value),
      },
      { data: 'phone' },
      { data: 'address' },
      { data: 'created_at' },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[0, 'asc']]);
  });
</script>
@endpush
