@extends('backend.master')

@section('title', 'Inventory Report')

@section('content')
@include('backend.layouts.list-page', [
  'heading' => 'Inventory report',
  'createUrl' => null,
  'searchHint' => 'Search medicine or SKU',
  'exports' => true,
  'columns' => ['Medicine', 'SKU', 'Price', 'Stock'],
])
@endsection

@push('script')
<script>
  $(function() {
    const prices = (value) => String(value ?? '').split(/<br>|<\/?del>/).filter(Boolean);

    // All rows load at once, so Excel, PDF and Print cover the whole list and not just one page
    listTable("{{ route('backend.admin.inventory.report') }}", [
      { data: 'name', className: 'col-main', render: (value) => listCell.media(listCell.initial(value), value) },
      { data: 'sku' },
      {
        data: 'price',
        plain: (value) => parseFloat(prices(value)[0]) || 0,
        render: (value) => {
          const [price, regular] = prices(value);
          return peso(price) + (regular ? `<del>${peso(regular)}</del>` : '');
        },
      },
      {
        data: 'quantity',
        plain: (value, row, type) => type === 'sort' || type === 'type' ? parseInt(value) : value,
        render: (value) => {
          const quantity = parseInt(value);
          if (quantity <= 0) return listCell.tag('Out of stock', 'bad');
          // Same limit as the low stock notifications
          return quantity <= 10 ? listCell.tag(`${value} left`, 'warn') : listCell.text(value);
        },
      },
    ], [[0, 'asc']], { exports: true, serverSide: false });
  });
</script>
@endpush
