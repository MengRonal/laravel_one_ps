@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="col-12">
       
        <div class="bg-secondary rounded h-100 p-4">
           
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-4">Categorys</h6>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" name="search" value="{{ Request::get('search') }}" placeholder="Search here...">
                    <button type="submit" class="btn-sm btn-danger ml-2">Search</button>
                </form>
            </div>
            <a href="{{ route('category.create') }}" class="btn  rounded-2xl btn-sm " style="background: hsl(240, 44%, 43%)">Add New</a>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category_key as $items)
                            <tr>
                                <th scope="row">{{ $items->id }}</th>
                                <td>{{ $items->name }}</td>
                                <td>{{ $items->description }}</td>
                                <td>{{ $items->created_at?->format("d-m-y") }}</td>
                                <td>
                                    <a href="{{ route('category.edit', $items->id) }}"><span class="text-success"><i class="bi bi-pencil-square"></i></span></a>
                                    <a href="javascript:void(0);" 
                                        onclick="confirmDelete('{{ route('category.delete', $items->id) }}', '{{ $items->name }}')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                       
                        
                    </tbody>
                </table>
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="show-page">
                            {{ $category_key->links() }}
                        </div>
                    </div>
                    <div><a href="{{ route('category') }}" class="btn btn-sm btn-success">Refresh</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')

@endsection