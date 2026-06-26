@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Create New Sale</h6>

                <form id="saleForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-select bg-dark text-white">
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <select name="product_id" id="product_id" class="form-select bg-dark text-white">
                            <option value="" data-price="0">-- Select Product --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}">
                                {{ $product->name }} (Price: ${{ $product->price }} | Stock: {{ $product->stock }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="qty" id="qty" class="form-control bg-dark text-white" min="1"
                            value="1">
                    </div>

                    <div class="alert alert-dark bg-dark text-white d-flex justify-content-between">
                        <span>Grand Total:</span>
                        <strong>$<span id="total_display">0.00</span></strong>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Complete Transaction</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Calculate total when product or quantity changes
        function calculateTotal() {
            let price = $('#product_id option:selected').data('price') || 0;
            let qty = $('#qty').val() || 0;
            let total = price * qty;
            $('#total_display').text(total.toFixed(2));
        }

        $('#product_id, #qty').on('change keyup', calculateTotal);

        // Submit Form via AJAX
        $('#saleForm').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "{{ route('sales.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if(response.status == 200) {
                        alert("Sale Successful!");
                        window.location.href = "{{ route('sales') }}";
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    alert("Error: " + (xhr.responseJSON.message || "Something went wrong"));
                }
            });
        });
    });
</script>
@endsection