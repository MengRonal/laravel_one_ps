@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class=" col-xl-6 col-xl-6 col-sm-6  ">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add Suppliers</h6>
                <a href="{{ route('supplier') }}" class="btn  rounded-2xl btn-sm btn-primary mb-3 ">Back</a>
                <form id="formCreatedSupplier" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Supplier Name</label>
                        <input type="text" class="form-control" name="name" id="name">
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <select name="address" id="address" class="form-select">
                            <option value="">Select Address</option>
                            <option value="bmc">BMC </option>
                            <option value="btb">BTB</option>
                            <option value="pp">PP</option>
                            <option value="kp">KP</option>
                            <option value="kps">KPS</option>
                            <option value="tk">TK</option>
                            <option value="pv">PV</option>
                            <option value="bmc">SR</option>
                        </select>
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone">
                        <p></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email">
                        <p></p>
                    </div>
                    <button onclick="StoreSupplier('#formCreatedSupplier')" type="button" id="submitBtn"
                        class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const StoreSupplier = (form)=>{
        let payloads = new FormData($(form)[0]);
        $.ajax({
            type: "post",
            url: "{{ route('supplier.store') }}",
            data: payloads,
            dataType: "json",
            contentType:false,
            processData:false,
            success: function (response) {
                if(response.status == 200){
                    $(form).trigger('reset');
                    $('#input').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    
                    window.location.href = "{{ route('supplier') }}";
                }else{
                    let error = response.errors;
                    if(error.name != null){
                        $('#name').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.name);
                    }else{
                        $('#name').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.address != null){
                        $('#address').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.address);
                    }else{
                        $('#address').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.phone != null){
                        $('#phone').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.phone);
                    }else{
                        $('#phone').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.email != null){
                        $('#email').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.email);
                    }else{
                        $('#email').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                }
            }
        });
    }
</script>

@endsection