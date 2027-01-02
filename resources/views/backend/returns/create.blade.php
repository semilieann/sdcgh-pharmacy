@extends('backend.master')

@section('title', 'New Return')

@php
  $supplier = $type === 'supplier';
  $nameOf = fn ($record) => ($supplier ? $record->supplier?->name : $record->customer?->name) ?? 'N/A';
  $dateOf = fn ($record) => \Carbon\Carbon::parse($supplier ? $record->date : $record->created_at)->format('M d, Y');
  $totalOf = fn ($record) => '₱' . number_format($supplier ? $record->grand_total : $record->total, 2);
@endphp

@section('content')
<div class="list-page buy">
  <a href="{{ route('backend.admin.returns.index', $supplier ? ['type' => 'supplier'] : []) }}" class="buy-back">
    <i class="fas fa-arrow-left"></i> Returns
  </a>
  <div class="list-head">
    <h1>{{ $supplier ? 'Return to a supplier' : 'Return from a customer' }}</h1>
  </div>

  @if (!$record)
  <form method="GET" class="buy-search">
    <i class="fas fa-search" aria-hidden="true"></i>
    @php($hint = $supplier ? 'Search purchase invoice, ID or supplier' : 'Search invoice number or customer')
    <input type="search" name="search" value="{{ $search }}" placeholder="{{ $hint }}" aria-label="{{ $hint }}">
  </form>

  <p>{{ $search !== '' ? 'Tap the one with the returned items.' : ($supplier ? 'Or tap a recent purchase.' : 'Or tap a recent sale.') }}</p>

  @forelse ($records as $row)
  <a class="buy-card return-pick" href="{{ route('backend.admin.returns.create', ['type' => $type, 'id' => $row->id]) }}">
    <span>
      <strong>{{ $nameOf($row) }}</strong>
      <small>{{ $row->invoice_number ?? '#' . $row->id }} · {{ $dateOf($row) }}</small>
    </span>
    <strong>{{ $totalOf($row) }}</strong>
  </a>
  @empty
  <p class="buy-empty">Nothing matches your search.</p>
  @endforelse

  @else
  <section class="buy-card return-pick">
    <span>
      <strong>{{ $nameOf($record) }}</strong>
      <small>{{ $record->invoice_number ?? '#' . $record->id }} · {{ $dateOf($record) }} · {{ $totalOf($record) }}</small>
    </span>
    <a href="{{ route('backend.admin.returns.create', $type) }}">Change</a>
  </section>

  <form method="POST" action="{{ route('backend.admin.returns.store', [$type, $record->id]) }}" id="return-form">
    @csrf
    @foreach ($supplier ? $record->items : $record->products as $item)
    @php($left = $item->quantity - $item->return_quantity)
    @php($unit = $supplier ? $item->purchase_price : $item->total / max(1, $item->quantity))
    <section class="buy-card return-item" data-unit="{{ $unit }}">
      <div>
        <strong>{{ $item->medicine->name ?? 'N/A' }}</strong>
        <small>
          {{ $item->quantity }} {{ $supplier ? 'bought' : 'sold' }} at ₱{{ number_format($unit, 2) }}@if ($item->return_quantity > 0), {{ $item->return_quantity }} already returned @endif
        </small>
      </div>
      @if ($left > 0)
      <div class="buy-qty">
        <button type="button" data-step="-1" aria-label="One less">−</button>
        <input type="number" inputmode="numeric" name="quantities[{{ $item->id }}]" min="0" max="{{ $left }}"
          value="{{ old("quantities.{$item->id}", 0) }}" aria-label="Number of {{ $item->medicine->name ?? 'items' }} returned">
        <button type="button" data-step="1" aria-label="One more">+</button>
      </div>
      @else
      <span class="list-tag">All returned</span>
      @endif
    </section>
    @endforeach

    <label class="buy-card buy-field">
      <span>Reason</span>
      <textarea name="reason" rows="3" maxlength="500" required placeholder="Damaged, expired, wrong item...">{{ old('reason') }}</textarea>
    </label>
    <p class="buy-hint">
      {{ $supplier ? 'Saving takes these items out of your stock.' : 'Returned items are not put back in stock. If they can be sold again, add them in Batch Stocks.' }}
    </p>

    <div class="buy-card return-save">
      <div>
        <span>Return value</span>
        <strong id="return-total">₱0.00</strong>
      </div>
      <button type="submit" class="list-btn">Save return</button>
    </div>
  </form>
  @endif
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .list-page.buy {
    max-width: 760px;
  }

  .return-pick,
  .return-item,
  .return-save {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }

  .return-pick,
  .return-pick:hover {
    color: var(--text);
  }

  .return-pick > a {
    padding: 10px 0;
    color: var(--accent-text);
  }

  .return-item .buy-qty {
    flex: 0 0 140px;
  }

  .buy textarea {
    width: 100%;
    padding: 10px 12px;
    font-size: 16px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .return-save span {
    display: block;
    font-size: 13px;
    color: var(--muted);
  }

  .return-save strong {
    font-size: 22px;
  }

  .return-save .list-btn {
    min-height: 48px;
  }
</style>
@endpush

@push('script')
<script>
  (function() {
    const form = document.getElementById('return-form');
    if (!form) return;

    function showTotal() {
      let total = 0;
      form.querySelectorAll('.return-item').forEach((item) => {
        total += item.dataset.unit * (parseInt(item.querySelector('input')?.value) || 0);
      });
      document.getElementById('return-total').textContent = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    form.addEventListener('click', (e) => {
      const step = Number(e.target.dataset.step);
      if (!step) return;
      const input = e.target.parentNode.querySelector('input');
      input.value = Math.min(input.max, Math.max(0, (parseInt(input.value) || 0) + step));
      showTotal();
    });
    form.addEventListener('input', showTotal);
    form.addEventListener('submit', () => form.querySelector('[type="submit"]').disabled = true);
    showTotal();
  })();
</script>
@endpush
