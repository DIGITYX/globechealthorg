<x-DefaultLayout subheading="Institute Dashboard">
    <main class="vh-100 w-100">
        <div class="row h-100 w-100">
            <div class="col-md-2 shadow pt-4">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <img src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="centre-name" class="rounded-circle" style="height: 10vh; width: 10vh;">
                </div>
                <h5 class="fze main-font text-capitalize text-center mb-2 fw-semibold">{{ $instituteDocuments->institute_name }}</h5>
                <p class="text-center mb-4 text-capitalize fze main-font font-500">institute panel</p>
                <div class="nav flex-column nav-pills px-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link font-500 active text-capitalize main-font fze" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" aria-controls="v-pills-dashboard" aria-selected="true">dashboard</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students" type="button" role="tab" aria-controls="v-pills-new-students" aria-selected="false">new students</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-students-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students" type="button" role="tab" aria-controls="v-pills-old-students" aria-selected="false">old students</button>
                </div>
            </div>
            <div class="col-md-10">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel" aria-labelledby="v-pills-dashboard-tab" tabindex="0">...</div>
                    <div class="tab-pane fade" id="v-pills-new-students" role="tabpanel" aria-labelledby="v-pills-new-students-tab" tabindex="0">...</div>
                    <div class="tab-pane fade" id="v-pills-old-students" role="tabpanel" aria-labelledby="v-pills-old-students-tab" tabindex="0">...</div>
                </div>
            </div>
        </div>
    </main>
    @section('extracss')
    <style>
        .nav .active {
            background-color: #FFCBC8 !important;
        }
    </style>
    @endsection
</x-DefaultLayout>