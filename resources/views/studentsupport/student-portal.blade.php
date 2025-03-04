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
                                    <div class="row g-3">
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="First name" aria-label="First name">
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="Last name" aria-label="Last name">
                                        </div>
                                    </div>
                                    <div class="row g-3 pt-3">
                                        <p>your Residential Address</p>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="First name" aria-label="First name">
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="Last name" aria-label="Last name">
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-3">
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" placeholder="pincode" aria-label="code">
                                        </div>
                                        <div class="col-sm">
                                            <input type="text" class="form-control" placeholder="city" aria-label="city">
                                        </div>
                                        <div class="col-sm">
                                            <div class="dropdown-wrapper">
                                                <select class="form-select custom-select">
                                                    <option selected>Country</option>
                                                    <option value="usa">USA</option>
                                                    <option value="uk">UK</option>
                                                    <option value="india">India</option>
                                                    <option value="germany">Germany</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control" placeholder="+91" aria-label="First name">
                                            </div>
                                            <div class="col-sm">
                                                <input type="text" class="form-control" placeholder="Your phone number" aria-label="Last name">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="Your Email Address" aria-label="First name">
                                        </div>
                                        <hr class="border  border-2 opacity-50">
                                       <button type="button" class="btn">next</button>
                                    </div>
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
        .btn{
            width: 100px;
            padding: 10px;
            background-color: #2c9f7e;
            color:white;
            border-radius:15px;
            margin-left: 900px;
        }
    </style>
    @endsection
</x-DefaultLayout>