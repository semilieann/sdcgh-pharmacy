@extends('backend.master')

@section('title', 'Create Prescriber')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create New Prescriber</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('backend.admin.prescribers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" required>
                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="license_number" class="form-label">License Number</label>
                    <input type="text" class="form-control @error('license_number') is-invalid @enderror" 
                           name="license_number" value="{{ old('license_number') }}">
                    @error('license_number')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="specialization" class="form-label">Specialization</label>
                    <input type="text" class="form-control @error('specialization') is-invalid @enderror" 
                           placeholder="e.g., Cardiology, Pediatrics" name="specialization" value="{{ old('specialization') }}">
                    @error('specialization')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="clinic_name" class="form-label">Clinic Name</label>
                    <input type="text" class="form-control @error('clinic_name') is-invalid @enderror" 
                           name="clinic_name" value="{{ old('clinic_name') }}">
                    @error('clinic_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                           name="phone" value="{{ old('phone') }}">
                    @error('phone')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}">
                    @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-12">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" 
                              name="address" rows="3">{{ old('address') }}</textarea>
                    @error('address')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           name="image" accept="image/*">
                    <small class="form-text text-muted">Upload a professional photo of the doctor (JPG, PNG, etc.)</small>
                    @error('image')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-12">
                    <label for="biography" class="form-label">Biography</label>
                    <textarea class="form-control @error('biography') is-invalid @enderror" 
                              name="biography" rows="4" placeholder="Enter the doctor's professional biography, qualifications, experience, etc.">{{ old('biography') }}</textarea>
                    @error('biography')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control @error('status') is-invalid @enderror" name="status">
                        <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Prescriber
                </button>
                <a href="{{ route('backend.admin.prescribers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
