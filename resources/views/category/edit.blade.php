@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class="col-xl-6 col-sm-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Update Category</h6>
                <a href="{{ route('category') }}" class="btn btn-primary btn-sm mb-3">Back</a>

                <form action="{{ route('category.update',$category->id) }}" id="formCreateCategory" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" id="name" value="{{ ($category->name !='')? $category->name :'null' }}">
                        <p></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="description" id="description" value="{{ ($category->description !='')? $category->description :'null' }}"/>
                        <p></p>
                    </div>

                    <button  type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection