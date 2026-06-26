@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="col-12">
        <div class="bg-secondary rounded h-100 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-4">Customers</h6>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" name="search" value="{{ Request::get('search') }}"
                        placeholder="Search here...">
                    <button type="submit" class="btn-sm btn-danger ml-2">Search</button>
                </form>
            </div>
            <a href="{{ route('customer.create') }}" class="btn  rounded-2xl btn-sm " style="background: hsl(240, 44%, 43%)">Add New</a>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Create Date</th>
                            <th scope="col">Action</th>
                            
                        </tr>
                    </thead>
                    @foreach ($customer_key as $items )
                        <tbody>
                            <tr>
                                <th scope="row">{{ $items->id }}</th>
                                <td>{{ $items->name }}</td>
                                <td>{{ $items->phone }}</td>
                                <td>{{ $items->email }}</td>
                                <td>{{ $items->created_at?->format('d-m-y') }}</td>
                                <td>
                                    <a href="{{ route('customer.edit', $items->id) }}"><span class="text-success"><i class="bi bi-pencil-square"></i></span></a>
                                   <a href="javascript:void(0);" 
                                    onclick="confirmDelete('{{ route('customer.delete', $items->id) }}', '{{ $items->name }}')">
                                    <i class="bi bi-trash"></i>
                                     </a>
                                </td>
                        
                            </tr>
                        
                        </tbody>
                    @endforeach
                </table>
                <div class="d-flex justify-content-between">
                    <div>
                        {{ $customer_key->links() }}
                    </div>
                    <div><a href="{{ route('customer') }}" class="btn btn-sm btn-success">Refresh</a></div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection

