@extends('backend.master')

@section('title', 'Update Brand')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.brands.update',$brand->id) }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Name
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter title" name="name"
              value="{{ old('name', $brand->name) }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="category_id" class="form-label">
              Category
            </label>
            <select class="form-control" name="category_id" id="category_id">
              <option value="">-- Select Category --</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $brand->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="generic_name" class="form-label">Generic Name</label>
            <input type="text" class="form-control" placeholder="Enter generic name" name="generic_name" value="{{ old('generic_name', $brand->generic_name) }}">
          </div>
          <div class="mb-3 col-md-6">
            <label for="supplier_name" class="form-label">Supplier / Manufacturer</label>
            <input type="text" class="form-control" placeholder="Enter supplier name" name="supplier_name" value="{{ old('supplier_name', $brand->supplier_name) }}">
          </div>
          <div class="mb-3 col-md-6">
            <label for="type" class="form-label">Type</label>
            <select class="form-control" name="type" id="type">
              <option value="">-- Select Type --</option>
              <option value="OTC" {{ old('type', $brand->type) == 'OTC' ? 'selected' : '' }}>OTC (Over-the-Counter)</option>
              <option value="Rx" {{ old('type', $brand->type) == 'Rx' ? 'selected' : '' }}>Rx (Prescription)</option>
              <option value="OTC/Rx" {{ old('type', $brand->type) == 'OTC/Rx' ? 'selected' : '' }}>OTC/Rx</option>
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="suitable_age" class="form-label">Suitable Age</label>
            <select class="form-control" name="suitable_age" id="suitable_age">
              <option value="">-- Select Age Group --</option>
              <option value="Adult" {{ old('suitable_age', $brand->suitable_age) == 'Adult' ? 'selected' : '' }}>Adult</option>
              <option value="Pediatric" {{ old('suitable_age', $brand->suitable_age) == 'Pediatric' ? 'selected' : '' }}>Pediatric (Kids/Toddler)</option>
              <option value="All Ages" {{ old('suitable_age', $brand->suitable_age) == 'All Ages' ? 'selected' : '' }}>All Ages</option>
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" class="form-control" placeholder="e.g. Tablet, Syrup, Capsule" name="unit" value="{{ old('unit', $brand->unit) }}">
          </div>
          <div class="mb-3 col-md-6">
            <label for="thumbnailInput" class="form-label">
              Image
            </label>
            <div class="image-upload-container" id="imageUploadContainer">
              <input type="file" class="form-control" name="brand_image" id="thumbnailInput" accept="image/*" style="display: none;">
              <div class="thumb-preview" id="thumbPreviewContainer">
                <img src="{{ asset('storage/' . $brand->image) }}" alt="Thumbnail Preview"
                  class="img-thumbnail" id="thumbnailPreview" onerror="this.onerror=null; this.src='{{ asset('assets/images/no-image.png') }}'">
                <div class="upload-text d-none">
                  <i class="fas fa-plus-circle"></i>
                  <span>Upload Image</span>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-3 col-md-12">
            <label for="description" class="form-label">
              Description
            </label>
            <textarea class="form-control" placeholder="Enter description" name="description">{{ old('description',$brand->description) }}</textarea>
          </div>
          <div class="mb-3 col-md-12">
            <div class="form-switch px-4">
              <input type="hidden" name="status" value="0">
              <input class="form-check-input" type="checkbox" name="status" id="active"
                value="1" @if($brand->status==1) checked @endif>
              <label class="form-check-label" for="active">
                Active
              </label>
            </div>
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
<script src="{{ asset('js/image-field.js') }}"></script>
@endpush