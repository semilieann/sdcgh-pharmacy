@extends('backend.master')

@section('title', 'Edit Purchase')

@section('content')
<div id="purchase-edit"></div>
@endsection
@push('style')
<style>
  #purchase-edit {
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
  // Pass purchase_id to React component via URL parameter
  const purchaseId = {{ $purchase->id }};
  if (!window.location.search.includes('purchase_id')) {
    const newUrl = window.location.pathname + '?purchase_id=' + purchaseId;
    window.history.replaceState({}, document.title, newUrl);
  }
</script>
@endpush