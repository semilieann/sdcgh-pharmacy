@extends('backend.master')

@section('title', 'Prescribers')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Prescribers',
  'createUrl' => auth()->user()->can('prescriber_create') ? route('backend.admin.prescribers.create') : null,
  'createLabel' => 'Add prescriber',
  'searchHint' => 'Search name, clinic or license',
  'columns' => ['Name', 'Specialization', 'License number', 'Clinic', 'Phone', 'Email', 'Status', ''],
])
@endsection

@push('script')
<script>
  $(function() {
    const photo = (row) => row.image
      ? `<img src="${listCell.text(row.image)}" alt="" style="object-fit: cover;">` : listCell.initial(row.name.replace(/^dr\.?\s+/i, ''));

    listTable(null, [
      { data: 'name', className: 'col-main', render: (value, type, row) => listCell.media(photo(row), value, row.specialization) },
      { data: 'specialization', visible: false },
      { data: 'license' },
      { data: 'clinic' },
      { data: 'phone' },
      { data: 'email' },
      { data: 'status', render: listCell.status },
      {
        data: 'edit',
        className: 'col-action',
        orderable: false,
        searchable: false,
        render: (value, type, row) => listCell.menu({
          ...row,
          question: `Delete ${row.name}?` + (row.prescriptions ? ` Their ${row.prescriptions} prescription(s) will be deleted too. To keep those, edit the prescriber and set the status to Inactive.` : ''),
        }),
      },
    ], [[0, 'asc']], { serverSide: false, processing: false, data: @json($prescribers) });
  });
</script>
@endpush
