@extends('backend.master')

@section('title', 'Product Purchase')

@section('content')
<div id="purchase"></div>
@endsection
@push('style')
<style>
  #purchase {
    display: block;
    min-height: 100vh;
    width: 100%;
  }
  
  .react-datepicker-wrapper {
    width: 100%;
    box-sizing: border-box;
  }
</style>
@endpush
@push('script')
<script>
  window.currencySymbol = '{{ currency()->symbol ?? "₱" }}';
  // Ensure purchase_id parameter is in URL for React component detection
  const urlParams = new URLSearchParams(window.location.search);
  const purchaseId = urlParams.get('purchase_id');
  if (purchaseId && !window.location.search.includes('purchase_id')) {
    const newUrl = window.location.pathname + '?purchase_id=' + purchaseId;
    window.history.replaceState({}, document.title, newUrl);
  }
</script>
@endpush