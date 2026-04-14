@extends('backend.master')

@section('title', 'Batch Stocks - ' . $medicine->name)

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title">
      Batch Stocks for <strong>{{ $medicine->name }}</strong>
    </h3>
    <div class="card-tools">
      <a href="{{ route('backend.admin.medicines.batch-stocks.create', $medicine->id) }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle"></i> Add Batch Stock
      </a>
      <a href="{{ route('backend.admin.medicines.index') }}" class="btn btn-secondary btn-sm"
>        <i class="fas fa-arrow-left"></i> Back to Medicines
      </a>
    </div>
  </div>
  <div class="card-body">
    @if($batchStocks->count() > 0)
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Batch Number</th>
              <th>Quantity</th>
              <th>Expiration Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($batchStocks as $batch)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $batch->batch_number }}</td>
                <td>{{ $batch->quantity }} {{ optional($medicine->unit)->short_name }}</td>
                <td>
                  @if($batch->expire_date)
                    <span class="badge {{ $batch->isExpired() ? 'bg-danger' : ($batch->isExpiringSoon() ? 'bg-warning' : 'bg-success') }}">
                      {{ $batch->expire_date->format('M d, Y') }}
                    </span>
                  @else
                    <span class="badge bg-secondary">No Expiry</span>
                  @endif
                </td>
                <td>
                  @if($batch->isExpired())
                    <span class="badge bg-danger"><i class="fas fa-times-circle"></i> EXPIRED</span>
                  @elseif($batch->isExpiringSoon())
                    <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> NEAR EXPIRY</span>
                  @else
                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> VALID</span>
                  @endif
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ route('backend.admin.medicines.batch-stocks.edit', [$medicine->id, $batch->id]) }}" 
                       class="btn btn-warning btn-sm" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('backend.admin.medicines.batch-stocks.destroy', [$medicine->id, $batch->id]) }}" 
                          method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" 
                              onclick="return confirm('Are you sure?')" title="Delete">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr class="table-active">
              <td colspan="2" class="text-right"><strong>Total Stock:</strong></td>
              <td><strong>{{ $batchStocks->sum('quantity') }} {{ optional($medicine->unit)->short_name }}</strong></td>
              <td colspan="3"></td>
            </tr>
          </tfoot>
        </table>
      </div>
    @else
      <div class="alert alert-info">
        No batch stocks found for this medicine. <a href="{{ route('backend.admin.medicines.batch-stocks.create', $medicine->id) }}">Add one now</a>
      </div>
    @endif
  </div>
</div>
@endsection
