@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class=" col-xl-6 col-xl-6 col-sm-6  ">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add Product</h6>
                <a href="{{ route('product') }}" class="btn  rounded-2xl btn-sm btn-primary mb-3 " >Back</a>
                <form method="post" id="formCreateProduct">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" id="name">
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                            <p></p>
                        </select>
                    </div>
                  
                   <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" id="supplier_id" class="form-control">
                        <option value="">Select Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                        <p></p>
                    </select>

                   </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="text" class="form-control" name="stock" id="stock">
                        <p></p>
                    </div>
                    {{-- <div class="mb-3">
                        <label for="">File Upload</label>
                        <input type="file" name="image" id="image" class="form-control">
                        <p></p>
                    </div>
                    --}}
                    <button type="button" id="submitBtn" onclick="StoreProduct('#formCreateProduct')" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- <script type="text/javascript">
    window.onload = function() {
        window.print();
    };
</script> --}}
@endsection

@section('scripts')
<script>
    const StoreProduct = (form)=>{
        let payloads = new FormData($(form)[0]);
        $.ajax({
            type: "post",
            url: "{{ route('product.store') }}",
            data: payloads,
            dataType: "json",
            contentType:false,
            processData:false,
            success: function (response) {
                if(response.status == 200){
                    $(form).trigger('reset');
                    $('#input').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    
                    window.location.href = "{{ route('product') }}";
                }else{
                    let error = response.errors;
                    if(error.name != null){
                        $('#name').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.name);
                    }else{
                        $('#name').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.category_id != null){
                        $('#category_id').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.category_id);
                    }else{
                        $('#category_id').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.supplier_id != null){
                        $('#supplier_id').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.supplier_id);
                    }else{
                        $('#supplier_id').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.price != null){
                        $('#price').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.price);
                    }else{
                        $('#price').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.stock != null){
                        $('#stock').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.stock);
                    }else{
                        $('#stock').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                }
            }
        });
    }
</script>

@endsection
