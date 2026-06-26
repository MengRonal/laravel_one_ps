@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="col-12">
        <div class="bg-secondary rounded h-100 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-4">Products</h6>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" name="search" value="{{ Request::get('search') }}"
                        placeholder="Search here...">
                    <button type="submit" class="btn-sm btn-danger ml-2">Search</button>
                </form>
            </div>
            <a href="{{ route('product.create') }}" class="btn  rounded-2xl btn-sm " style="background: hsl(240, 44%, 43%)">Add New</a>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Supplier Name</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product_key as $product )
                            <tr>
                                <th scope="row">{{ $product->id }}</th>
                                <td>{{ $product->name }}</td>
                                <td class="text-uppercase">{{ $product->supplier->name ?? 'N/A'}}</td>
                                <td class="">{{ $product->category->name ?? 'N/A'}}</td>
                               
                                <td class="text-success">${{ $product->price }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <a href="{{ route('product.edit', $product->id) }}"><span class="text-success"><i class="bi bi-pencil-square"></i></span></a>
                                    <a href="javascript:void(0);"
                                        onclick="confirmDelete('{{ route('product.delete', $product->id) }}', '{{ $product->name }}')">
                                       <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between">
                    <div>
                        {{ $product_key->links() }}
                    </div>
                    <div><a href="{{ route('product') }}" class="btn btn-sm btn-success">Refresh</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="bi bi-exposure fa-2x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2 fw-bold text-white">ចំនួនផលិតផល</p>
                    <h6 class="mb-0 text-warning">{{ $totalCount }}</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-box-open me-2 fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2 fw-bold text-white">ផលិតផលមានស្តុក</p>
                    <h6 class="mb-0 text-warning">{{ $totalStock }}</h6>

                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                
                <i class="bi bi-tags fa-2x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2 fw-bold text-white">តម្លៃផលិតផលសរុប</p>
                    <h6 class="mb-0 text-primary">$ {{ $totalValue }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection