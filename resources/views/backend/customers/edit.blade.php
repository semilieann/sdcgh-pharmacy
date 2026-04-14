@extends('backend.master')

@section('title', 'Create Customer')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.customers.update',$customer->id) }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @method('PUT')
      @csrf
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Name
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter title" name="name"
              value="{{ $customer->name }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Phone
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter phone" name="phone"
              value="{{ $customer->phone }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Address
            </label>
            <input type="text" class="form-control" placeholder="Enter Address" name="address"
              value="{{ $customer->address }}">
          </div>
          <div class="mb-3 col-md-6">
            <label for="customer_type" class="form-label">
              Customer Type
              <span class="text-danger">*</span>
            </label>
            <select class="form-control" name="customer_type" id="customer_type" required>
              <option value="" disabled>Select Customer Type</option>
              <option value="retail" {{ $customer->customer_type == 'retail' ? 'selected' : '' }}>
                Retail (Walk-in customers)
              </option>
              <option value="inpatient" {{ $customer->customer_type == 'inpatient' ? 'selected' : '' }}>
                Inpatient (Admitted in hospital)
              </option>
              <option value="outpatient" {{ $customer->customer_type == 'outpatient' ? 'selected' : '' }}>
                Outpatient (Appointment with doctor)
              </option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Update</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@push('script')
<script>
</script>
@endpush