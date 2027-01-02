@extends('backend.master')

@section('title', 'Units')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Units',
  'createUrl' => auth()->user()->can('unit_create') ? route('backend.admin.units.create') : null,
  'createLabel' => 'Add unit',
  'searchHint' => 'Search units',
  'columns' => [
    'Unit',
    'Short Name',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable("{{ route('backend.admin.units.index') }}", [
      {
        data: 'title',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value),
      },
      { data: 'short_name' },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[0, 'asc']]);
  });
</script>
@endpush
