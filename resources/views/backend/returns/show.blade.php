@extends('backend.master')

@section('title', 'Return Details')

@section('content')
<section class="content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h2>
                    <i class="fas fa-undo mr-2"></i>Return Details
                </h2>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            @if($type === 'customer')
                                <i class="fas fa-undo mr-2 text-danger"></i>Customer Return
                            @else
                                <i class="fas fa-arrow-left mr-2 text-warning"></i>Supplier Return
                            @endif
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Reference</h6>
                                @if($type === 'customer')
                                    <p class="lead">Order #{{ $return->order_id }}</p>
                                @else
                                    <p class="lead">Purchase #{{ $return->purchase_id }}</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">
                                    @if($type === 'customer')
                                        Customer
                                    @else
                                        Supplier
                                    @endif
                                </h6>
                                @if($type === 'customer')
                                    <p class="lead">{{ $return->order->customer->name ?? 'N/A' }}</p>
                                @else
                                    <p class="lead">{{ $return->purchase->supplier->name ?? 'N/A' }}</p>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Product</h6>
                                <p class="lead">{{ $return->product->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Quantity</h6>
                                <p class="lead">
                                    <span class="badge badge-lg {{ $type === 'customer' ? 'badge-danger' : 'badge-warning' }}">
                                        {{ $return->return_quantity }} units
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Amount</h6>
                                @if($type === 'customer')
                                    <p class="lead text-danger">
                                        {{ currency()->symbol }}{{ number_format($return->return_quantity * ($return->total / $return->quantity), 2) }}
                                    </p>
                                @else
                                    <p class="lead text-warning">
                                        {{ currency()->symbol }}{{ number_format($return->return_quantity * $return->price, 2) }}
                                    </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Return Date</h6>
                                <p class="lead">{{ $return->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <h6 class="text-muted">Return Reason</h6>
                            <div class="border-left border-4 {{ $type === 'customer' ? 'border-danger' : 'border-warning' }} pl-3">
                                @if($return->return_reason)
                                    <p>{{ $return->return_reason }}</p>
                                @else
                                    <p class="text-muted">No reason provided</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('backend.admin.returns.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Returns
                        </a>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Return Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Original Quantity</span>
                                <span class="info-box-number">{{ $return->quantity }}</span>
                            </div>
                        </div>

                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Returned Quantity</span>
                                <span class="info-box-number">{{ $return->return_quantity }}</span>
                            </div>
                        </div>

                        <div class="info-box no-shadow mb-3 bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text">Remaining Quantity</span>
                                <span class="info-box-number">{{ $return->quantity - $return->return_quantity }}</span>
                            </div>
                        </div>

                        <div class="info-box no-shadow">
                            <div class="info-box-content">
                                <span class="info-box-text">Return Percentage</span>
                                <span class="info-box-number">
                                    {{ number_format(($return->return_quantity / $return->quantity) * 100, 1) }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
