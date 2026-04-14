@extends('backend.master')

@section('title', 'Edit Services Page')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Services Page</h3>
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

                    <form action="{{ route('backend.website-content.update-services') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <!-- Title -->
                            <div class="form-group">
                                <label for="title">Page Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                    id="title" name="title" 
                                    value="{{ old('title', $content->title ?? 'Our Services') }}" required>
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

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description">Page Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $content->description ?? '') }}</textarea>
                                <small class="form-text text-muted">Brief description shown above services list</small>
                            </div>

                            <!-- Services Content -->
                            <div class="form-group">
                                <label for="content">Services Content (HTML allowed)</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                    id="content" name="content" rows="10" required>{{ old('content', $content->content ?? '') }}</textarea>
                                @error('content')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    You can enter HTML content here. Example:<br>
                                    &lt;div class="row"&gt;<br>
                                    &lt;div class="col-md-4"&gt;<br>
                                    &lt;h4&gt;Service Name&lt;/h4&gt;<br>
                                    &lt;p&gt;Service Description&lt;/p&gt;<br>
                                    &lt;/div&gt;<br>
                                    &lt;/div&gt;
                                </small>
                            </div>

                            <div class="alert alert-info">
                                <strong>Note:</strong> Currently the services list is hardcoded. To fully customize, you'll need to edit this content or update the blade template directly.
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('frontend.services') }}" class="btn btn-secondary">View Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
