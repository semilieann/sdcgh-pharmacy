@extends('backend.master')

@section('title', 'Brands')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Brands',
  'createUrl' => auth()->user()->can('brand_create') ? route('backend.admin.brands.create') : null,
  'createLabel' => 'Add brand',
  'searchHint' => 'Search brands',
  'columns' => [
    'Brand',
    'Generic Name',
    'Category',
    'Type',
    'Suitable Age',
    'Supplier',
    'Status',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable("{{ route('backend.admin.brands.index') }}", [
      {
        data: 'name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(row.image, value, row.generic_name),
      },
      { data: 'generic_name', visible: false },
      { data: 'category' },
      { data: 'type' },
      { data: 'suitable_age' },
      { data: 'supplier_name' },
      { data: 'status', render: listCell.status },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[0, 'asc']]);
  });
</script>
@endpush
