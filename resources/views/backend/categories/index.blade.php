@extends('backend.master')

@section('title', 'Categories')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Categories',
  'createUrl' => auth()->user()->can('category_create') ? route('backend.admin.categories.create') : null,
  'createLabel' => 'Add category',
  'searchHint' => 'Search categories',
  'columns' => [
    'Category',
    'Status',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable("{{ route('backend.admin.categories.index') }}", [
      {
        data: 'name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(row.image, value),
      },
      { data: 'status', render: listCell.status },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[0, 'asc']]);
  });
</script>
@endpush
