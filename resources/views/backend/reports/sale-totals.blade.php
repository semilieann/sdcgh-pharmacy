{{-- Date filter and totals, shared by the sales report and the sales summary --}}
@php
  $today = now();
  $lastMonth = $today->copy()->subMonthNoOverflow();
  $ranges = [
    'Today' => [$today, $today],
    'Yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()],
    'Last 7 days' => [$today->copy()->subDays(6), $today],
    'Last 30 days' => [$today->copy()->subDays(29), $today],
    'This month' => [$today->copy()->startOfMonth(), $today],
    'Last month' => [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()],
  ];
  $money = fn ($amount) => ($amount < 0 ? '-' : '') . '₱' . number_format(abs($amount), 2);
  $selected = [$start->format('Y-m-d'), $end->format('Y-m-d')];
@endphp

<form method="GET" class="sales-dates no-print">
  <label>
    <span>Period</span>
    <select id="sales-range">
      <option value="">Chosen dates</option>
      @foreach ($ranges as $label => $range)
      @php($dates = [$range[0]->format('Y-m-d'), $range[1]->format('Y-m-d')])
      <option value="{{ implode(',', $dates) }}" @selected($dates === $selected)>{{ $label }}</option>
      @endforeach
    </select>
  </label>
  <label>
    <span>From</span>
    <input type="date" name="start_date" value="{{ $selected[0] }}" required>
  </label>
  <label>
    <span>To</span>
    <input type="date" name="end_date" value="{{ $selected[1] }}" required>
  </label>
  <button type="submit" class="list-btn">Show</button>
</form>

<section class="sales-totals">
  <div class="sales-net">
    <span>Net sales, {{ $start->format('M d, Y') }}{{ $selected[0] === $selected[1] ? '' : ' to ' . $end->format('M d, Y') }}</span>
    <strong>{{ $money($net) }}</strong>
    <span>{{ $orders->count() }} {{ $orders->count() === 1 ? 'sale' : 'sales' }}</span>
  </div>
  @foreach ([$totals, $payments] as $group)
  <dl>
    @foreach ($group as $label => $amount)
    <dt>{{ $label }}</dt>
    <dd>{{ $money($amount) }}</dd>
    @endforeach
  </dl>
  @endforeach
</section>

@push('style')
<style>
  .sales-dates {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 12px;
    margin-bottom: 14px;
  }

  .sales-dates label {
    min-width: 0;
    margin: 0;
    font-weight: 400 !important;
  }

  .sales-dates span {
    display: block;
    margin-bottom: 4px;
    font-size: 13px;
    color: var(--muted);
  }

  .sales-dates select,
  .sales-dates input {
    width: 100%;
    height: 44px;
    padding: 0 12px;
    font-size: 16px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  body.dark-mode .sales-dates input {
    color-scheme: dark;
  }

  .sales-dates .list-btn {
    min-height: 44px;
  }

  .sales-totals {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px 32px;
    align-items: start;
    margin-bottom: 16px;
    padding: 18px;
    background: var(--surface);
    border-radius: 12px;
  }

  .sales-net span {
    display: block;
    color: var(--muted);
  }

  .sales-net strong {
    font: 800 30px/1.4 Mulish, Lato, sans-serif;
  }

  .sales-totals dl {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 8px 12px;
    margin: 0;
  }

  .sales-totals dt {
    font-weight: 400;
    color: var(--muted);
  }

  .sales-totals dd {
    margin: 0;
    font-weight: 700;
    text-align: right;
  }

  @media (max-width: 991.98px) {
    .sales-totals {
      grid-template-columns: minmax(0, 1fr);
    }

    .sales-totals dl {
      padding-top: 14px;
      border-top: 1px solid var(--line);
    }
  }

  @media (max-width: 575.98px) {
    .sales-dates {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }

    .sales-dates label:first-child,
    .sales-dates .list-btn {
      grid-column: 1 / -1;
      justify-content: center;
    }
  }
</style>
@endpush

@push('script')
<script>
  document.getElementById('sales-range').addEventListener('change', function() {
    if (!this.value) return;
    [this.form.start_date.value, this.form.end_date.value] = this.value.split(',');
    this.form.submit();
  });
</script>
@endpush
