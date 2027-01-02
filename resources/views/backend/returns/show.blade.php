@extends('backend.master')

@section('title', 'Return Details')

@php
  $supplier = $type === 'supplier';
  $details = [
    ($supplier ? 'Supplier' : 'Customer') => $party,
    ($supplier ? 'Purchase' : 'Sale') => '#' . ($supplier ? $return->purchase_id : $return->order_id),
    ($supplier ? 'Bought' : 'Sold') => $return->quantity,
    'Returned' => $return->return_quantity,
    ($supplier ? 'Kept' : 'Kept by customer') => $return->quantity - $return->return_quantity,
    'Return value' => '₱' . number_format($value, 2),
    'Date' => $return->updated_at?->format('M d, Y h:i A') ?? '-',
    'Reason' => $return->return_reason ?: 'No reason given',
  ];
@endphp

@section('content')
<div class="list-page buy">
  <a href="{{ route('backend.admin.returns.index', $supplier ? ['type' => 'supplier'] : []) }}" class="buy-back">
    <i class="fas fa-arrow-left"></i> Returns
  </a>
  <div class="list-head">
    <h1>{{ $return->medicine->name ?? 'N/A' }}</h1>
  </div>

  <dl class="buy-card return-details">
    @foreach ($details as $label => $value)
    <div>
      <dt>{{ $label }}</dt>
      <dd>{{ $value }}</dd>
    </div>
    @endforeach
  </dl>
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .return-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    max-width: 760px;
  }

  .return-details > :last-child {
    grid-column: 1 / -1;
  }

  .return-details dt {
    font-size: 13px;
    font-weight: 400;
    color: var(--muted);
  }

  .return-details dd {
    margin: 0;
    overflow-wrap: anywhere;
  }
</style>
@endpush
