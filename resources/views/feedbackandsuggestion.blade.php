@extends ('components.footer-page-design')

@section('heading')
feedback and suggestion
@endsection

@section('content')
<div class="text-center py-5" style="background-color: #7A0202;">
    <h2 class="fw-bold fs-1 text-light text-uppercase">Feeback Form</h2>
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
                    <input type="number" class="form-control shadow-none py-2 fs-5" id="lname" placeholder="Your contact no." style="color: #7A0202; border-radius: 0px;">
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Email address</label>
            <input type="email" class="form-control shadow-none py-2 fs-5" id="exampleInputEmail1" placeholder="Your email address" aria-describedby="emailHelp" style="color: #7A0202; border-radius: 0px;">
        </div>
        <div class="mb-4">
            <label for="floatingTextarea2" class="form-label fs-4" style="color: #7A0202; font-weight: 500;">Comments</label>
            <textarea class="form-control shadow-none fs-5" placeholder="Leave your feedback here" id="floatingTextarea2" style="height: 100px; border-radius: 0px; color: #7A0202;"></textarea>
        </div>
        <button type="submit" class="btn btn-outline-success fs-4 px-3 py-1 shadow-none" style="border-radius: 0px;">Submit</button>
    </form>
</div>

<div class="mt-5 shadow bg-white row">
    <div class="col-md-6">
        <div class="p-3 pe-2">
            <div class="card w-100 border-0 py-3 text-center" style="background-color: #f5e5ce2e;">
                <div class="card-body">
                    <h5 class="card-title fs-4" style="font-weight: 500; color:#7A0202;">How was your experience</h5>
                    <p class="card-text fs-5" style="color:#7A0202;">Give a short ratings for us!</p>
                    <div class="d-flex justify-content-center align-items-center">
                        <form id="rating-id">
                            <button type="submit" class="btn shadow-none bg-transparent"><i class="fa-regular fa-star fs-4" style="color: #7A0202; cursor: pointer;"></i></button>
                            <button type="submit" class="btn shadow-none bg-transparent"><i class="fa-regular fa-star fs-4" style="color: #7A0202; cursor: pointer;"></i></button>
                            <button type="submit" class="btn shadow-none bg-transparent"><i class="fa-regular fa-star fs-4" style="color: #7A0202; cursor: pointer;"></i></button>
                            <button type="submit" class="btn shadow-none bg-transparent"><i class="fa-regular fa-star fs-4" style="color: #7A0202; cursor: pointer;"></i></button>
                            <button type="submit" class="btn shadow-none bg-transparent"><i class="fa-regular fa-star fs-4" style="color: #7A0202; cursor: pointer;"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="p-3 ps-2">
            <div class="card w-100 border-0 py-3 text-center" style="background-color: #f5e5ce2e;">
                <div class="card-body">
                    <h5 class="card-title fs-4" style="font-weight: 500; color:#7A0202;">How are you feel now?</h5>
                    <p class="card-text fs-5" style="color:#7A0202;">Give a short review</p>
                    <div class="d-flex justify-content-center align-items-center">
                        <a href="https://www.google.com/search?q=brilliant+career+solution&sca_esv=06ee896268a5981c&rlz=1C1CHBF_enIN1113IN1113&sxsrf=ADLYWIKa9afieXpwQb6QdzI5ivXYneW8-Q%3A1730012524343&ei=bOUdZ7fWFImOseMP_b3koA0&oq=brilliant+&gs_lp=Egxnd3Mtd2l6LXNlcnAiCmJyaWxsaWFudCAqAggAMgoQIxiABBgnGIoFMgQQIxgnMg4QABiABBiRAhixAxiKBTIQEC4YgAQYQxjHARiKBRivATILEAAYgAQYkQIYigUyChAAGIAEGEMYigUyERAuGIAEGJECGMcBGIoFGK8BMgsQABiABBiRAhiKBTILEAAYgAQYkQIYigUyDRAAGIAEGLEDGEMYigVIvB9QAFiFE3AAeAGQAQCYAdcBoAGWD6oBBTAuNy4zuAEByAEA-AEBmAIKoAKrEMICCBAAGIAEGLEDwgIREC4YgAQYkQIY0QMYxwEYigXCAgoQLhiABBhDGIoFwgIfEC4YgAQYQxjHARiKBRivARiXBRjcBBjeBBjgBNgBAcICExAuGIAEGLEDGNEDGEMYxwEYigXCAhQQLhiABBiRAhixAxjRAxjHARiKBZgDAOIDBRIBMSBAugYGCAEQARgUkgcFMC4zLjegB8KfAQ&sclient=gws-wiz-serp" target="_blank" class="btn shadow-none btn-outline-success fs-5" style="border-radius: 0px;">Click here<i class="fa-solid fa-location-arrow ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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