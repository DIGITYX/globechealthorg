<x-DefaultLayout subheading="Online Admission">
    <main id="online-admission-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <center>
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                        <h4 class="text-uppercase fze-1 mt-3 fw-bold main-font">online admission</h4>
                                    </center>
                                    <div class="stepper">
                                        <div class="step completed">
                                            <div class="circle">1</div>
                                            <span>Personal Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">2</div>
                                            <span>Aceademic Details</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">3</div>
                                            <span>upload Documents</span>
                                        </div>
                                        <div class="step">
                                            <div class="circle">4</div>
                                            <span>Payment Details</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <form id="online-application-form">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div id="show-onlineapplicationfromresult"></div>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control shadow-none main-font fze" id="applicant-name" placeholder="name" name="applicant-name">
                                                    <label for="applicant-name" class="main-font fze">Applicant Name</label>
                                                </div>
                                            </div>
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control shadow-none main-font fze" id="father-name" name="father-name" placeholder="name">
                                                    <label for="father-name" class="main-font fze">Father Name</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control shadow-none main-font fze" id="mother-name" name="mother-name" placeholder="name">
                                                    <label for="mother-name" class="main-font fze">Mother Name</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control shadow-none main-font fze" id="mobile-number" name="mobile-number" placeholder="name">
                                                    <label for="mobile-number" class="main-font fze">Mobile Number</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <div class="form-floating">
                                                    <input type="email" class="form-control shadow-none main-font fze" id="email-id" name="email-id" placeholder="name">
                                                    <label for="email-id" class="main-font fze">Email Id</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control shadow-none main-font fze" id="aadhaar-no" name="applicant-Aadhaar" placeholder="name">
                                                    <label for="aadhaar-no" class="main-font fze">Aadhaar No.</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-caste" class="form-select py-3" idaria-label="Default select example">
                                                    <option selected>Category</option>
                                                    <option value="ST">ST</option>
                                                    <option value="SC">SC</option>
                                                    <option value="OBC">OBC</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <P>Gender<sup>*</sup></P>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                                    <label class="form-check-label" for="inlineRadio1">A1: Male<sup>*</sup></label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                                    <label class="form-check-label" for="inlineRadio2">B2: Female<sup>*</sup></label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3" value="option3">
                                                    <label class="form-check-label" for="inlineRadio3">C3: Transgender<sup>*</sup></label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-religion" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Religion</option>
                                                    <option value="Hindu">Hindu</option>
                                                    <option value="Muslim">Muslim</option>
                                                    <option value="Christan">Christan</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <select id="applicant-physicall" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Are you Physically Challenged?</option>
                                                    <option value="NO">NO</option>
                                                    <option value="YES">YES</option>
                                                </select>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-BG" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="B+">B+</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="O+">O+</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <select id="applicant-CD" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Course Department</option>
                                                    <option value="NO">Exam-1</option>
                                                    <option value="YES">Exam-2</option>
                                                </select>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-Nationality" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Nationality</option>
                                                    <option value="A+">INDIA</option>
                                                    <option value="B+">BANGLADESH</option>
                                                    <option value="AB+">NEPAL</option>
                                                    <option value="O+">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="address" placeholder="name@example.com">
                                                    <label for="floatingInput">Address</label>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-success Shruti" type="submit">Save & Next</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @section('extracss')
    <style>
        #online-admission-portal {
            height: 100vh;
            background-color: #7a020221;
        }

        #online-admission-portal .col-md-3 .card {
            background-color: #F0FAF9;
        }

        #online-admission-portal .col-md-3 .card .website-logo {
            height: 12vh;
            align-items: center;


        }

        .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: #F0FAF9;
            padding: 20px;
        }

        .step {
            display: flex;
            align-items: start;
            position: relative;
            padding: 20px 0;
            margin: 0;
        }

        .step:not(:last-child)::after {
            content: "";
            width: 2px;
            height: 40px;
            background-color: #d4d4d4;
            position: absolute;
            left: 15px;
            top: 30px;
        }

        .circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #d4d4d4;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 10px;
        }

        .completed .circle {
            background-color: #2c9f7e;
            color: white;
        }

        .step span {
            font-size: 16px;
            color: #666;
        }

        .completed span {
            font-weight: bold;
            color: #000;
        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            let ApplicantName = $('#applicant-name').val().trim();
            let FatherName = $('#father-name').val().trim();
            let MotherName = $('#mother-name').val().trim();
            let MobileNumber = $('#mobile-number').val().trim();
            let EmailId = $('#email-id').val().trim();
            let AadhaarNo = $('#aadhaar-no').val().trim();
            let ApplicantCaste = $('#applicant-caste').val().trim();
            let ApplicantGender = $('#applicant-Gender').val().trim();
            let ApplicantPhysicall = $('#applicant-physicall').val().trim();
            let ApplicantBG = $('#applicant-BG').val().trim();
            let ApplicantCD = $('#applicant-CD').val().trim();
            let ApplicantNationality = $('#applicant-Nationality').val().trim();
            let Address = $('#address').val().trim();

            $('#online-application-form').submit(function(e) {
                if (ApplicantName === "" || FatherName === "" || MotherName === "" || MobileNumber === "" || EmailId === "" || AadhaarNo === "" || ApplicantCaste === "" || ApplicantGender === "" || ApplicantPhysicall === "" || ApplicantBG === "" || ApplicantCD === "" || ApplicantNationality === "" || Address === "") {
                    e.preventDefault();
                    $('#show-onlineapplicationfromresult').html(`
                        shruti
                    `)
                }
                if (EmailId.match(/([a-z])+\.(com|net)+/igm)) {
                    console.log(EmailId + " valid EmailId");
                } else {
                    console.log(EmailId + " Invalid EmailId");
                }
            });

        });
    </script>
    @endsection
</x-DefaultLayout>