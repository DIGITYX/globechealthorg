@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #admission-counselling .top-section {
            background-color: #F6A12C;
        }

        #admission-counselling .top-section h1 {
            font-size: 60px;
        }

        .ui-tabs-vertical {
            width: 90em;
            height: 350px;
        }

        .ui-tabs-vertical .ui-tabs-nav {
            padding: .2em .3em .2em .2em;
            float: left;
            width: 15em;
            height: 98%;
        }

        .ui-tabs-vertical .ui-tabs-nav li {
            clear: left;
            width: 100%;
            border-bottom-width: 1px !important;
            border-right-width: 0 !important;
            margin: 0 0px .2em 0;
            background-color: #f6a12c26;
        }

        .ui-tabs-vertical .ui-tabs-nav li a {
            display: block;
            font-size: 15px;
            font-weight: 500;
            color: #7A0202;
        }

        .ui-tabs-vertical .ui-tabs-nav li.ui-tabs-active {
            padding-bottom: 0;
            padding-right: .1em;
            border-right-width: 1px;
            background-color: #7A0202;
        }

        .ui-tabs-vertical .ui-tabs-panel {
            padding: 1em;
            float: right;
            width: 74em;
        }

        .ui-tabs .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            cursor: pointer;
            color: #F6A12C;
            font-weight: 600;
            font-size: 18px;
        }

        .cstm-div {
            border: 2px solid #e19797;
            height: 80px;
            background-color: transparent;
        }
    </style>
</head>

<body>
    <section id="admission-counselling">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">student credit card</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE;">
            <div class="p-5">
                <h1 class="text-center fw-bold text-capitalize" style="color: #7A0202;">West Bengal Student Credit Scheme</h1>
                <div class="d-flex justify-content-center">
                    <div id="tabs" class="mt-5 shadow" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                        <ul>
                            <li class="text-capitalize"><a href="#tabs-11">eligibility</a></li>
                            <li class="text-capitalize"><a href="#tabs-1">loan amount</a></li>
                            <li class="text-capitalize"><a href="#tabs-2">age limits</a></li>
                            <li class="text-capitalize"><a href="#tabs-3">moratorium period</a></li>
                            <li class="text-capitalize"><a href="#tabs-4">repayment tenure</a></li>
                            <li class="text-capitalize"><a href="#tabs-5">availability</a></li>
                            <li class="text-capitalize"><a href="#tabs-6">availability in abroad</a></li>
                            <li class="text-capitalize"><a href="#tabs-7">guarantor or security</a></li>
                        </ul>
                        <div id="tabs-11">
                            <h2 style="color: #7A0202;">Who Can Avail the Scheme?</h2>
                            <h5 class="mt-4 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from class 10th</h5>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from class 12th</h5>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from Graduation</h5>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from Post Graduation</h5>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from Diploma</h5>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Any student from Ph.D.</h5>
                        </div>
                        <div id="tabs-1">
                            <h2 style="color: #7A0202;">What is the loan amount?</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>If you're seeking financial support, you can avail a loan of up to <span class="fw-bold">₹10,00,000</span> to meet your needs. Whether it's for personal expenses, educational purposes, home renovations, or business investments, this loan offers flexibility and convenience. With competitive interest rates and easy repayment options, managing your finances becomes hassle-free. The process to apply is straightforward, requiring minimal documentation, making it accessible for individuals from all walks of life. Moreover, this loan amount can be a significant resource to help you achieve your goals, whether you're planning to invest in your dreams, cover unexpected expenses, or take advantage of new opportunities. With a loan of up to ₹10,00,000, you have the financial backing to turn your aspirations into reality. Don't let financial constraints hold you back; apply today and take the first step toward fulfilling your ambitions with confidence.</h5>
                        </div>
                        <div id="tabs-2">
                            <h2 style="color: #7A0202;">What is the age limit?</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>To qualify for a loan, applicants must meet the age requirement of being up to <span class="fw-bold">40 years old</span>. This age limit is set to ensure that borrowers are in a stable phase of life where they can responsibly manage financial commitments. By restricting the eligibility to individuals under 40, lenders aim to reduce the risk associated with long-term loans and ensure that borrowers have sufficient time to repay the loan before retirement. This policy also encourages younger individuals to plan and secure their financial futures early. It is important for potential borrowers to be aware of this age limit when considering loan options, as it plays a critical role in their eligibility. By adhering to this age restriction, lenders are able to maintain a balanced portfolio of loans while providing financial support to a demographic that is more likely to have steady income and the ability to repay the loan.</h5>
                        </div>
                        <div id="tabs-3">
                            <h2 style="color: #7A0202;">Moratorium period :</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>A moratorium period of <span class="fw-bold">one year</span> refers to a designated time frame during which the borrower is not required to make any payments on the principal amount or interest. This period provides a temporary relief, allowing the borrower to stabilize their financial situation before commencing repayment. Typically offered by banks and financial institutions, a one-year moratorium is often associated with loans, such as education or home loans, where borrowers may need additional time to arrange funds without the pressure of immediate repayment. During this time, interest may still accrue, depending on the terms of the loan agreement, and the repayment period usually resumes once the moratorium ends. This period can be particularly beneficial in situations where the borrower is facing temporary financial difficulties, ensuring that they do not default on their loans while they work on improving their financial standing.</h5>
                        </div>
                        <div id="tabs-4">
                            <h2 style="color: #7A0202;">Repayment tenure :</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Repayment terms that extend up to <span class="fw-bold">15 years</span> offer borrowers significant flexibility in managing their finances. This extended period allows for lower monthly payments, making it easier for individuals to budget and maintain financial stability. Whether for a mortgage, personal loan, or other long-term financial commitments, having up to 15 years to repay can reduce the immediate financial strain and provide ample time to accommodate any unexpected changes in income or expenses. Additionally, it allows borrowers to plan for their future with greater certainty, knowing they have a manageable and predictable repayment schedule. The longer timeframe also opens up opportunities to invest in other areas, such as education or business, as the financial burden is spread out over a more extended period. Overall, a 15-year repayment plan is an excellent option for those seeking to balance their current needs with their long-term financial goals.</h5>
                        </div>
                        <div id="tabs-5">
                            <h2 style="color: #7A0202;">Availability :</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Education loans that can be availed for any type of course, including Graduation, Masters, Vocational, Diploma, and Research programs, provide students with the financial support they need to pursue their academic and professional goals. These versatile loans cater to a wide range of educational paths, ensuring that students can access the funds required for tuition, books, and other essential expenses, regardless of the course they choose. Whether it's a traditional degree, a specialized vocational program, or advanced research studies, having access to financial assistance removes barriers to education and empowers students to follow their aspirations. These loans not only support students in gaining the skills and knowledge necessary for their careers but also contribute to the overall development of a skilled workforce. By offering financial flexibility, education loans for diverse courses enable individuals to invest in their future, enhancing their opportunities and paving the way for personal and professional success.</h5>
                        </div>
                        <div id="tabs-6">
                            <h2 style="color: #7A0202;">Availability in abroad :</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>Education loans for pursuing education abroad are a valuable financial tool for students aiming to study internationally. These loans cover essential expenses such as tuition fees, travel, accommodation, and living costs, making it possible for students to attend top universities worldwide. By availing of education loans for overseas studies, students can access global learning opportunities that enhance their academic and professional prospects. Studying abroad not only provides exposure to diverse cultures and ideas but also helps build a strong global network and develop skills that are highly sought after in the job market. With education loans, financial barriers are removed, allowing students to focus on their studies and personal growth. These loans offer flexible repayment options, making them a smart choice for students and parents planning for international education. Whether pursuing undergraduate, postgraduate, or specialized programs, education loans for studying abroad are the gateway to a world of opportunities.</h5>
                        </div>
                        <div id="tabs-7">
                            <h2 style="color: #7A0202;">Guarantor or Security :</h2>
                            <h5 class="mt-3 ms-2" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>No guarantor or security required to avail an education loan is a significant advantage for students seeking financial assistance for their studies. These no-collateral education loans eliminate the need for a third-party guarantor or valuable assets as security, making it easier for students to access the funds they need. This type of loan is particularly beneficial for students from families who may not have sufficient assets or for those who prefer not to involve a guarantor in their financial matters. By offering a hassle-free application process, no guarantor education loans ensure that deserving students can pursue their educational goals without financial constraints. This flexibility extends to various courses, whether for undergraduate, postgraduate, or professional programs. The availability of unsecured education loans also means that more students can fulfill their dreams of higher education, focusing on their studies rather than worrying about securing a guarantor or pledging assets.</h5>
                        </div>
                    </div>
                </div>
                <h1 class="text-center fw-bold text-capitalize mt-5" style="color: #7A0202;">Bihar Student Credit Scheme</h1>
                <div class="row mt-5 shadow p-3" style="border: 2px solid #7A0202; background-color: #F9F5EF; --bs-gutter-x: 0rem;">
                    <div class="col-md-4" style="border-right: 2px dashed #7A0202;">
                        <h5 class="text-start mt-2" style="color: #7A0202; font-weight: 500;">Bihar Government, on 2nd October 2016 Launched, Bihar student credit card scheme to provide financial assistance to those students who are willing to pursue higher education. Under this scheme, the state government provides education loan of up to Rs. 4 Lakh to 10+2 pass out students at 0% interest rate.</h5>
                        <div class="d-flex mt-4">
                            <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                            <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                        </div>
                    </div>
                    <div class="col-md-8 ps-4">
                        <h4 class="text-start" style="color: #7A0202; font-weight: 500;">Documents required for Bihar Credit Card Scheme :</h4>
                        <ol class="mt-3 ms-2">
                            <li class="fs-5" style="color: #7A0202;">10+2 Mark Sheet.</li>
                            <li class="fs-5" style="color: #7A0202;">Resident Certificate</li>
                            <li class="fs-5" style="color: #7A0202;">Selection Certificate from recognized Institute for Higher Education.</li>
                            <li class="fs-5" style="color: #7A0202;">A detailed document of fee for higher education, issued by Institute.</li>
                            <li class="fs-5" style="color: #7A0202;">PAN Card</li>
                            <li class="fs-5" style="color: #7A0202;">Self-attested copies of application form with passport size photographs.</li>
                            <li class="fs-5" style="color: #7A0202;">Last 6 Months Statements of Parents Bank account.</li>
                            <li class="fs-5" style="color: #7A0202;">Form -16 and Family income certificate of last year.</li>
                            <li class="fs-5" style="color: #7A0202;">Income Tax Return of last two years.</li>
                            <li class="fs-5" style="color: #7A0202;">Other identification documents like AADHAR Card, Voter Card, Passport, etc.</li>
                        </ol>
                    </div>
                </div>
                <div class="mt-5 p-3 shadow" style="border: 2px solid #7A0202; background-color: #F9F5EF;">
                    <h3 style="color: #7A0202; font-weight: 500;">Loan Approval Process for Bihar Student Credit Card Scheme :</h3>
                    <p class="mt-3 fs-5" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>After successfully submitting all the documents the government officials will examine the submitted documents. The verification process takes maximum 15 Days after receiving documents from the student. After the verification, the details are shared with the banks which then approve or disapprove the loan.</p>
                    <p class="fs-5" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>The reason of approval or disapproval of loan is shared by bank through SMS on registered mobile number shared during form submission.</p>
                    <p class="fs-5" style="color: #7A0202;"><i class="fa-solid fa-angles-right me-3"></i>When the loan is approved, the applicant required to visit the bank branch to complete the formalities.</p>
                </div>
                <div class="mt-5 p-3 shadow" style="border: 2px solid #7A0202; background-color: #F9F5EF;">
                    <h3 class="text-center" style="color: #7A0202; font-weight: 500;">Steps to Apply for Bihar Students Credit Card Scheme :</h3>
                    <div class="mt-4 d-flex align-items-center justify-content-center">
                        <div id="cstm-btn">
                            <a id="content-1" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #CA0000; color: #F6A12C; border-radius: 0px; font-weight: 500;">step 1</a>
                            <a id="content-2" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 2</a>
                            <a id="content-3" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 3</a>
                            <a id="content-4" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 4</a>
                            <a id="content-5" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 5</a>
                            <a id="content-6" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 6</a>
                            <a id="content-7" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 7</a>
                            <a id="content-8" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 8</a>
                            <a id="content-9" class="btn text-capitalize px-5 fs-5 me-2 mb-2" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 9</a>
                            <a id="content-10" class="btn text-capitalize px-5 fs-5" style="background-color: #F6A12C; color: #7A0202; border-radius: 0px; font-weight: 500;">step 10</a>
                            <div class="mt-3 p-3 cstm-div">
                                <div id="des-1">
                                    <h3 class="text-start" style="color: #7A0202;">Visit the official website <a target="_blank" href="http://www.7nishchay-yuvaupmission.bihar.gov.in/">Click here<i class="ms-2 fs-5 fa-solid fa-arrow-up-right-from-square"></i></a></h3>
                                </div>
                                <div id="des-2">
                                    <h3 class="text-start" style="color: #7A0202;">Register as new user.</h3>
                                </div>
                                <div id="des-3">
                                    <h3 class="text-start" style="color: #7A0202;">Fill the basic details.</h3>
                                </div>
                                <div id="des-4">
                                    <h3 class="text-start" style="color: #7A0202;">Student will receive an OTP (One Time Password) on registered number and email id.</h3>
                                </div>
                                <div id="des-5">
                                    <h3 class="text-start" style="color: #7A0202;">After entering the OTP, a new form will open where the student will have to submit personal details.</h3>
                                </div>
                                <div id="des-6">
                                    <h3 class="text-start" style="color: #7A0202;">After submitting personal details, 3 options will appear.</h3>
                                </div>
                                <div id="des-7">
                                    <h3 class="text-start" style="color: #7A0202;">Select the student credit card from the 3 option and fill details in new form.</h3>
                                </div>
                                <div id="des-8">
                                    <h3 class="text-start" style="color: #7A0202;">After filling the form details click the submit button.</h3>
                                </div>
                                <div id="des-9">
                                    <h3 class="text-start" style="color: #7A0202;">The Unique ID Number will be sent on the registered mobile number, after successful form submission.</h3>
                                </div>
                                <div id="des-10">
                                    <h3 class="text-start" style="color: #7A0202;">The student will also receive a PDF copy of Submitted form and details of documents required for the further process.</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5 p-3 shadow" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h3 class="text-start mb-3" style="color: #7A0202;">Bihar Student Credit Card Scheme details can also be downloaded from the link below</h3>
                    <h5 class="text-start mb-2" style="color: #7A0202;">Apply Online using Link : Bihar Credit Card Scheme <a target="_blank" href="https://www.7nishchay-yuvaupmission.bihar.gov.in/">Click here<i class="ms-2 fs-5 fa-solid fa-arrow-up-right-from-square"></i></a></h5>
                    <h5 class="text-start mb-2" style="color: #7A0202;">Click to read complete details about BSCCY <a target="_blank" href="https://www.7nishchay-yuvaupmission.bihar.gov.in/resources/Guideline.pdf">hindi<i class="ms-2 fs-5 fa-solid fa-arrow-up-right-from-square"></i></a> <a target="_blank" href="https://www.7nishchay-yuvaupmission.bihar.gov.in/resources/Process_Flow_for_BSCC.pdf">english<i class="ms-2 fs-5 fa-solid fa-arrow-up-right-from-square"></i></a></h5>
                    <h5 class="text-start mb-2" style="color: #7A0202;">Approved List of College for BSCC <a target="_blank" href="https://www.7nishchay-yuvaupmission.bihar.gov.in/listofcollegedetail">Click here<i class="ms-2 fs-5 fa-solid fa-arrow-up-right-from-square"></i></a></h5>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')

    <script>
        $(document).ready(function() {
            $("#tabs").tabs().addClass("ui-tabs-vertical ui-helper-clearfix");
            $("#tabs li").removeClass("ui-corner-top").addClass("ui-corner-left");

            $('#cstm-btn a').on('click', function() {
                $(this).css({
                    'background-color': '#CA0000',
                    'color': '#F6A12C',
                    'font-weight': '600'
                });
            });
            $('#cstm-btn a').on('click', function() {
                $(this).siblings().css({
                    'background-color': '#F6A12C',
                    'color': '#7A0202',
                    'font-weight': '500'
                });

                $('.cstm-div').css({
                    'background-color': 'transparent'
                });
            });

            $('#des-1').slideDown().siblings().hide();
            $('#content-1').click(function() {
                $('#des-1').slideDown().siblings().hide();
            });
            $('#content-2').click(function() {
                $('#des-2').slideDown().siblings().hide();
            });
            $('#content-3').click(function() {
                $('#des-3').slideDown().siblings().hide();
            });
            $('#content-4').click(function() {
                $('#des-4').slideDown().siblings().hide();
            });
            $('#content-5').click(function() {
                $('#des-5').slideDown().siblings().hide();
            });
            $('#content-6').click(function() {
                $('#des-6').slideDown().siblings().hide();
            });
            $('#content-7').click(function() {
                $('#des-7').slideDown().siblings().hide();
            });
            $('#content-8').click(function() {
                $('#des-8').slideDown().siblings().hide();
            });
            $('#content-9').click(function() {
                $('#des-9').slideDown().siblings().hide();
            });
            $('#content-10').click(function() {
                $('#des-10').slideDown().siblings().hide();
            });
        });
    </script>
</body>

</html>




@include ('footer')