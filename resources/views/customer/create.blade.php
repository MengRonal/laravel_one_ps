@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class=" col-xl-6 col-xl-6 col-sm-6  ">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add Customer</h6>
                <a href="{{ route('customer') }}" class="btn  rounded-2xl btn-sm btn-primary mb-3 " >Back</a>
                <form id="formCreateCustomer" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" name="name" id="name">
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
                   
                    <button onclick="StoreCustomer('#formCreateCustomer')" id="submitCustomerbtn" type="button" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
{{-- <script type="text/javascript">
    window.onload = function() {
        window.print();
    };
</script> --}}

@section('scripts')
<script>
    const StoreCustomer = (form)=>{
        let payloads =new FormData($(form)[0]);
        $.ajax({
            type: "post",
            url: "{{ route('customer.store') }}",
            data: payloads,
            dataType: "json",
            contentType:false,
            processData:false,
            success: function (response) {
                if(response.status == 200){
                    $(form).trigger('reset')
                   $('#input').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');

                    window.location.href = "{{ route('customer') }}"
                }else{
                    let error = response.errors;
                    if(error.name != null){
                        $('#name').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.name);
                    }else{
                        $('#name').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.phone != null){
                        $('#phone').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.phone);
                    }else{
                        $('#phone').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                    if(error.email != null){
                        $('#email').addClass('is-invalid').siblings('p').addClass('text-success').text(error.email);
                    }else{
                        $('#email').removeClass('is-invalid').siblings('p').removeClass('text-success').text('');
                    }
                }
            }
        });
    }
</script>
    
@endsection