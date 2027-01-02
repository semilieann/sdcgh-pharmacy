@extends('backend.master')

@section('title', 'Sales Summary')

@section('content')
@include('backend.layouts.list-styles')
<div class="list-page">
  <div class="list-head">
    <h1>Sales summary</h1>
    <button type="button" onclick="window.print()" class="list-btn no-print"><i class="fas fa-print"></i> Print</button>
  </div>
  @include('backend.reports.sale-totals')
  @can('reports_sales')
  <a href="{{ route('backend.admin.sale.report', ['start_date' => $start->format('Y-m-d'), 'end_date' => $end->format('Y-m-d')]) }}" class="list-btn list-link no-print">See each sale</a>
  @endcan
</div>
@endsection
