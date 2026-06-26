@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class=" col-xl-6 col-xl-6 col-sm-6  ">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Update Customer</h6>
                <a href="{{ route('customer') }}" class="btn  rounded-2xl btn-sm btn-primary mb-3 ">Back</a>
                <form action="{{ route('customer.update',$customer->id) }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" name="name" id="name" value="{{ ($customer->name !="")? $customer->name:'null'}}">
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="{{ ($customer->phone != "") ?$customer->phone:'null' }}">
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ ($customer->email != "") ?$customer->email:'null' }}">
                        <p></p>
                    </div>

                    <button  type="submit"
                        class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection