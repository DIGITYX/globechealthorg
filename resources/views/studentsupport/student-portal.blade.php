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
                                        <div class="step">
                                            <div class="circle main-font fze">1</div>
                                            <span class="main-font fze">Personal Details</span>
                                        </div>
                                        <div class="step main-font fze">
                                            <div class="circle main-font fze">2</div>
                                            <span class="main-font fze">Aceademic Details</span>
                                        </div>
                                        <div class="step main-font fze">
                                            <div class="circle main-font fze">3</div>
                                            <span class="main-font fze">upload Documents</span>
                                        </div>
                                        <div class="step main-font fze">
                                            <div class="circle main-font fze">4</div>
                                            <span class="main-font fze">Payment Details</span>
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
                                                <select id="applicant-caste" class="form-select py-3 shadow-none main-font fze" name="applicant-caste">
                                                    <option class="fze main-font" value="">Category</option>
                                                    <option class="fze main-font" value="Unreserved">Unreserved</option>
                                                    <option class="fze main-font" value="ST">ST</option>
                                                    <option class="fze main-font" value="SC">SC</option>
                                                    <option class="fze main-font" value="OBC">OBC</option>
                                                    <option class="fze main-font" value="Economically Weaker Section">Economically Weaker Section</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <P class="text-capitalize main-font fze">Gender</P>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="genderMale" value="Male">
                                                    <label class="form-check-label main-font fze" for="genderMale">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="genderFemale" value="Female">
                                                    <label class="form-check-label main-font fze" for="genderFemale">Female</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="genderOthers" value="Others">
                                                    <label class="form-check-label main-font fze" for="genderOthers">Others</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-religion" class="form-select py-3 shadow-none main-font fze">
                                                    <option class="fze main-font" value="">Religion</option>
                                                    <option class="fze main-font" value="Hindu">Hindu</option>
                                                    <option class="fze main-font" value="Muslim">Muslim</option>
                                                    <option class="fze main-font" value="Christan">Christan</option>
                                                    <option class="fze main-font" value="Sikh">Sikh</option>
                                                    <option class="fze main-font" value="Jain">Jain</option>
                                                    <option class="fze main-font" value="Buddhist">Buddhist</option>
                                                    <option class="fze main-font" value="Parsi">Parsi</option>
                                                    <option class="fze main-font" value="Jews">Jews</option>
                                                    <option class="fze main-font" value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <select id="applicant-physicall" class="form-select py-3 shadow-none main-font fze">
                                                    <option class="fze main-font" value="">Are you Physically Challenged?</option>
                                                    <option class="fze main-font" value="NO">NO</option>
                                                    <option class="fze main-font" value="YES">YES</option>
                                                </select>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-BG" class="form-select py-3 shadow-none main-font fze">
                                                    <option class="fze main-font" value="">Blood Group</option>
                                                    <option class="fze main-font" value="A+">A+</option>
                                                    <option class="fze main-font" value="A-">A-</option>
                                                    <option class="fze main-font" value="B+">B+</option>
                                                    <option class="fze main-font" value="B-">B-</option>
                                                    <option class="fze main-font" value="AB+">AB+</option>
                                                    <option class="fze main-font" value="AB-">AB-</option>
                                                    <option class="fze main-font" value="O+">O+</option>
                                                    <option class="fze main-font" value="O-">O-</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <select id="applicant-CD" class="form-select py-3 shadow-none main-font fze">
                                                    <option class="fze main-font" value="">Course Department</option>
                                                    <option class="fze main-font text-capitalize" value="example">example</option>
                                                    <option class="fze main-font text-capitalize" value="example">example</option>
                                                </select>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-Nationality" class="form-select py-3 shadow-none main-font fze">
                                                    <option class="fze main-font" value="">Nationality</option>
                                                    <option class="fze main-font" value="India">India</option>
                                                    <option class="fze main-font" value="Bangladesh">Bangladesh</option>
                                                    <option class="fze main-font" value="Nepal">Nepal</option>
                                                    <option class="fze main-font" value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="form-floating">
                                                    <textarea class="form-control main-font fze" placeholder="Leave a comment here" id="applicant-address" style="height: 100px"></textarea>
                                                    <label for="applicant-address" class="fze main-font">Address</label>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-success fze" type="submit">Save & Next</button>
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