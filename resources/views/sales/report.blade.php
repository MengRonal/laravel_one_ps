@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-line fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Revenue</p>
                    <h6 class="mb-0">${{ number_format($total_revenue, 2) }}</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-shopping-cart fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Sales</p>
                    <h6 class="mb-0">{{ $total_sales_count }}</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-secondary text-center rounded p-4 mt-4">
        <h6 class="mb-4 text-start">Sales Report Details</h6>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th>Date</th>
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Qty</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                        <td>#{{ $sale->id }}</td>
                        <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                        <td>${{ number_format($sale->total, 2) }}</td>
                        <td>{{ $sale->qty }}</td>
                        <td>
                            <!-- Checkout Form -->
                            <form action="{{ route('checkout', $sale->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-credit-card"></i> Pay
                                </button>
                            </form>
                        
                            <!-- Print Button -->
                            <a href="{{ route('sales.print', $sale->customer_id) }}" target="_blank" class="btn btn-success">
                                <i class="fa fa-print"></i> Print
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection