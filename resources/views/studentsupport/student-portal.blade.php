<x-DefaultLayout subheading="Online Admission">
    <main id="online-admission-portal">
        <section class="portal-form h-100 p-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row h-100">
                        <div class="col-md-3 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <img src="{{ asset('assets/images/logo.png') }}" alt="website-logo" class="website-logo">
                                    <h4 class="text-uppercase fze">online admission</h4>
                                    <div class="stepper">
                                        <div class="step completed">
                                            <div class="circle">&#10003;</div>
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
                                                    <input type="text" class="form-control" id="applicant-name" placeholder="name" name="applicant-name">
                                                    <label for="applicant-name">Applicant Name</label>
                                                </div>
                                            </div>
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="father-name" name="father-name" placeholder="name">
                                                    <label for="father-name">Father Name</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="mother-name" name="mother-name" placeholder="name">
                                                    <label for="mother-name">Mother Name</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control" id="mobile-number" name="mobile-number" placeholder="name">
                                                    <label for="mobile-number">Mobile Number</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <div class="form-floating">
                                                    <input type="email" class="form-control" id="email-id" name="email-id" placeholder="name">
                                                    <label for="email-id">Email Id</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control" id="aadhaar-no" name="applicant-Aadhaar" placeholder="name">
                                                    <label for="aadhaar-no">Aadhaar No.</label>
                                                </div>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-caste" class="form-select py-3" idaria-label="Default select example">
                                                    <option selected>Choose your Caste</option>
                                                    <option value="ST">ST</option>
                                                    <option value="SC">SC</option>
                                                    <option value="OBC">OBC</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col me-1">
                                                <select id="applicant-Gender" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Choose your Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                            <div class="col ms-1">
                                                <select id="applicant-religion" class="form-select py-3" aria-label="Default select example">
                                                    <option selected>Choose your Religion</option>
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
            $('#online-application-form').submit(function(e) {
                // Getting the form field values
                var ApplicantName = $('#ApplicantName').val();
                var FatherName = $('#FatherName').val();
                var MotherName = $('#MotherName').val();
                var MobileNumber = $('#MobileNumber').val();
                var EmailId = $('#EmailId').val();
                var AadhaarNo = $('#AadhaarNo').val();
                var ApplicantCaste = $('#ApplicantCaste').val();
                var ApplicantGender = $('#ApplicantGender').val();
                var ApplicantPhysicall = $('#ApplicantPhysicall').val();
                var ApplicantBG = $('#ApplicantBG').val();
                var ApplicantCD = $('#ApplicantCD').val();
                var ApplicantNationality = $('#ApplicantNationality').val();
                var Address = $('#Address').val();

                // Check if any required field is empty
                if (ApplicantName === "" || FatherName === "" || MotherName === "" || MobileNumber === "" || EmailId === "" || AadhaarNo === "" || ApplicantCaste === "" || ApplicantGender === "" || ApplicantPhysicall === "" || ApplicantBG === "" || ApplicantCD === "" || ApplicantNationality === "" || Address === "") {
                    e.preventDefault();
                    $('#show-onlineapplicationfromresult').html('All fields are required.');
                    return;
                }

                // Email validation
                var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (emailRegex.test(EmailId)) {
                    console.log(EmailId + " is a valid EmailId.");
                } else {
                    e.preventDefault();
                    console.log(EmailId + " is an Invalid EmailId.");
                    $('#show-onlineapplicationfromresult').html('Please enter a valid email address.');
                    return;
                }

                // If all validations pass, submit the form
                console.log("Form is valid. Submitting...");
                // Proceed with form submission (no need for `return` here if everything is fine)
            });


        });
    </script>
    @endsection
</x-DefaultLayout>