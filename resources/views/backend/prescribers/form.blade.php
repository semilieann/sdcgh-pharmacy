@extends('backend.master')

@php($heading = $prescriber->exists ? 'Edit prescriber' : 'New prescriber')
@section('title', $heading)

@section('content')
<div class="list-page buy buy-form">
  <a href="{{ route('backend.admin.prescribers.index') }}" class="buy-back"><i class="fas fa-arrow-left"></i> Prescribers</a>
  <div class="list-head">
    <h1>{{ $heading }}</h1>
  </div>

  <form method="POST" enctype="multipart/form-data"
    action="{{ $prescriber->exists ? route('backend.admin.prescribers.update', $prescriber) : route('backend.admin.prescribers.store') }}">
    @csrf
    @if ($prescriber->exists)
    @method('PUT')
    @endif

    <section class="buy-card buy-details">
      @include('backend.layouts.form-field', ['name' => 'name', 'label' => 'Name', 'value' => $prescriber->name, 'required' => true])
      @include('backend.layouts.form-field', ['name' => 'specialization', 'label' => 'Specialization', 'value' => $prescriber->specialization, 'placeholder' => 'Cardiology, Pediatrics...'])
      @include('backend.layouts.form-field', ['name' => 'license_number', 'label' => 'License number', 'value' => $prescriber->license_number])
      @include('backend.layouts.form-field', ['name' => 'status', 'label' => 'Status', 'value' => (int) $prescriber->status, 'type' => 'select', 'options' => [1 => 'Active', 0 => 'Inactive'], 'hint' => 'Only active prescribers can be picked for a new prescription.'])
    </section>

    <section class="buy-card buy-details">
      @include('backend.layouts.form-field', ['name' => 'phone', 'label' => 'Phone', 'value' => $prescriber->phone, 'type' => 'tel'])
      @include('backend.layouts.form-field', ['name' => 'email', 'label' => 'Email', 'value' => $prescriber->email, 'type' => 'email'])
      @include('backend.layouts.form-field', ['name' => 'clinic_name', 'label' => 'Clinic', 'value' => $prescriber->clinic_name, 'full' => true])
      @include('backend.layouts.form-field', ['name' => 'address', 'label' => 'Address', 'value' => $prescriber->address, 'type' => 'textarea', 'full' => true])
    </section>

    <section class="buy-card buy-details">
      @if ($prescriber->image)
      <img src="{{ uploadUrl($prescriber->image) }}" alt="{{ $prescriber->name }}" class="buy-full" style="width: 96px; height: 96px; object-fit: cover; border-radius: 12px;">
      @endif
      @include('backend.layouts.form-field', ['name' => 'image', 'label' => $prescriber->image ? 'Change photo' : 'Photo', 'type' => 'file', 'attributes' => ['accept' => '.jpg,.jpeg,.png,.gif'], 'hint' => 'JPG, PNG or GIF, up to 2 MB.', 'full' => true])
      @include('backend.layouts.form-field', ['name' => 'biography', 'label' => 'Biography', 'value' => $prescriber->biography, 'type' => 'textarea', 'placeholder' => 'Qualifications and experience', 'full' => true])
    </section>

    <div class="buy-save">
      <button type="submit" class="list-btn">Save prescriber</button>
    </div>
  </form>
</div>
@include('backend.purchase.form-styles')
@endsection
