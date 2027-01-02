@extends('backend.master')

@section('title', 'Edit Purchase')

@section('content')
<div id="purchase-edit" data-purchase-id="{{ $purchase->id }}"></div>
@include('backend.purchase.form-styles')
@endsection
