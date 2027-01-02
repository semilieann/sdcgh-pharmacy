@extends('backend.master')

@section('title', 'Medicines')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Medicines',
  'createUrl' => auth()->user()->can('product_create') ? route('backend.admin.medicines.create') : null,
  'createLabel' => 'Add medicine',
  'searchHint' => 'Search medicine, generic name or batch',
  'bulkDelete' => true,
  'columns' => [
    '<label><input type="checkbox" id="select-all" aria-label="Select all"><span class="select-all-text">Select all on this page</span></label>',
    'Medicine',
    'Generic Name',
    'Batch',
    'Expires',
    'Price',
    'Stock',
    'Unit',
    'Status',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    const table = listTable("{{ route('backend.admin.medicines.index') }}", [
      { data: 'checkbox', className: 'col-check', orderable: false, searchable: false, render: null },
      {
        data: 'name',
        className: 'col-main',
        render: (value, type, row) => listCell.media(row.image, value, row.generic_name),
      },
      { data: 'generic_name', visible: false },
      { data: 'batch_number', render: (value) => listCell.text(listCell.plain(value)) },
      { data: 'expire_date' },
      {
        data: 'price',
        render: (value, type, row) => peso(row.discounted_price)
          + (Number(row.discount) > 0 ? `<del>${peso(String(value).split('<del>')[1])}</del>` : ''),
      },
      {
        data: 'quantity',
        render: (value, type, row) => {
          const unit = row.unit && row.unit !== '-' ? ` ${row.unit}` : '';
          if (Number(value) <= 0) return listCell.tag('Out of stock', 'bad');
          // Same limit as the low stock notifications
          return Number(value) <= 10 ? listCell.tag(`${value}${unit} left`, 'warn') : listCell.text(`${value}${unit}`);
        },
      },
      { data: 'unit', visible: false },
      { data: 'status', render: listCell.status },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ], [[1, 'asc']]);

    listBulkDelete(table, "{{ route('backend.admin.medicines.bulk-delete') }}", 'medicine');
  });
</script>
@endpush
