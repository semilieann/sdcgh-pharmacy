@extends('backend.master')

@php
  $heading = $prescription->exists ? 'Edit prescription' : 'New prescription';
  $items = old('items', $prescription->items->toArray() ?: [[]]);
  $signature = old('e_signature', $prescription->e_signature);
@endphp
@section('title', $heading)

@section('content')
<div class="list-page buy buy-form">
  <a href="{{ route('backend.admin.prescriptions.index') }}" class="buy-back"><i class="fas fa-arrow-left"></i> Prescriptions</a>
  <div class="list-head">
    <h1>{{ $heading }} <small>{{ $prescription->prescription_number }}</small></h1>
  </div>

  <form method="POST" id="rx-form"
    action="{{ $prescription->exists ? route('backend.admin.prescriptions.update', $prescription) : route('backend.admin.prescriptions.store') }}">
    @csrf
    @if ($prescription->exists)
    @method('PUT')
    @endif

    <section class="buy-card buy-details">
      @include('backend.layouts.form-field', [
        'name' => 'customer_id', 'label' => 'Customer', 'value' => $prescription->customer_id, 'type' => 'select', 'required' => true,
        'options' => ['' => 'Choose a customer'] + $customers->mapWithKeys(fn ($customer) => [$customer->id => $customer->name . ' (' . ucfirst($customer->customer_type) . ')'])->all(),
        'hint' => 'Only inpatients and outpatients are listed.',
      ])
      @include('backend.layouts.form-field', [
        'name' => 'prescriber_id', 'label' => 'Prescriber', 'value' => $prescription->prescriber_id, 'type' => 'select', 'required' => true,
        'options' => ['' => 'Choose a doctor'] + $prescribers->mapWithKeys(fn ($prescriber) => [$prescriber->id => $prescriber->name . ($prescriber->clinic_name ? ', ' . $prescriber->clinic_name : '')])->all(),
      ])
      @include('backend.layouts.form-field', ['name' => 'issue_date', 'label' => 'Issued', 'value' => $prescription->issue_date->format('Y-m-d'), 'type' => 'date', 'required' => true])
      @include('backend.layouts.form-field', ['name' => 'expiry_date', 'label' => 'Valid until', 'value' => $prescription->expiry_date?->format('Y-m-d'), 'type' => 'date', 'required' => true])
      @include('backend.layouts.form-field', ['name' => 'total_refills', 'label' => 'Refills allowed', 'value' => $prescription->total_refills, 'type' => 'number', 'required' => true, 'attributes' => ['min' => 0]])
      @include('backend.layouts.form-field', ['name' => 'diagnosis', 'label' => 'Diagnosis', 'value' => $prescription->diagnosis, 'type' => 'textarea', 'full' => true])
      @include('backend.layouts.form-field', ['name' => 'notes', 'label' => 'Notes', 'value' => $prescription->notes, 'type' => 'textarea', 'full' => true])
    </section>

    <h2>Medicines</h2>
    <div id="rx-items">
      @foreach ($items as $index => $item)
      @include('backend.prescriptions.form-item')
      @endforeach
    </div>
    <template id="rx-item">@include('backend.prescriptions.form-item', ['index' => '__i__', 'item' => []])</template>
    <button type="button" class="list-btn list-link rx-add" id="rx-add"><i class="fas fa-plus"></i> Add another medicine</button>

    <section class="buy-card">
      <h2>Doctor's signature</h2>
      @if ($signature)
      <img src="{{ $signature }}" alt="Saved signature" class="rx-signature">
      <p class="buy-hint">This signature is saved. Sign below only to replace it.</p>
      @endif
      <canvas id="rx-pad" class="rx-signature" aria-label="Sign here"></canvas>
      <input type="hidden" name="e_signature" value="{{ $signature }}">
      <small class="buy-error" id="rx-unsigned" hidden>Please sign in the box.</small>
      <div class="rx-sign-foot">
        <span class="buy-hint">Sign with a finger or the mouse.</span>
        <button type="button" class="list-btn list-link" id="rx-clear">Clear</button>
      </div>
    </section>

    <div class="buy-save">
      <button type="submit" class="list-btn">Save prescription</button>
    </div>
  </form>
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .buy .rx-item {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .rx-item .buy-remove {
    top: 36px;
  }

  #rx-items .rx-item:only-child .buy-remove {
    display: none;
  }

  #rx-items .rx-item:only-child .buy-name {
    padding-right: 0;
  }

  .list-page .rx-add {
    min-height: 44px;
    margin-bottom: 20px;
  }

  /* White in dark mode too, because the signature is saved in black */
  .rx-signature {
    display: block;
    max-width: 100%;
    margin-bottom: 8px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  img.rx-signature {
    max-height: 120px;
  }

  canvas.rx-signature {
    width: 100%;
    height: 170px;
    touch-action: none;
  }

  .rx-sign-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  @media (max-width: 767.98px) {
    .buy .rx-item {
      grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }
  }
</style>
@endpush

@push('script')
<script src="{{ asset('plugins/signature_pad/signature_pad.umd.min.js') }}"></script>
<script>
  (function() {
    const form = document.getElementById('rx-form');
    const items = document.getElementById('rx-items');
    let next = {{ max(array_keys($items)) + 1 }};

    document.getElementById('rx-add').addEventListener('click', function() {
      items.insertAdjacentHTML('beforeend', document.getElementById('rx-item').innerHTML.replaceAll('__i__', next++));
      items.lastElementChild.querySelector('select').focus();
    });

    items.addEventListener('click', function(event) {
      if (event.target.closest('.buy-remove')) event.target.closest('.rx-item').remove();
    });

    const canvas = document.getElementById('rx-pad');
    const pad = new SignaturePad(canvas, { minWidth: 1.5, maxWidth: 2.5 });
    let width = 0;

    // Resizing a canvas clears it, so the strokes are drawn again. Scrolling on a phone also
    // fires resize, so nothing is done while the width stays the same.
    function fit() {
      if (canvas.offsetWidth === width) return;
      width = canvas.offsetWidth;
      const strokes = pad.toData();
      const ratio = Math.max(window.devicePixelRatio || 1, 1);
      canvas.width = canvas.offsetWidth * ratio;
      canvas.height = canvas.offsetHeight * ratio;
      canvas.getContext('2d').scale(ratio, ratio);
      pad.fromData(strokes);
    }
    new ResizeObserver(fit).observe(canvas);

    document.getElementById('rx-clear').addEventListener('click', () => pad.clear());

    form.addEventListener('submit', function(event) {
      if (!pad.isEmpty()) form.e_signature.value = pad.toDataURL('image/png');
      const unsigned = !form.e_signature.value && {{ $prescription->exists ? 'false' : 'true' }};
      document.getElementById('rx-unsigned').hidden = !unsigned;
      if (unsigned) {
        event.preventDefault();
        canvas.scrollIntoView({ block: 'center' });
      }
    });
  })();
</script>
@endpush
