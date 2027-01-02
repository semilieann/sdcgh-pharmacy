@extends('backend.master')

@php($heading = $service->exists ? 'Edit service' : 'New service')
@section('title', $heading)

@section('content')
<div class="list-page buy buy-form">
  <a href="{{ route('backend.admin.services.index') }}" class="buy-back"><i class="fas fa-arrow-left"></i> Services</a>
  <div class="list-head">
    <h1>{{ $heading }}</h1>
  </div>

  <form method="POST" action="{{ $service->exists ? route('backend.admin.services.update', $service) : route('backend.admin.services.store') }}">
    @csrf
    @if ($service->exists)
    @method('PUT')
    @endif

    <section class="buy-card buy-details">
      @include('backend.layouts.form-field', ['name' => 'name', 'label' => 'Name', 'value' => $service->name, 'required' => true, 'full' => true])
      @include('backend.layouts.form-field', ['name' => 'description', 'label' => 'Description', 'value' => $service->description, 'type' => 'textarea', 'required' => true, 'full' => true])
      <fieldset class="buy-full service-icons">
        <legend>Icon *</legend>
        {{-- An icon saved earlier that is not in the list stays selectable --}}
        @foreach ($icons + array_filter([$service->icon => $service->icon]) as $icon => $label)
        <label title="{{ $label }}">
          <input type="radio" name="icon" value="{{ $icon }}" aria-label="{{ $label }}" required @checked(old('icon', $service->icon) === $icon)>
          <i class="fa {{ $icon }}"></i>
        </label>
        @endforeach
        @error('icon')
        <small class="buy-error">{{ $message }}</small>
        @enderror
      </fieldset>
      @include('backend.layouts.form-field', ['name' => 'order', 'label' => 'Order', 'value' => $service->order, 'type' => 'number', 'attributes' => ['min' => 0], 'hint' => 'Lower numbers come first.'])
      @include('backend.layouts.form-field', ['name' => 'is_active', 'label' => 'On the website', 'value' => (int) $service->is_active, 'type' => 'select', 'options' => [1 => 'Shown', 0 => 'Hidden']])
    </section>

    <div class="buy-save">
      <button type="submit" class="list-btn">Save service</button>
    </div>
  </form>
</div>
@include('backend.purchase.form-styles')
@endsection

@push('style')
<style>
  .service-icons {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(48px, 1fr));
    gap: 8px;
    min-width: 0;
  }

  .service-icons legend {
    margin-bottom: 4px;
    font-size: 13px;
    color: var(--muted);
  }

  .service-icons label {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    margin: 0;
    font-size: 20px;
    color: var(--muted);
    border: 1px solid var(--line);
    border-radius: 8px;
  }

  .buy .service-icons input {
    position: absolute;
    inset: 0;
    height: 100%;
    margin: 0;
    opacity: 0;
    cursor: pointer;
  }

  .service-icons label:has(input:checked) {
    color: #fff;
    background: var(--accent);
    border-color: var(--accent);
  }

  .service-icons label:has(input:focus-visible) {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
  }

  .service-icons small {
    grid-column: 1 / -1;
  }
</style>
@endpush
