@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class="col-xl-6 col-sm-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Edit Supplier</h6>
                <a href="{{ route('supplier') }}" class="btn rounded-2xl btn-sm btn-primary mb-3">Back</a>

                <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- important for update --}}

                    <div class="mb-3">
                        <label class="form-label">Supplier Name</label>
                        <input type="text" class="form-control" name="name" id="name"
                            value="{{ $supplier->name ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        @php
                        $addresses =
                        ['bmc'=>'BMC','btb'=>'BTB','pp'=>'PP','kp'=>'KP','kps'=>'KPS','tk'=>'TK','pv'=>'PV','sr'=>'SR'];
                        @endphp
                        <select name="address" id="address" class="form-select" required>
                            <option value="">Select Address</option>
                            @foreach($addresses as $key => $label)
                            <option value="{{ $key }}" {{ $supplier->address == $key ? 'selected' : '' }}>{{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone"
                            value="{{ $supplier->phone ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                            value="{{ $supplier->email ?? '' }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection