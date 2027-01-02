@extends('backend.master')

@php($heading = $medicine->exists ? 'Edit medicine' : 'New medicine')
@section('title', $heading)

@section('content')
<div class="list-page buy buy-form">
  <a href="{{ route('backend.admin.medicines.index') }}" class="buy-back"><i class="fas fa-arrow-left"></i> Medicines</a>
  <div class="list-head">
    <h1>{{ $heading }}</h1>
  </div>

  <form method="POST" enctype="multipart/form-data" id="medicine-form"
    action="{{ $medicine->exists ? route('backend.admin.medicines.update', $medicine->id) : route('backend.admin.medicines.store') }}">
    @csrf
    @if ($medicine->exists)
    @method('PUT')
    @endif

    <section class="buy-card">
      <h2>Medicine</h2>
      <div class="medicine-top">
        <label class="medicine-photo">
          <input type="file" name="medicine_image" accept=".jpg,.jpeg,.png,.gif,.webp">
          <img id="medicine-preview" src="{{ $medicine->image ? uploadUrl($medicine->image) : '' }}" alt="" @if (!$medicine->image) hidden @endif onerror="this.hidden = true">
          <span><i class="fas fa-camera"></i> {{ $medicine->image ? 'Change photo' : 'Add photo' }}</span>
          @error('medicine_image')
          <small class="buy-error">{{ $message }}</small>
          @enderror
        </label>
        <div class="buy-details">
          @include('backend.layouts.form-field', ['name' => 'name', 'label' => 'Name', 'value' => $medicine->name, 'required' => true, 'full' => true])
          @include('backend.layouts.form-field', ['name' => 'generic_name', 'label' => 'Generic name', 'value' => $medicine->generic_name])
          @include('backend.layouts.form-field', ['name' => 'sku', 'label' => 'SKU or barcode', 'value' => $medicine->sku, 'required' => true])
        </div>
      </div>
      <div class="buy-details">
        @include('backend.layouts.form-field', ['name' => 'brand_id', 'label' => 'Brand', 'value' => $medicine->brand_id, 'type' => 'select', 'options' => ['' => 'Choose a brand'] + $brands->all(), 'required' => true])
        @include('backend.layouts.form-field', ['name' => 'category_id', 'label' => 'Category', 'value' => $medicine->category_id, 'type' => 'select', 'options' => ['' => 'Choose a category'] + $categories->all(), 'required' => true])
        @include('backend.layouts.form-field', ['name' => 'unit_id', 'label' => 'Unit', 'value' => $medicine->unit_id, 'type' => 'select', 'options' => ['' => 'Choose a unit'] + $units->all(), 'required' => true])
        @include('backend.layouts.form-field', ['name' => 'requires_prescription', 'label' => 'Needs a prescription', 'value' => (int) $medicine->requires_prescription, 'type' => 'select', 'options' => [0 => 'No', 1 => 'Yes']])
        @include('backend.layouts.form-field', ['name' => 'description', 'label' => 'Description', 'value' => $medicine->description, 'type' => 'textarea', 'full' => true])
      </div>
    </section>

    <section class="buy-card">
      <h2>Price</h2>
      <div class="buy-details">
        @include('backend.layouts.form-field', ['name' => 'purchase_price', 'label' => 'Purchase price (₱)', 'value' => $medicine->purchase_price, 'type' => 'number', 'required' => true, 'attributes' => ['min' => 0, 'step' => '0.01', 'inputmode' => 'decimal']])
        @include('backend.layouts.form-field', ['name' => 'price', 'label' => 'Selling price (₱)', 'value' => $medicine->price, 'type' => 'number', 'required' => true, 'attributes' => ['min' => 0, 'step' => '0.01', 'inputmode' => 'decimal']])
        @include('backend.layouts.form-field', ['name' => 'discount_type', 'label' => 'Discount', 'value' => $medicine->discount_type, 'type' => 'select', 'options' => ['' => 'No discount', 'fixed' => 'Amount in ₱', 'percentage' => 'Percent']])
        @include('backend.layouts.form-field', ['name' => 'discount', 'label' => 'Discount value', 'value' => $medicine->discount, 'type' => 'number', 'attributes' => ['min' => 0, 'step' => '0.01', 'inputmode' => 'decimal']])
      </div>
      <p class="medicine-final" id="medicine-final" hidden>Customers pay <strong></strong></p>
    </section>

    <section class="buy-card">
      @if ($medicine->exists)
      <h2>Stock</h2>
      <div class="medicine-stock">
        <span><strong>{{ $medicine->quantity }}</strong> in stock, {{ $medicine->batchStocks->count() }} {{ $medicine->batchStocks->count() === 1 ? 'batch' : 'batches' }}</span>
        <a href="{{ route('backend.admin.medicines.batch-stocks.index', $medicine->id) }}" class="list-btn list-link">See batches</a>
      </div>
      @else
      <h2>First stock</h2>
      <p class="buy-hint">Optional. Leave this empty if the stock will come from a purchase.</p>
      @endif
      <div class="buy-details">
        @if (!$medicine->exists)
        @include('backend.layouts.form-field', ['name' => 'batch_number', 'label' => 'Batch number'])
        @include('backend.layouts.form-field', ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'number', 'attributes' => ['min' => 1, 'inputmode' => 'numeric']])
        @endif
        @include('backend.layouts.form-field', ['name' => 'expire_date', 'label' => 'Expiry date', 'value' => substr((string) $medicine->expire_date, 0, 10), 'type' => 'date'])
        @include('backend.layouts.form-field', ['name' => 'status', 'label' => 'Status', 'value' => (int) $medicine->status, 'type' => 'select', 'options' => [1 => 'Active', 0 => 'Inactive'], 'hint' => 'Inactive medicines are not sold.'])
      </div>
    </section>

    <div class="buy-save">
      <button type="submit" class="list-btn">Save medicine</button>
    </div>
  </form>
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .medicine-top {
    display: grid;
    grid-template-columns: 160px minmax(0, 1fr);
    gap: 14px;
    margin-bottom: 14px;
  }

  .medicine-photo {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 140px;
    margin: 0;
    padding: 10px;
    font-weight: 400 !important;
    color: var(--accent-text);
    text-align: center;
    border: 1px dashed var(--line);
    border-radius: 12px;
  }

  .buy .medicine-photo input {
    position: absolute;
    inset: 0;
    height: 100%;
    opacity: 0;
    cursor: pointer;
  }

  .medicine-photo:focus-within {
    outline: 2px solid var(--accent);
  }

  .medicine-photo img {
    max-width: 100%;
    height: 84px;
    object-fit: contain;
  }

  .medicine-final {
    margin: 14px 0 0;
  }

  .medicine-stock {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
  }

  @media (max-width: 575.98px) {
    .medicine-top {
      grid-template-columns: minmax(0, 1fr);
    }
  }
</style>
@endpush

@push('script')
<script>
  (function() {
    const form = document.getElementById('medicine-form');
    const { price, discount, discount_type: type, medicine_image: photo } = form.elements;
    const final = document.getElementById('medicine-final');

    function showPrice() {
      const on = type.value !== '';
      discount.closest('label').hidden = !on;
      discount.required = on;
      if (!on) discount.value = '';
      const amount = type.value === 'percentage' ? price.value * discount.value / 100 : discount.value;
      final.hidden = !on || !price.value || !discount.value;
      final.querySelector('strong').textContent = '₱' + (price.value - amount).toFixed(2);
    }
    form.addEventListener('input', showPrice);
    showPrice();

    photo.addEventListener('change', function() {
      if (!photo.files[0]) return;
      const preview = document.getElementById('medicine-preview');
      preview.src = URL.createObjectURL(photo.files[0]);
      preview.hidden = false;
    });
  })();
</script>
@endpush
