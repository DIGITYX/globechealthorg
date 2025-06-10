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
                                    <div class="stepper mt-3">
                                        <div class="step rounded-2">
                                            <div class="circle">1</div>
                                            <span class="main-font text-capitalize">Personal Details</span>
                                        </div>
                                        <div class="step rounded-2">
                                            <div class="circle">2</div>
                                            <span class="main-font text-capitalize">Aceademic Details</span>
                                        </div>
                                        <div class="step rounded-2">
                                            <div class="circle">3</div>
                                            <span class="main-font text-capitalize">upload Documents</span>
                                        </div>
                                        <div class="step rounded-2">
                                            <div class="circle">4</div>
                                            <span class="main-font text-capitalize">Payment Details</span>
                                        </div>
                                        <div class="step rounded-2">
                                            <div class="circle">5</div>
                                            <span class="main-font text-capitalize">status check</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 h-100">
                            <div class="card h-100 border-0">
                                <div class="card-body">
                                    <div id="show-onlineapplicationfromresult"></div>
                                    <form id="online-application-form" action="{{ route('online-application-data') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="personal-details">
                                            <div class="row">
                                                <div class="col-md-12 mb-1">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-name" placeholder="name" name="applicant-name" value="{{ old('applicant-name') }}">
                                                        <label for="applicant-name" class="main-font fze">Applicant's Name</label>
                                                    </div>
                                                    @error('applicant-name')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col me-1 mb-1">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-father-name" name="applicant-father-name" placeholder="name" value="{{ old('applicant-father-name') }}">
                                                        <label for="applicant-father-name" class="main-font fze">Father's Name</label>
                                                    </div>
                                                    @error('applicant-father-name')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col ms-1 mb-1">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-mother-name" name="applicant-mother-name" placeholder="name" value="{{ old('applicant-mother-name') }}">
                                                        <label for="applicant-mother-name" class="main-font fze">Mother's Name</label>
                                                    </div>
                                                    @error('applicant-mother-name')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col me-1 mb-1">
                                                    <div class="form-floating">
                                                        <input type="tel" class="form-control shadow-none main-font fze" id="applicant-mobile-number" name="applicant-mobile-number" placeholder="name" value="{{ old('applicant-mobile-number') }}">
                                                        <label for="applicant-mobile-number" class="main-font fze">Mobile Number</label>
                                                    </div>
                                                    @error('applicant-mobile-number')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col ms-1 mb-1">
                                                    <div class="form-floating">
                                                        <input type="email" class="form-control shadow-none main-font fze" id="applicant-email-id" name="applicant-email-id" placeholder="name" value="{{ old('applicant-email-id') }}">
                                                        <label for="applicant-email-id" class="main-font fze">Email Id</label>
                                                    </div>
                                                    @error('applicant-email-id')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col me-1 mb-1">
                                                    <div class="form-floating">
                                                        <input type="number" class="form-control shadow-none main-font fze" id="aadhaar-no" name="applicant-Aadhaar" placeholder="name" value="{{ old('applicant-Aadhaar') }}">
                                                        <label for="aadhaar-no" class="main-font fze">Aadhaar No.</label>
                                                    </div>
                                                    @error('applicant-Aadhaar')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col ms-1 mb-1">
                                                    <select id="applicant-caste" class="form-select py-3 shadow-none main-font fze" name="applicant-caste" value="{{ old('applicant-caste') }}">
                                                        <option class="fze main-font" value="">Category</option>
                                                        <option class="fze main-font" value="Unreserved" {{ old('applicant-caste') == 'Unreserved' ? 'checked' : '' }}>Unreserved</option>
                                                        <option class="fze main-font" value="ST" {{ old('applicant-caste') == 'ST' ? 'checked' : '' }}>ST</option>
                                                        <option class="fze main-font" value="SC" {{ old('applicant-caste') == 'SC' ? 'checked' : '' }}>SC</option>
                                                        <option class="fze main-font" value="OBC" {{ old('applicant-caste') == 'OBC' ? 'checked' : '' }}>OBC</option>
                                                        <option class="fze main-font" value="EWS" {{ old('applicant-caste') == 'EWS' ? 'checked' : '' }}>Economically Weaker Section</option>
                                                    </select>
                                                    @error('applicant-caste')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col me-1 mb-1">
                                                    <P class="text-capitalize main-font fze">Gender</P>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="applicant-Gender" value="Male" {{ old('inlineRadioOptions') == 'Male' ? 'checked' : '' }}>
                                                        <label class="form-check-label main-font fze" for="applicant-Gender">Male</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="applicant-Gender" value="Female" {{ old('inlineRadioOptions') == 'Female' ? 'checked' : '' }}>
                                                        <label class="form-check-label main-font fze" for="applicant-Gender">Female</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input shadow-none main-font fze" type="radio" name="inlineRadioOptions" id="applicant-Gender" value="Others" {{ old('inlineRadioOptions') == 'Others' ? 'checked' : '' }}>
                                                        <label class="form-check-label main-font fze" for="applicant-Gender">Others</label>
                                                    </div>
                                                    @error('inlineRadioOptions')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col ms-1 mb-1">
                                                    <select id="applicant-religion" class="form-select py-3 shadow-none main-font fze" name="applicant-religion" value="{{ old('applicant-religion') }}">
                                                        <option class="fze main-font" value="">Religion</option>
                                                        <option class="fze main-font" value="Hindu" {{ old('applicant-religion') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                                        <option class="fze main-font" value="Muslim" {{ old('applicant-religion') == 'Muslim' ? 'selected' : '' }}>Muslim</option>
                                                        <option class="fze main-font" value="Christan" {{ old('applicant-religion') == 'Christan' ? 'selected' : '' }}>Christan</option>
                                                        <option class="fze main-font" value="Sikh" {{ old('applicant-religion') == 'Sikh' ? 'selected' : '' }}>Sikh</option>
                                                        <option class="fze main-font" value="Jain" {{ old('applicant-religion') == 'Jain' ? 'selected' : '' }}>Jain</option>
                                                        <option class="fze main-font" value="Buddhist" {{ old('applicant-religion') == 'Buddhist' ? 'selected' : '' }}>Buddhist</option>
                                                        <option class="fze main-font" value="Parsi" {{ old('applicant-religion') == 'Parsi' ? 'selected' : '' }}>Parsi</option>
                                                        <option class="fze main-font" value="Jews" {{ old('applicant-religion') == 'Jews' ? 'selected' : '' }}>Jews</option>
                                                        <option class="fze main-font" value="Others" {{ old('applicant-religion') == 'Others' ? 'selected' : '' }}>Others</option>
                                                    </select>
                                                    @error('applicant-religion')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col me-1 mb-1">
                                                    <select id="applicant-physicall" class="form-select py-3 shadow-none main-font fze" name="applicant-physicall" value="{{ old('applicant-physicall') }}">
                                                        <option class="fze main-font" value="">Are you Physically Challenged?</option>
                                                        <option class="fze main-font" value="NO" {{ old('applicant-physicall') == 'NO' ? 'selected' : '' }}>NO</option>
                                                        <option class="fze main-font" value="YES" {{ old('applicant-physicall') == 'YES' ? 'selected' : '' }}>YES</option>
                                                    </select>
                                                    @error('applicant-physicall')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col ms-1 mb-1">
                                                    <select id="applicant-BG" class="form-select py-3 shadow-none main-font fze" name="applicant-BG" value="{{ old('applicant-BG') }}">
                                                        <option class="fze main-font" value="">Blood Group</option>
                                                        <option class="fze main-font" value="A+" {{ old('applicant-BG') == 'A+' ? 'selected' : '' }}>A+</option>
                                                        <option class="fze main-font" value="A-" {{ old('applicant-BG') == 'A-' ? 'selected' : '' }}>A-</option>
                                                        <option class="fze main-font" value="B+" {{ old('applicant-BG') == 'B+' ? 'selected' : '' }}>B+</option>
                                                        <option class="fze main-font" value="B-" {{ old('applicant-BG') == 'B-' ? 'selected' : '' }}>B-</option>
                                                        <option class="fze main-font" value="AB+" {{ old('applicant-BG') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                                        <option class="fze main-font" value="AB-" {{ old('applicant-BG') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                                        <option class="fze main-font" value="O+" {{ old('applicant-BG') == 'O+' ? 'selected' : '' }}>O+</option>
                                                        <option class="fze main-font" value="O-" {{ old('applicant-BG') == 'O-' ? 'selected' : '' }}>O-</option>
                                                    </select>
                                                    @error('applicant-BG')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 pe-1 mb-1">
                                                    <select id="applicant-CD" class="form-select py-3 shadow-none main-font fze" name="applicant-CD" value="{{ old('applicant-CD') }}">
                                                        <option class="fze main-font" value="">Course Department</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CD') == 'example' ? 'selected' : '' }}>example</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CD') == 'example' ? 'selected' : '' }}>example</option>
                                                    </select>
                                                    @error('applicant-CD')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-1">
                                                    <select id="applicant-CHcourse" class="form-select py-3 shadow-none main-font fze" name="applicant-CHcourse" value="{{ old('applicant-CHcourse') }}">
                                                        <option class="fze main-font" value="">Choose Course</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CHcourse') == 'example' ? 'selected' : '' }}>example</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CHcourse') == 'example' ? 'selected' : '' }}>example</option>
                                                    </select>
                                                    @error('applicant-CHcourse')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 pe-1 mb-1">
                                                    <select id="applicant-CSession" class="form-select py-3 shadow-none main-font fze" name="applicant-CSession" value="{{ old('applicant-CSession') }}">
                                                        <option class="fze main-font" value="">Course Session</option>
                                                        @php
                                                        $currentYear = \Carbon\Carbon::now()->year;
                                                        $years = [];

                                                        for ($year = 2020; $year <= $currentYear; $year++) {
                                                            $years[]=$year;
                                                            }
                                                            @endphp

                                                            @foreach($years as $year)
                                                            <option value="{{ $year }}" class="main-font fze text-capitalize">{{ $year }}</option>
                                                            @endforeach
                                                    </select>
                                                    @error('applicant-CSession')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-1">
                                                    <select id="applicant-CHMonths" class="form-select py-3 shadow-none main-font fze" name="applicant-CHMonths" value="{{ old('applicant-CHMonths') }}">
                                                        <option class="fze main-font" value="">Choose Month</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CHMonths') == 'example' ? 'selected' : '' }}>example</option>
                                                        <option class="fze main-font text-capitalize" value="example" {{ old('applicant-CHMonths') == 'example' ? 'selected' : '' }}>example</option>
                                                    </select>
                                                    @error('applicant-CHMonths')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 pe-1 mb-1">
                                                    <select id="applicant-Nationality" class="form-select py-3 shadow-none main-font fze" name="applicant-Nationality" value="{{ old('applicant-Nationality') }}">
                                                        <option class="fze main-font" value="">Nationality</option>
                                                        <option class="fze main-font" value="India" {{ old('applicant-Nationality') == 'India' ? 'selected' : '' }}>India</option>
                                                        <option class="fze main-font" value="Bangladesh" {{ old('applicant-Nationality') == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                                                        <option class="fze main-font" value="Nepal" {{ old('applicant-Nationality') == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                                                        <option class="fze main-font" value="Others" {{ old('applicant-Nationality') == 'Others' ? 'selected' : '' }}>Others</option>
                                                    </select>
                                                    @error('applicant-Nationality')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 ps-1 mb-1">
                                                    <div class="input-group">
                                                        <span class="input-group-text fze main-font" id="DOB_input">DOB</span>
                                                        <input type="date" class="form-control shadow-none main-font fze" id="applicant-DOB" name="applicant-DOB" placeholder="DOB" aria-label="DOB" aria-describedby="DOB_input">
                                                    </div>
                                                    @error('applicant-DOB')
                                                    <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-1 pe-1">
                                                            <div class="input-group">
                                                                <span class="input-group-text fze main-font" id="basic-addon99">Profile</span>
                                                                <input type="file" class="form-control shadow-none fze main-font" placeholder="Choose Your Profile" aria-label="Choose Your Profile" id="applicant-profile" name="applicant-profile" aria-describedby="basic-addon99">
                                                            </div>
                                                            @error('applicant-profile')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6 mb-1 ps-1">
                                                            <div class="input-group">
                                                                <span class="input-group-text fze main-font" id="basic-addon">Aadhaar</span>
                                                                <input type="file" class="form-control shadow-none fze main-font" placeholder="Choose Your Aadhaar" aria-label="Choose Your Aadhaar" id="applicant-aadhaar" accept=".pdf" name="applicant-aadhaar" aria-describedby="basic-addon">
                                                            </div>
                                                            @error('applicant-aadhaar')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3 pe-1 mb-1">
                                                            <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="online-applicant-village" name="online-applicant-village">
                                                            @error('online-applicant-village')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3 pe-1 mb-1">
                                                            <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="post" id="online-applicant-post" name="online-applicant-post">
                                                            @error('online-applicant-post')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3 pe-1 mb-1">
                                                            <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="online-applicant-city" name="online-applicant-city">
                                                            @error('online-applicant-city')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3 mb-1">
                                                            <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="online-applicant-district" name="online-applicant-district">
                                                            @error('online-applicant-district')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-4 pe-1 mb-1">
                                                            <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Pin" id="online-applicant-zip" name="online-applicant-zip">
                                                            @error('online-applicant-zip')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-4 pe-1 mb-1">
                                                            <select class="form-select shadow-none fze main-font" id="online-applicant-state" name="online-applicant-state">
                                                                <option value="" class="main-font fze text-capitalize">Choose State</option>
                                                                <option value="Andhra Pradesh" class="main-font fze">Andhra Pradesh</option>
                                                                <option value="Arunachal Pradesh" class="main-font fze">Arunachal Pradesh</option>
                                                                <option value="Assam" class="main-font fze">Assam</option>
                                                                <option value="Bihar" class="main-font fze">Bihar</option>
                                                                <option value="Chhattisgarh" class="main-font fze">Chhattisgarh</option>
                                                                <option value="Goa" class="main-font fze">Goa</option>
                                                                <option value="Gujarat" class="main-font fze">Gujarat</option>
                                                                <option value="Haryana" class="main-font fze">Haryana</option>
                                                                <option value="Himachal Pradesh" class="main-font fze">Himachal Pradesh</option>
                                                                <option value="Jharkhand" class="main-font fze">Jharkhand</option>
                                                                <option value="Karnataka" class="main-font fze">Karnataka</option>
                                                                <option value="Kerala" class="main-font fze">Kerala</option>
                                                                <option value="Madhya Pradesh" class="main-font fze">Madhya Pradesh</option>
                                                                <option value="Maharashtra" class="main-font fze">Maharashtra</option>
                                                                <option value="Manipur" class="main-font fze">Manipur</option>
                                                                <option value="Meghalaya" class="main-font fze">Meghalaya</option>
                                                                <option value="Mizoram" class="main-font fze">Mizoram</option>
                                                                <option value="Nagaland" class="main-font fze">Nagaland</option>
                                                                <option value="Odisha" class="main-font fze">Odisha</option>
                                                                <option value="Punjab" class="main-font fze">Punjab</option>
                                                                <option value="Rajasthan" class="main-font fze">Rajasthan</option>
                                                                <option value="Sikkim" class="main-font fze">Sikkim</option>
                                                                <option value="Tamil Nadu" class="main-font fze">Tamil Nadu</option>
                                                                <option value="Telangana" class="main-font fze">Telangana</option>
                                                                <option value="Tripura" class="main-font fze">Tripura</option>
                                                                <option value="Uttar Pradesh" class="main-font fze">Uttar Pradesh</option>
                                                                <option value="Uttarakhand" class="main-font fze">Uttarakhand</option>
                                                                <option value="West Bengal" class="main-font fze">West Bengal</option>
                                                            </select>
                                                            @error('online-applicant-state')
                                                            <p class="text-danger fst-italic fze">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                        <div class="col">
                                                            <button class="btn btn-outline-success fze shadow-none w-100 next-btn" type="button">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="academic-details">

                                        </div>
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

        #online-admission-portal .stepper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background-color: transparent;
            padding: 20px;
        }

        #online-admission-portal .step {
            display: flex;
            align-items: start;
            position: relative;
            padding: 20px 0px 20px 10px;
            margin: 0;
            cursor: pointer;
            background-color: #fbd13a2b;
            margin-bottom: 2.5vh;
            width: 100%;
        }

        #online-admission-portal .circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #7a0202;
            color: #FBD13A;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-right: 15px;
        }

        #online-admission-portal .step span {
            font-size: 2vh;
            color: #7a0202;
            font-weight: 600;
        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            const selectors = ['.personal-details', '.academic-details'];
            let currentStep = 0;

            SwitchTab(currentStep, selectors[currentStep]);

            function ShowAlert(message) {
                $('#show-onlineapplicationfromresult').html(`
                    <div class="alert alert-warning fze alert-dismissible fade show" role="alert">
                        <strong>${message}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>  
                `);
                setTimeout(() => {
                    $('#show-onlineapplicationfromresult .btn-close').click();
                }, 3000);
            }

            function SwitchTab(tabNo, contentSelector) {
                $('.stepper .step').removeClass('active');
                $('.stepper .step').eq(tabNo).addClass('active');

                $('#online-application-form').find(contentSelector).show().siblings().hide();
                currentStep = tabNo;
            }
            $('.next-btn').on('click', function() {
                if (currentStep === 0) {
                    const name = $('#applicant-name').val();
                    const fathername = $('#applicant-father-name').val();
                    const mothername = $('#applicant-mother-name').val();
                    const mobile = $('#applicant-mobile-number').val();
                    const email = $('#applicant-email-id').val();
                    const aadhaar = $('#applicant-Aadhaar').val();
                    const category = $('#applicant-caste').val();
                    const gender = $('#applicant-Gender').val();
                    const religion = $('#applicant-religion').val();
                    const physics = $('#applicant-physicall').val();
                    const bloodgrp = $('#applicant-BG').val();
                    const department = $('#applicant-CD').val();
                    const course = $('#applicant-CHcourse').val();
                    const session = $('#applicant-CSession').val();
                    const months = $('#applicant-CHMonths').val();
                    const nationality = $('#applicant-Nationality').val();
                    const dob = $('#applicant-DOB').val();
                    const profile = $('#applicant-profile').prop('files')[0];
                    const aadhaarDocument = $('#applicant-aadhaar').prop('files')[0];
                    const village = $('#online-applicant-village').val();
                    const post = $('#online-applicant-post').val();
                    const city = $('#online-applicant-city').val();
                    const district = $('#online-applicant-district').val();
                    const zip = $('#online-applicant-zip').val();
                    const state = $('#online-applicant-state').val();
                    if (!name || !fathername || !mothername || !mobile || !email || !aadhaar || !category || !gender || !religion || !physics || !bloodgrp || !department || !course || !session || !months || !nationality || !dob || !profile || !aadhaarDocument || !village || !post || !city || !district || !zip || !state) {
                        ShowAlert('Please fill all documents.');
                        return;
                    }
                }
                if (currentStep < selectors.length - 1) {
                    SwitchTab(currentStep + 1, selectors[currentStep + 1]);
                }
            });
        });
    </script>
    @endsection
</x-DefaultLayout>