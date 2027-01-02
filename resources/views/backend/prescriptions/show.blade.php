@extends('backend.master')

@section('title', 'Prescription ' . $prescription->prescription_number)

@php
  $status = $prescription->status_label;
  $details = [
    'Customer' => [$prescription->customer->name, ucfirst($prescription->customer->customer_type)],
    'Prescriber' => [$prescription->prescriber->name, implode(', ', array_filter([
      $prescription->prescriber->clinic_name,
      $prescription->prescriber->license_number ? 'License ' . $prescription->prescriber->license_number : null,
    ]))],
    'Issued' => [$prescription->issue_date->format('M d, Y'), null],
    'Valid until' => [$prescription->expiry_date->format('M d, Y'), null],
    'Refills' => [$prescription->total_refills ? $prescription->getRemainingRefills() . ' left' : 'None allowed', $prescription->total_refills ? "{$prescription->refills_used} of {$prescription->total_refills} used" : null],
    'Last changed' => [$prescription->updated_at->format('M d, Y, h:i A'), null],
  ];
@endphp

@section('content')
<div class="list-page buy buy-form">
  <a href="{{ route('backend.admin.prescriptions.index') }}" class="buy-back"><i class="fas fa-arrow-left"></i> Prescriptions</a>
  <div class="list-head">
    <h1>{{ $prescription->prescription_number }} <span @class(['list-tag', 'good' => $status === 'Active', 'bad' => $status === 'Expired'])>{{ $status }}</span></h1>
    <a href="{{ route('backend.admin.prescriptions.exportPdf', $prescription) }}" class="list-btn list-link" target="_blank"><i class="fas fa-file-pdf"></i> PDF</a>
    @can('prescription_update')
    <a href="{{ route('backend.admin.prescriptions.edit', $prescription) }}" class="list-btn"><i class="fas fa-edit"></i> Edit</a>
    @endcan
  </div>

  <section class="buy-card buy-details">
    @foreach ($details as $label => [$value, $note])
    <div class="buy-field">
      <span>{{ $label }}</span>
      <strong>{{ $value }}</strong>
      @if ($note)
      <small>{{ $note }}</small>
      @endif
    </div>
    @endforeach
    @foreach (['Diagnosis' => $prescription->diagnosis, 'Notes' => $prescription->notes] as $label => $value)
    @if ($value)
    <div class="buy-field buy-full">
      <span>{{ $label }}</span>
      {{ $value }}
    </div>
    @endif
    @endforeach
  </section>

  <h2>Medicines</h2>
  @forelse ($prescription->items as $item)
  <section class="buy-card rx-line">
    <div>
      <strong>{{ $item->medicine->name ?? 'N/A' }}</strong>
      <small>{{ implode(' · ', array_filter([$item->dosage, $item->frequency, $item->instructions])) }}</small>
    </div>
    <strong>Qty {{ $item->quantity }}</strong>
  </section>
  @empty
  <p class="buy-empty">No medicines in this prescription.</p>
  @endforelse
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .rx-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .rx-line > strong {
    flex-shrink: 0;
  }
</style>
@endpush
