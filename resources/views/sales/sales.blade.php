@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Recent Sales</h6>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>Create New Sale
            </a>
        </div>
       

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">ID</th>
                        <th scope="col">Date</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Seller (User)</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale_key as $sale)
                    <tr>
                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->created_at->format('d M Y') }}</td>
                        <td>{{ $sale->customer->name ?? 'Walk-in' }}</td>
                        <td>{{ $sale->user->name ?? 'Admin' }}</td>
                        <td>${{ number_format($sale->total, 2) }}</td>
                        <td>{{ $sale->qty }}</td>
                        <td>Process!!!</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        <a class="btn btn-sm btn-info" href="{{ route('sales.report') }}">
            <i class="fa fa-eye me-1"></i>View Report
        </a>
    </div>
</div>
@endsection
{{-- <script>
    <script type="text/javascript">
        window.onload = function() {
            window.print();
        };
    </script>
</script> --}}