@extends('backend.master')

@section('title', 'Services')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Services',
  'createUrl' => route('backend.admin.services.create'),
  'createLabel' => 'Add service',
  'searchHint' => 'Search services',
  'note' => 'Active services are shown on the website, in this order.',
  'columns' => ['Service', 'Description', 'Order', 'Status', ''],
])
@endsection

@push('script')
<script>
  $(function() {
    listTable(null, [
      { data: 'name', className: 'col-main', render: (value, type, row) => listCell.media(`<span class="list-initial"><i class="fa ${listCell.text(row.icon)}"></i></span>`, value) },
      { data: 'description', className: 'col-wide' },
      { data: 'order' },
      { data: 'status', render: (value) => listCell.tag(value, value === 'Active' ? 'good' : 'bad') },
      {
        data: 'edit',
        className: 'col-action',
        orderable: false,
        searchable: false,
        render: (value, type, row) => listCell.menu({ ...row, question: `Delete ${row.name}? It will also be removed from the website.` }),
      },
    ], [[2, 'asc']], { serverSide: false, processing: false, data: @json($services) });
  });
</script>
@endpush
