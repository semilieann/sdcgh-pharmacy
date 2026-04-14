@extends('backend.master')

@section('title', 'Edit Purchase')

@section('content')
<div id="purchase-edit" data-purchase-id="{{ $purchase->id }}"></div>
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
  
  .batch-number-readonly {
    background-color: #f5f5f5;
    cursor: not-allowed;
  }
  
  /* Style for read-only date inputs in batch info */
  .form-control-sm[readonly] {
    background-color: #f8f9fa;
    cursor: not-allowed;
    color: #6c757d;
  }
  
  .badge {
    font-size: 0.9rem;
    padding: 0.5rem;
  }
</style>
@endpush
