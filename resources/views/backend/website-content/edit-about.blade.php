@extends('backend.master')

@section('title', 'Edit About Us Page')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit About Us Page</h3>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('backend.website-content.update-about') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <!-- Title -->
                            <div class="form-group">
                                <label for="title">Page Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                    id="title" name="title" 
                                    value="{{ old('title', $content->title ?? 'About SDCGH') }}" required>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Subtitle -->
                            <div class="form-group">
                                <label for="subtitle">Subtitle</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle" 
                                    value="{{ old('subtitle', $content->subtitle ?? '') }}">
                            </div>

                            <!-- Company Name -->
                            <div class="form-group">
                                <label for="company_name">Company/Hospital Name</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                    id="company_name" name="company_name" 
                                    value="{{ old('company_name', $content->company_name ?? 'SDCGH Pharmacy') }}" required>
                                @error('company_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Company Overview -->
                            <div class="form-group">
                                <label for="company_overview">Company Overview</label>
                                <textarea class="form-control @error('company_overview') is-invalid @enderror" 
                                    id="company_overview" name="company_overview" rows="4" required>{{ old('company_overview', $content->company_overview ?? '') }}</textarea>
                                @error('company_overview')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Main description of your hospital/pharmacy</small>
                            </div>

                            <!-- Mission -->
                            <div class="form-group">
                                <label for="mission">Mission Statement</label>
                                <input type="text" class="form-control @error('mission') is-invalid @enderror" 
                                    id="mission" name="mission" 
                                    value="{{ old('mission', $content->mission ?? '') }}" required>
                                @error('mission')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Vision -->
                            <div class="form-group">
                                <label for="vision">Vision Statement</label>
                                <input type="text" class="form-control @error('vision') is-invalid @enderror" 
                                    id="vision" name="vision" 
                                    value="{{ old('vision', $content->vision ?? '') }}" required>
                                @error('vision')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description">Additional Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $content->description ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('frontend.about') }}" class="btn btn-secondary">View Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
