@extends('components.master')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex justify-content-center">
        <div class="col-xl-6 col-sm-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add Category</h6>
                <a href="{{ route('category') }}" class="btn btn-primary btn-sm mb-3">Back</a>

                <form id="formCreateCategory" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" id="name">
                        <p></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="description" id="description">
                        <p></p>
                    </div>

                    <button onclick="StoreCategory('#formCreateCategory')" type="button" id="submitCategorybtn"
                        class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const StoreCategory = (form) => {
        let payloads = new FormData($(form)[0]);

        $.ajax({
            type: "POST",
            url: "{{ route('category.store') }}",
            data: payloads,
            dataType: "json",
           contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 200) {
                    $(form).trigger('reset');
                    $('#input').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    window.location.href = "{{ route('category') }}";
                } else {
                    let error = response.errors;

                    if (error.name !=null) {
                        $('#name').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.name);
                    } else {
                        $('#name').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }

                    if (error.description != null) {
                        $('#description').addClass('is-invalid').siblings('p').addClass('text-danger').text(error.description);
                    } else {
                        $('#description').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
                    }
                }
            }
        });
     
    }
</script>
@endsection