@extends('backend.master')

@section('title', 'Edit Service')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Service</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('backend.admin.services.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Services
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Service Information</h3>
            </div>
            <form action="{{ route('backend.admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Service Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter service name" value="{{ old('name', $service->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Enter service description" required>{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="icon">Icon <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" required>
                                <option value="">-- Select Icon --</option>
                                @foreach($icons as $key => $value)
                                    <option value="{{ $key }}" {{ old('icon', $service->icon) == $key ? 'selected' : '' }}>
                                        <i class="fa {{ $key }}"></i> {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <small class="form-text text-muted d-block mt-2">
                            Preview: <i id="icon-preview" class="fa {{ old('icon', $service->icon) }}" style="font-size: 2rem; color: #0066b2;"></i>
                        </small>
                        @error('icon')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order">Order</label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" placeholder="Enter display order" value="{{ old('order', $service->order) }}" min="0">
                        <small class="form-text text-muted">Lower numbers appear first</small>
                        @error('order')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active on website
                        </label>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Service
                    </button>
                    <a href="{{ route('backend.admin.services.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('icon').addEventListener('change', function() {
    const iconClass = this.value;
    const preview = document.getElementById('icon-preview');
    preview.className = 'fa ' + iconClass;
});
</script>
@endsection
