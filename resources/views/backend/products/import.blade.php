@extends('backend.master')

@section('title', 'Import Medicine')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.medicines.import') }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @csrf
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <div class="form-group">
              <label for="exampleInputFile">File input</label>
              <div class="input-group">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" name="file" id="exampleInputFile" required>
                  <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                </div>
                <div class="input-group-append">
                  <a class="input-group-text" href="{{ route('backend.admin.medicines.import',['download-demo' => true]) }}"><i class="fas fa-download"></i> Demo</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-6">
            <button type="submit" class="btn btn-block bg-gradient-primary">Save</button>
            <!-- /.card-body -->
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('style')
<style>
  .select2-container--default .select2-selection--single {
    height: calc(1.5em + 0.75rem + 2px) !important;
  }
</style>

@endpush
@push('script')
<script src="{{ asset('js/image-field.js') }}"></script>
<script>
  // Update file input label with selected filename
  document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('exampleInputFile');
    const fileLabel = document.querySelector('.custom-file-label');
    
    if (fileInput && fileLabel) {
      fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
          fileLabel.textContent = this.files[0].name;
        } else {
          fileLabel.textContent = 'Choose file';
        }
      });
    }
  });
</script>
@endpush