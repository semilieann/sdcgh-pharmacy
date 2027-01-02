@extends('backend.master')

@section('title', 'Purchase')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Purchases',
  'createUrl' => auth()->user()->can('purchase_create') ? route('backend.admin.purchase.create') : null,
  'createLabel' => 'Add purchase',
  'searchHint' => 'Search vendor, invoice or batch',
  'bulkDelete' => true,
  'columns' => [
    '<label><input type="checkbox" id="select-all" aria-label="Select all"><span class="select-all-text">Select all on this page</span></label>',
    'Vendor',
    'Invoice',
    'ID',
    'Supplier',
    'Batch',
    'Returned',
    'Total',
    'Date',
    'Status',
    '',
  ],
])
@endsection

@push('script')
<script>
  $(function() {
    const tones = { 'Pending': 'warn', 'Delivered & Paid': 'good', 'Returned': 'bad' };
    const plainText = { render: (value) => listCell.text(listCell.plain(value)) };

    const table = listTable("{{ route('backend.admin.purchase.index') }}", [
      { data: 'checkbox', className: 'col-check', orderable: false, searchable: false, render: null },
      {
        data: 'vendor',
        className: 'col-main',
        render: (value, type, row) => listCell.media(listCell.initial(value), value, listCell.plain(row.invoice_number)),
      },
      { data: 'invoice_number', visible: false },
      { data: 'id' },
      { data: 'supplier_name' },
      { data: 'batch_no', ...plainText },
      { data: 'returned', ...plainText },
      { data: 'total', render: (value) => peso(value) },
      // Dates arrive as text, so sorting them would be by day number. Newest purchases come first instead.
      { data: 'created_at', orderable: false },
      {
        data: 'status',
        render: (value) => listCell.tag(listCell.plain(value), tones[listCell.plain(value)]),
      },
      { data: 'action', className: 'col-action', orderable: false, searchable: false, render: null },
    ]);

    listBulkDelete(table, "{{ route('backend.admin.purchase.bulk-delete') }}", 'purchase');

    $(document).on('click', '.delete-purchase', function(e) {
      e.preventDefault();
      if (!confirm('Are you sure you want to delete this purchase? This action cannot be undone.')) return;

      $.ajax({
        url: $(this).data('route'),
        method: 'DELETE',
        dataType: 'json', // without it the server answers with a redirect, which fails after the delete
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        success(response) {
          if (response.success) {
            alert('Purchase deleted successfully');
            table.ajax.reload();
          }
        },
        error(xhr) {
          alert(xhr.responseJSON?.message || 'Error deleting purchase');
        },
      });
    });
  });
</script>
@endpush
