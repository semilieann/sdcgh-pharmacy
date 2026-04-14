@extends('backend.master')

@section('title', 'Global Stock Overview')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-3" style="color: #1e3a8a; font-weight: bold;">Global Stock Overview</h2>
    </div>

    <!-- Search Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('backend.admin.global-stock.overview') }}" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="search" class="form-label">Search Products</label>
                    <input type="text" id="search" name="search" class="form-control" 
                           placeholder="Search by name, SKU, or barcode..."
                           value="{{ $searchTerm }}">
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="lowStock" name="low_stock" 
                               {{ $showLowStockOnly ? 'checked' : '' }}>
                        <label class="form-check-label" for="lowStock">
                            Show Low Stock Only
                        </label>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" style="background-color: #2563eb;">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary h-100" style="border-left: 4px solid #2563eb;">
                <div class="card-body">
                    <div class="font-weight-bold text-primary mb-1" style="color: #6b7280;">Total Products</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-success h-100" style="border-left: 4px solid #10b981;">
                <div class="card-body">
                    <div class="font-weight-bold text-success mb-1" style="color: #6b7280;">In Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #10b981;">{{ $inStockProducts }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-warning h-100" style="border-left: 4px solid #f59e0b;">
                <div class="card-body">
                    <div class="font-weight-bold text-warning mb-1" style="color: #6b7280;">Low Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #f59e0b;">{{ $lowStockProducts }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-danger h-100" style="border-left: 4px solid #ef4444;">
                <div class="card-body">
                    <div class="font-weight-bold text-danger mb-1" style="color: #6b7280;">Out of Stock</div>
                    <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold; color: #ef4444;">{{ $outOfStockProducts }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Stock Levels Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Stock Levels (Aggregated Across All Stores)</h5>
        </div>
        <div class="card-body">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Total Stock</th>
                                <th>Sold</th>
                                <th>Available</th>
                                <th>Batches</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($medicines as $index => $medicine)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $medicine['name'] }}</strong></td>
                                    <td><code>{{ $medicine['sku'] }}</code></td>
                                    <td>
                                        <span class="badge bg-info">{{ $medicine['total_quantity'] }} {{ $medicine['unit'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $medicine['sold_quantity'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $medicine['available_quantity'] == 0 ? 'bg-danger' : ($medicine['available_quantity'] <= 10 ? 'bg-warning' : 'bg-success') }}">
                                            {{ $medicine['available_quantity'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $medicine['batches_count'] }}</span>
                                    </td>
                                    <td>
                                        @if($medicine['available_quantity'] == 0)
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @elseif($medicine['available_quantity'] <= 10)
                                            <span class="badge bg-warning text-dark">Low Stock</span>
                                        @else
                                            <span class="badge bg-success">In Stock</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> No products found matching your search criteria.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left-color: #2563eb !important;
    }
    .border-left-success {
        border-left-color: #10b981 !important;
    }
    .border-left-warning {
        border-left-color: #f59e0b !important;
    }
    .border-left-danger {
        border-left-color: #ef4444 !important;
    }
    .card {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
