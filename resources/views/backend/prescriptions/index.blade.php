@extends('backend.master')

@section('title', 'Prescriptions')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Prescriptions',
  'createUrl' => auth()->user()->can('prescription_create') ? route('backend.admin.prescriptions.create') : null,
  'createLabel' => 'New prescription',
  'searchHint' => 'Search customer, number or doctor',
  'columns' => ['Customer', 'Number', 'Prescriber', 'Issued', 'Valid until', 'Refills', 'Status', ''],
])
@endsection

@push('script')
<script>
  $(function() {
    const date = (key) => ({ data: key, plain: (value, row, type) => type === 'sort' || type === 'type' ? row[`${key}_sort`] : value });

    listTable(null, [
      { data: 'customer', className: 'col-main', render: (value, type, row) => listCell.media(listCell.initial(value), value, row.number) },
      { data: 'number', visible: false },
      { data: 'prescriber' },
      date('issued'),
      date('until'),
      { data: 'refills' },
      { data: 'status', render: (value) => listCell.tag(value, { Active: 'good', Expired: 'bad' }[value]) },
      {
        data: 'view',
        className: 'col-action',
        orderable: false,
        searchable: false,
        render: (value, type, row) => listCell.menu({ ...row, question: `Delete prescription ${row.number}? This cannot be undone.` }),
      },
    ], [[3, 'desc']], { serverSide: false, processing: false, data: @json($prescriptions) });
  });
</script>
@endpush
