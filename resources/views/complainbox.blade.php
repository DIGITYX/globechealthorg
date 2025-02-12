@extends ('components.footer-page-design')

@section('heading')
complain box
@endsection

@section('content')
<div class="text-center py-5" style="background-color: #7A0202;">
    <h2 class="fw-bold fs-1 text-light text-uppercase">Complain Box</h2>
</div>
<div class="bg-white p-5 shadow">
    <form>
        <div class="row mb-3">
            <div class="col-md-6 pe-2">
                <div>
                    <label for="fname" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Full Name</label>
                    <input type="text" class="form-control shadow-none py-2 fs-5" id="fname" placeholder="Your full name" style="color: #7A0202; border-radius: 0px;">
                </div>
            </div>
            <div class="col-md-6 ps-2">
                <div>
                    <label for="lname" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Contact No.</label>
                    <input type="number" class="form-control shadow-none py-2 fs-5" id="lname" placeholder="Your Contact No." style="color: #7A0202; border-radius: 0px;">
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Email address</label>
            <input type="email" class="form-control shadow-none py-2 fs-5" id="exampleInputEmail1" placeholder="Your email address" style="color: #7A0202; border-radius: 0px;">
        </div>
        <div class="mb-3">
            <label for="document" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Complain supported documents</label>
            <input type="file" class="form-control shadow-none py-2 fs-5" id="document" style="color: #7A0202; border-radius: 0px;">
        </div>
        <div class="mb-1">
            <label for="floatingTextarea2" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Comments</label>
            <textarea class="form-control shadow-none fs-5" placeholder="Leave your complain here" id="floatingTextarea2" style="height: 100px; border-radius: 0px; color: #7A0202;"></textarea>
        </div>
        <div class="mb-4">
            <p class="text-danger mb-0">*If your complaint is found to be false or misleading, no action will be taken.</p>
        </div>
        <button type="submit" class="btn btn-outline-success fs-4 px-3 py-1 shadow-none" style="border-radius: 0px;">Submit</button>
    </form>
</div>
@endsection

@section('css')
<style>
    .row {
        --bs-gutter-x: 0rem;
    }

    ::placeholder {
        color: #7A0202 !important;
    }
</style>
@endsection

@section('js')
<script>
    $('#rating-id button').mouseenter(function() {
        $(this).find('.fa-star').removeClass('fa-regular').addClass('fa-solid');
        $(this).prevAll().find('.fa-star').removeClass('fa-regular').addClass('fa-solid');
    }).mouseleave(function() {
        $('#rating-id .fa-star').removeClass('fa-solid').addClass('fa-regular');
    });
</script>
@endsection