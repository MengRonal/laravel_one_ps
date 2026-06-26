@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class="col-xl-6 col-sm-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Edit Supplier</h6>
                <a href="{{ route('product') }}" class="btn rounded-2xl btn-sm btn-primary mb-3">Back</a>

               
                <form action="{{ route('product.update', $product->id) }}" method="POST">
                    @csrf
                
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control">
                    </div>
                
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                
                    <div class="mb-3">
                        <label>Supplier</label>
                        <select name="supplier_id" class="form-control">
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                
                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control">
                    </div>
                
                    <div class="mb-3">
                        <label>Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control">
                    </div>
                
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


    