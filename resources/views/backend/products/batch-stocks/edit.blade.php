@extends('backend.master')

@section('title', 'Edit Batch Stock - ' . $medicine->name)

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Edit Batch Stock for <strong>{{ $medicine->name }}</strong></h3>
  </div>
  <div class="card-body">
    <form action="{{ route('backend.admin.medicines.batch-stocks.update', [$medicine->id, $batchStock->id]) }}" method="POST" class="form">
      @csrf
      @method('PUT')
      
      <div class="row">
        <div class="col-md-6">
          <div class="mb-3">
            <label for="batch_number" class="form-label">
              Batch Number
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control @error('batch_number') is-invalid @enderror" 
                   id="batch_number" name="batch_number" 
                   placeholder="Enter batch number" 
                   value="{{ old('batch_number', $batchStock->batch_number) }}" required>
            @error('batch_number')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-md-6">
          <div class="mb-3">
            <label for="quantity" class="form-label">
              Quantity
              <span class="text-danger">*</span>
            </label>
            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                   id="quantity" name="quantity" 
                   placeholder="Enter quantity" 
                   value="{{ old('quantity', $batchStock->quantity) }}" min="0" required>
            @error('quantity')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="mb-3">
            <label for="expire_date" class="form-label">
              Expiration Date
            </label>
            <div class="input-group date" id="expireDatePicker" data-target-input="nearest">
              <input type="text" class="form-control datetimepicker-input @error('expire_date') is-invalid @enderror" 
                     id="expire_date" placeholder="Select expiration date" 
                     data-target="#expireDatePicker" name="expire_date"
                     value="{{ old('expire_date', $batchStock->expire_date?->format('Y-m-d')) }}" />
              <div class="input-group-append" data-target="#expireDatePicker" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
            @error('expire_date')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <button type="submit" class="btn bg-gradient-primary">Update Batch Stock</button>
          <a href="{{ route('backend.admin.medicines.batch-stocks.index', $medicine->id) }}" class="btn btn-secondary">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('script')
<script>
  $(function() {
    $('#expireDatePicker').datetimepicker({
      format: 'YYYY-MM-DD'
    });
  });
</script>
@endpush
