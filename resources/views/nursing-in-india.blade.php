@include('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        #nursing .top-section {
            background-color: #F6A12C;
        }

        #nursing .top-section h1 {
            font-size: 60px;
        }

        #nursing-accodion .ui-accordion-content-active {
            height: 150px;
        }

        #nursing-accodion .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #nursing-accodion .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #bsc-accodion .ui-accordion-content-active {
            height: 100% !important;
        }

        #bsc-accodion .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #bsc-accodion .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #adn .ui-accordion-content-active {
            height: 100% !important;
        }

        #adn .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #adn .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #msc-adn .ui-accordion-content-active {
            height: 100% !important;
        }

        #msc-adn .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #msc-adn .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #sp-details li {
            background-color: #F6A12C;
            color: #7A0202;
            padding: 12px 0px;
            font-weight: 600;
            border-bottom: 2px solid #fff;
            text-align: center;
            cursor: pointer;
        }
    </style>
</head>

<body>


    <section id="nursing">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">nursing from india</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div id="nursing-section-all-btn" class="d-flex justify-content-center align-items-center">
                    <a id="gnm" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #F6A12C; background-color: #7A0202; border-radius: 0px;">gnm</a>
                    <a id="bsc" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">b.sc</a>
                    <a id="msc" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">m.sc</a>
                </div>
                <div>
                    <div id="gnm-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                        <h1 class="text-uppercase fw-bold" style="color: #7A0202;">gnm</h1>
                        <div class="d-flex justify-content-start align-items-start">
                            <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                        </div>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The GNM Nursing entrance tests and admission procedures for 2021 are organized by several State Nursing Councils in collaboration with State Health Departments. The Indian Nursing Council (INC), which is the highest regulating organization for nurses, has released comprehensive qualifying requirements for GNM Nursing, and applications are being accepted based on these criteria. As the INC has previously given down the requirements for GNM Nursing eligibility, which are generally followed by all states, there may be some variations in the eligibility criterion according to the state's reservation criteria. The following is a list of state-by-state GNM nursing admission tests and the organizations that administer them.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing: Admission Process<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Admission to the GNM Nursing programme is mostly based on the results of several state-level entrance tests. Due to the impact of Coronavirus, the GNM Admission Process in 2020 and 2021 may be impacted.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">To sit for the GNM Nursing examinations, candidates must have passed Class 12. GNM admittance is not available to students who are still in the 12 grades. Students must complete an application form and pay the application cost. They will be awarded direct admission if their score matches the requirement of the college to which they are applying.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing Eligibility Criteria<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <ul>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Should have passed class 12 with English and must have secured a minimum of 40 per cent in aggregate in the qualifying examination and English separately from any recognized board State Open School recognized Candidates are also eligible for State Open School recognized by the State Government and National Institute of Open School (NIOS) recognized by Central Government. However, candidates with a science stream will be preferred.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Should have passed class 12 with English securing 40 per cent in aggregate in vocational ANM course from any Institute recognized by the Indian Nursing council</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Should have passed class 12 with English securing 40 per cent in aggregate in Vocational Stream-Health care Science from a recognized CBSE board/Centre</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Should be a Registered ANM with a qualifying mark</li>
                        </ul>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">GNM nursing entrance exams and their conducting bodies: -</p>
                        <table class="w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Exam Name</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Conducting Body</th>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Andhra Pradesh GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of medical education, Government of Andhra Pradesh</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Arunachal Pradesh GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Arunachal Pradesh Nursing Council</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Assam GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate for Welfare of Tea and Ex Tea Garden Tribe, Government </td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bihar GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ambedkar Institute of Higher Education, Patna, Bihar</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Chhattisgarh GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Chhattisgarh Directorate Medical Education (CGDME)</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Gujarat GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Admission Committee for Professional Medical Education Courses (ACPMEC), Ahmedabad, Gujarat</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Haryana GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Haryana General Nurse and Midwives Council, Panchkula, Haryana</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Himachal Pradesh (HP) GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Medical Education and Research, Shimla, Himachal Pradesh</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">IOCL BSc Nursing and GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Indian Oil Corporation Limited (IOCL), Assam Oil Division & Assam Oil College of Nursing</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Jharkhand GNM/ANM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Jharkhand Combined Entrance Competitive Examination Board (JCECEB</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Karnataka GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Karnataka State Diploma in Nursing Examination Board, Bengaluru</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Kerala GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Medicine Education, Thiruvananthapuram (Kerala)</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Madhya Pradesh GNTST/PNST 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Madhya Pradesh Board of Professional Education or VYAPAM</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Maharashtra GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Maharashtra Nursing Council, Mumbai</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Manipur GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Government of Manipur, Medical Directorate, Imphal</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Meghalaya GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Department of Health & Family Welfare, Meghalaya</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mizoram GNM</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mizoram College of Nursing, Government of Mizoram</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Odisha GNM/ANM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Nursing, Odisha</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Punjab GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Department of Health and Family Welfare Punjab</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rajasthan GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Government of Rajasthan, Directorate of Medical and Health Services</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sikkim GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Vinayaka Mission's Research Foundation, Sikkim</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tamil Nadu (TN) GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Medical Education - Health & Family Welfare Department, Government of Tamil Nadu</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Telangana GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Medical Education, Government of Telangana</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tripura GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Medical Education, Government of Tripura</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Uttar Pradesh (UP) GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Uttar Pradesh University of Medical Sciences, Saifai Etawah (Uttar Pradesh</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Uttarakhand HNBUMU GNM Admission 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Hemvati Nandan Bahuguna Uttarakhand Medical Education University </td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">West Bengal (WB) GNM 2021</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Government of West Bengal, Health and Family Welfare Department</td>
                            </tr>
                        </table>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing 2021: - Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The GNM Nursing admissions procedure is heavily reliant on the results of the Class 12 Board Exams. Direct admission and entrance tests are both used in the GNM Nursing Admissions procedure. Students are admitted to government colleges through entrance tests administered by State Level Entrance Exams.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Entrance Exams are many and varied. Each state has its own admission tests, while some colleges, like BHU, have their own GNM Nursing entrance exams.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Why Pursue GNM Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Nursing programmes such as GNM Nursing play a crucial role in the healthcare industry, especially in these difficult times. Students can use clinical approaches to aid patients with their requirements because of their occupational training.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The job entails administering to patients and supporting doctors in providing treatment to the public.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A GNM Nursing course's curriculum is specially designed to prepare students to work as full-fledged nurses. Candidates get a mix of theoretical and practical instruction, which aids in the acquisition of basic skills.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nurse: Skills Required<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After completing the GNM diploma, the graduates are registered as an RNRM (Registered Nurse Registered Midwife) and is designated as a Nurse. The Nursing profession involves dealing with patients and assists doctors in providing care. While dealing with the different types of patients, the Nurse attending them should have enough patience to show empathy. Besides this, the Nurse should have demonstrated skills of working with doctors, patients, and other hospital administration, compassion, and excellent communication skills. A nurse should be competent enough to communicate in medical jargon (with doctors) and laymen's terms (with patients). Also, a nurse should possess strong organizational and management skills as a nurse is also responsible for maintaining patient records.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">GNM nursing diploma is the most basic course and is of the shortest duration, and in the meantime, the students have to learn all the nuances involved with the profession. The diploma level programme aims to train the students as nurses and help them develop skills to function efficiently in a hospital environment, provide first aid, blood pressure monitoring, etc., and can work effectively in a team, assisting in research activities. Below is the syllabus that is taught during the course.</p>
                        <div id="nursing-accodion">
                            <h3 class="fs-4" style="font-weight: 600;">First Year</h3>
                            <div>
                                <div class="row" style="--bs-gutter-x: 0rem; border: 2px solid #7A0202;">
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Biological Sciences</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Anatomy & Physiology</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Microbiology</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Behavioral Sciences</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Psychology</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Sociology</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Fundamentals of Nursing</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Fundamentals of Nursing</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">First Aid</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Personal Hygiene</li>
                                        </ul>
                                    </div>
                                    <div class="row" style="--bs-gutter-x: 0rem;">
                                        <div class="col-md-2" style="border: 2px solid #7A0202;">
                                            <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">English</p>
                                        </div>
                                        <div class="col-md-10" style="border: 2px solid #7A0202;">
                                            <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Community Health Nursing</p>
                                            <ul>
                                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Health Nursing</li>
                                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Environmental Hygiene</li>
                                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Health Education & Communication Skill</li>
                                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nutrition</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">Second Year</h3>
                            <div>
                                <div class="row" style="--bs-gutter-x: 0rem; border: 2px solid #7A0202;">
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Medical-Surgical Nursing I</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nursing Assessment</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Patho Physiological Mechanism of Disease</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Altered Immune Response</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Clinical Pharmacology</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Communicable Diseases</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Assessment</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Review of infection, how it spreads and its control</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Reparation, care and administration of antisera and vaccines</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Isolation- review of epidemiology and control measures</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Management of various infectious diseases</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Ear, Nose and Throat</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Assessment of the functions of the ear, nose, and throat.</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Disorders and diseases of the ear, nose, and throat</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Management of conditions and diseases of ear, nose, and throat</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row" style="--bs-gutter-x: 0rem;">
                                    <div class="col-md-3" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Community Health Nursing</p>
                                    </div>
                                    <div class="col-md-3" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Oncology/Skin</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nursing Management of Patients with abnormal cell growth</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Classification of cancer</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Detection and prevention</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Mental Health and Psychiatric Nursing</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">History of Psychiatric</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Mental Health Assessment</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Mental Health</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Psychiatric Nursing Management</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Mental Disorders</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3" style="border: 2px solid #7A0202;">
                                        <p class="text-start fs-5 ps-2" style="color: #7A0202; font-weight: 600;">Computer Education</p>
                                        <ul>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction to computers and disk operating systems</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction to word processing</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction to database</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Graphics and use of Statistical packages</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Computer-aided teaching and testing</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">Third Year</h3>
                            <div class="row" style="--bs-gutter-x: 0rem; border: 2px solid #7A0202;">
                                <div class="col-md-4" style="border: 2px solid #7A0202;">
                                    <p class="text-start fs-5 ps-2 pt-2" style="color: #7A0202; font-weight: 600;">Midwifery and Gynecological Nursing</p>
                                    <ul>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Reproductive System</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nursing Management of pregnant women</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nursing Management of women in Labour</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Complications of pregnancy and its management</li>
                                    </ul>
                                </div>
                                <div class="col-md-4" style="border: 2px solid #7A0202;">
                                    <p class="text-start fs-5 ps-2 pt-2" style="color: #7A0202; font-weight: 600;">Community Health Nursing - II</p>
                                    <ul>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Health System in India</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Healthcare services in India</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Health planning in India</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Specialized Community health services</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Vital health statistics</li>
                                    </ul>
                                </div>
                                <div class="col-md-4" style="border: 2px solid #7A0202;">
                                    <p class="text-start fs-5 ps-2 pt-2" style="color: #7A0202; font-weight: 600;">Pediatric Nursing</p>
                                    <ul>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The concept in child healthcare</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The Newborn</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The Healthy child</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Children with various disorders and diseases</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Welfare of children</li>
                                    </ul>
                                </div>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">Internship Period</h3>
                            <div style="border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Educational Method & Media For teaching in the practice of Nursing</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Introduction to Research</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Professional Trends & Adjustment</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Administration and Ward Management</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Health Economics</li>
                                </ul>
                            </div>
                        </div>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Types of GNM Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Basic, Post Basic, and Distance GNM are the three most popular versions of GNM in India.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Basic Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The basic GNM is the most prevalent form of GNM. It is a bachelor's degree programme that prepares students to gain nursing skills and knowledge to provide comprehensive nursing care to patients with a variety of disorders. The course is designed to produce general nurses who can work effectively as part of a health team in a variety of hospitals and other organizations.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates must pass class 12 examinations with a scientific stream with a minimum of 40% aggregate marks to be eligible for the degree, which lasts three years. Candidates should also be between the ages of 17 and 35. Furthermore, every student must be medically fit.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Post-Basic GNM<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Advanced knowledge is explored by candidates in the post basic GNM or post basic BSc Nursing programmes. This information is delivered in the classroom, as well as through educational trips and clinical lessons. Post-basic GNM has a lot of potentials. Candidates can work at nursing schools, clinics, and public health centres, among other places. The basic version of this course lasts three years, while the normal version lasts two years.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Distance GNM<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Because GNM (General Nursing and Midwifery) is a highly technical profession, remote learning options are restricted. Students should be careful of universities that provide GNM via distant learning.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing Career Options<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">GNM Nursing fresher is competent enough to serve at various hospitals and organizations after completing the diploma. They can start their career in nursing by joining as a Home Nurse, Health Visitor, Community Health Worker, Basic Health Worker, and Rural Health Worker, Aanganwadi and ASHA worker. Below are the other job profiles in which ANM Nursing diploma holders, after attaining substantiate experience in the field, can expect to work as:</p>
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Forensic Nurse</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Legal Consulting Nurse</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Health Nurse</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Teacher - Nursing School</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">ICU Nurse</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Staff Nurse</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Certified Nursing Assistant</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Senior - Nurse Educator</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Home Care Nurse</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Health Care Nurse</li>
                                </ul>
                            </div>
                        </div>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing Salary<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">ANM diploma graduates can expect a starting salary in the range of Rs 8,000 to Rs 12,000. But with experience and attainment of further educational qualification, they can earn Rs 3.2 Lakh per annum to 7.8 Lakh per annum. The amount may fluctuate depending on the employer organization and hospital.</p>
                        <div class="mt-2">
                            <div class="d-flex justify-content-between px-5 py-2" style="background-color: #7A0202;">
                                <h3 class="fs-4 my-3" style="color: #F6A12C; font-weight: 600;">Job Profile</h3>
                                <h3 class="fs-4 my-3" style="color: #F6A12C; font-weight: 600;">Job Description</h3>
                                <h3 class="fs-4 my-3" style="color: #F6A12C; font-weight: 600;">Average Annual Salary</h3>
                            </div>
                            <div class="row p-2" style="border: 2px solid #7A0202; --bs-gutter-x: 0rem;">
                                <div class="col-md-3 pe-2" id="sp-details">
                                    <ul class="ps-0 mb-0">
                                        <li id="sp-details-content-1" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Clinical/Hospital Nurse</h5>
                                        </li>
                                        <li id="sp-details-content-2" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Legal Consulting Nurse</h5>
                                        </li>
                                        <li id="sp-details-content-3" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Teachers</h5>
                                        </li>
                                        <li id="sp-details-content-4" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Forensic Nurse</h5>
                                        </li>
                                        <li id="sp-details-content-5" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Home Nurse</h5>
                                        </li>
                                    </ul>
                                </div>
                                <div id="all-details-bg" class="col-md-9" style="border: 2px solid #7A0202; background-color: #F5E5CE;">
                                    <div class="hide-Content" style="height: 100%;">
                                        <div class="d-flex">
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 80%;">Clinical Nurse Specialists work in doctor's facilities, hospitals, clinics, medical centres, and other healthcare centres. They are typically specialists in particular areas, for example, Diabetology, Pediatrics, Obstetrician and Cardiovascular Health, or Public Policy.</p>
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 20%;">Rs 4,50,553</p>
                                        </div>
                                    </div>
                                    <div class="hide-Content-2" style="height: 100%;">
                                        <div class="d-flex">
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 80%;">Legal Nurse Consultants are registered nurses who offer medical data to legal entities, research organizations and experts of medicine-related cases. The data will be related to care, surveying medical records, or preparing reports and outlines about wounds or sicknesses.</p>
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 20%;">Rs 5,30,989</p>
                                        </div>
                                    </div>
                                    <div class="hide-Content-3" style="height: 100%;">
                                        <div class="d-flex">
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 80%;">Teachers disseminate knowledge to the students with a wide range of subject knowledge at the post-secondary level. They deliver scholarly articles, perform research, and instruct in the discipline.</p>
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 20%;">RS 9,13,657</p>
                                        </div>
                                    </div>
                                    <div class="hide-Content-4" style="height: 100%;">
                                        <div class="d-flex">
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 80%;">Forensic nurses are held responsible for caring for victims of assault, child and elder abuse, domestic violence, neglect, and sexual crimes. Besides treating casualties and emergencies, Forensic Nurses are also responsible for gathering and securing evidence in cases of conflicts and reported crimes.</p>
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 20%;">Rs 4,94,720</p>
                                        </div>
                                    </div>
                                    <div class="hide-Content-5" style="height: 100%;">
                                        <div class="d-flex">
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 80%;">A Home Nurse is a healthcare professional who constantly takes care of the sick or homebound or helps in the functioning of medical offices having staff limitations. Some Home Nurses work and commute between hospitals, schools, and clinics.</p>
                                            <p class="fs-5 text-capitalize p-4" style="color: #7A0202; font-weight: 500; width: 20%;">Rs 2,37,186</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">GNM Nursing: Top Recruiters<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A list of top recruiters in India which recruits the GNM diploma holders is mentioned below:</p>
                        <div class="row">
                            <div class="col-md-3">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">The Indian Red Cross Society</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Health Centres</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Max Hospital</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Manipal Hospital</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Apollo Hospitals Enterprise</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Fortis Healthcare</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medanta Medicity</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Columbia Asia Hospital</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Wockhardt Hospitals</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Global Hospitals</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Indian Nursing Council and various State Nursing Councils</li>
                                </ul>
                            </div>
                        </div>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Besides joining any hospital or organization, GNM diploma holders can continue their education by pursuing higher education. After completing the ANM and GNM, the graduates will become eligible to pursue BSc Nursing and BSc (Post-Basic) Nursing programmes.</p>
                    </div>
                    <div id="bsc-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                        <h1 class="text-uppercase fw-bold" style="color: #7A0202;">bsc</h1>
                        <div class="d-flex justify-content-start align-items-start">
                            <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                        </div>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The BSc Nursing Course is a four-year undergraduate program that focuses on providing medical students with in-depth nursing training. Admission to BSc Nursing is available through the NEET, which was launched by the Indian government, or through a variety of other university-level entrance exams.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The BSc nursing course degree is widely accepted around the world as it teaches nursing science as well as the fundamentals of humanities.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">In India, experts collaborated to create a curriculum that is used in all government and private institutions that offer the BSc Nursing programme. The course has been designed to train and qualify all aspirants to become graduates who can practice the art in a variety of settings.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Nursing science, research, leadership, and other areas that inform nursing practice are covered in class. It also provides a general education in math, humanities, and social sciences to the student.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Basic B.Sc. Nursing is a four-year degree programme that focuses on leadership, research, and practice.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Why Choose BSc Nursing Course?</h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Few professions provide the same benefits as nursing, registered BSc nurses earn high salaries, work with interesting people, and, perhaps most importantly, have a significant impact on people's lives, often saving them. With the registered nurse workforce expected to grow by 15% over the next decade, the nursing industry will also face a growing labour shortage as baby boomers retire.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Most importantly, it is a career with a lot of room for advancement all over the world. After completing your BSc Nursing Course at a reputable nursing institution, you will be able to travel abroad and work for higher pay.</p>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Graduates of the BSc Nursing Course programme have excellent opportunities both in India and abroad.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing Course Fees in India<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The fee is determined by whether the college is private or public, as well as the location where the course is offered to candidates. Private colleges are typically located in urban areas and are more expensive than public colleges. Candidates pursuing a four-year undergraduate programme will be asked to pay between 20,000 and 2.50,000 Rupees per year.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing Course Details<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <table class="w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Degree</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bachelors</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Full-Form</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bachelor of Science in Nursing</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Duration</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Course Duration of Bachelor of Science [B.Sc.] (Nursing) is 4 Years.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Age</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Should have completed 17- 21 years</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Minimum Percentage</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50% in 10+2 from a recognized board</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Subjects Required</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">10+2 with minimum 50% marks in aggregate with science subjects</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Fees Incurred</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">INR 20,000 - 2,50,000 LPA</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Salary Offered</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">INR 3 - 8 lakhs per annum</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Employment Roles</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Staff Nurse, Registered Nurse (RN), Nurse Educator, Medical Coder, Registered Nurse (RN) - Emergency Room, Nurse - Intensive Care Unit (ICU), Neonatal Intensive Care Unit (NICU) Registered Nurse etc.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Placement Opportunities</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Private and Government Hospitals, Healthcare Units</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Top Recruiting Companies</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Indian Red Cross Society, Indian Nursing Council, State Nursing Councils, Kailash Hospital, Metro Hospital, AIIMS, Fortis Hospital, Orphanage, etc.</td>
                            </tr>
                        </table>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing Course Eligibility Requirement<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Students seeking admission to the B.Sc. Nursing programme should be aware of the eligibility requirements. Aspirants must be at least 17 years old; the maximum age to apply for this course is 35 years old, and applications must be submitted by December 31st of the same year.</p>
                        <ul>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">A 10+2 or equivalent examination completion certificate from the Science stream with PCB and English as compulsory subjects is required for admission to the BSc Nursing programme.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">At the 10+2 level, a minimum aggregate score of 50% (40 percent for SC/ST candidates) is required.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Because all admissions will be based on entrance exam performance, candidates must take either a state-level or a university-level entrance exam.</li>
                        </ul>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top Entrance Exam for BSc Nursing Course<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">BSc Entrance Exams are administered by various state governing bodies. Merit-based admissions are also used in some states.</p>
                        <table class="w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Exam Name</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Conducting Body</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Exam type</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Exam level</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Application mode</th>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">AP B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dr NTR University of Health Science</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bihar B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">BCECE Board</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">HPU B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Himachal Pradesh University</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">JECECB NECE B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Jharkhand Combined Entrance Competitive Exam Board</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Kerala Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Government of Kerala</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">MP B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Madhya Pradesh Professional Examination Board</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Odisha B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Directorate of Nursing Odisha</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Punjab B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Baba Farid University of Health Sciences, Faridkot</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">UP B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Uttar Pradesh University of Medical Sciences</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">West Bengal B.Sc. Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">West Bengal Joint Entrance Examinations</td>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Level</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Online</td>
                            </tr>
                        </table>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing Course Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The BSc Nursing curriculum is designed in such a way that students gain both theoretical and practical experience in medicine. The course includes core subjects such as genetics, nutrition, anatomy, and physiology, as well as electives such as computer science, English, and ethics to help students improve their comprehension and communication skills.</p>
                        <div id="bsc-accodion">
                            <h3 class="fs-4" style="font-weight: 600;">SYLLABUS OF 1ST YEAR BSc NURSING COURSE 2024</h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER I</th>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER II</th>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physiology</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biochemistry</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nutrition</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Microbiology</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Introductions to Computers</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">English</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Psychology</td>
                                    </tr>
                                </table>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">SYLLABUS OF 2ND YEAR BSc NURSING COURSE 2024</h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER III</th>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER IV</th>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sociology</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharmacology</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pathology</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Genetics</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Surgery</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Community Health (Practical work)</td>
                                    </tr>
                                </table>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">SYLLABUS OF 3RD YEAR BSc NURSING COURSE 2024</h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER V</th>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER VI</th>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Child Health</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mental Health</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Practical Work</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Self-Study</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Midwifery and Obstetrical Nursing</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">English</td>
                                    </tr>
                                </table>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">SYLLABUS OF 4TH YEAR BSc NURSING COURSE 2024</h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER VII</th>
                                        <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">SEMESTER VIII</th>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing Research and Statistics</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Management of Nursing Services and Education</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Internship (Integrated Practice)</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Medical-Surgical Nursing (Adult and Geriatrics)</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Research Project</td>
                                        <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Research Project</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">SALARY OF BSc NURSE IN INDIA<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Fresh graduates with a BSc Nursing degree can expect to earn between INR 7,000 and INR 15000 per month. After 2 to 3 years of experience, the salary ranges from INR 20,000 to INR 30,000. Nurses with more than 5 years of experience can expect to earn between INR 50,000 and INR 70,000.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc NURSE JOBS IN INDIA<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The available jobs in India for BSc students are listed in the table below, along with job descriptions and salaries.</p>
                        <table class="w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">JOB</th>
                                <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">JOB DESCRIPTION</th>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Nurse Specialist</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">A clinical nurse specialist is a type of advanced practice nurse who can offer advice on specific conditions or treatment plans.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Legal Nurse Consultant</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">A legal nurse consultant is a registered nurse who consults on medical-related legal cases using her expertise as a health care provider and specialized training. To achieve the best results for their clients, legal nurse consultants assist attorneys in reading medical records and understanding medical terminology and healthcare issues.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Professors</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">At the post-secondary level, professors teach a wide range of subjects to students. They publish scholarly articles, conduct research, and teach courses in the discipline.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Forensic Nurse</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">The application of the nursing process to public or legal proceedings, as well as the application of forensic health care in the scientific investigation of trauma and/or death related to abuse, violence, criminal activity, liability, and accidents, is defined as forensic nursing.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Travelling Nurse</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">A travelling nurse is a healthcare professional who assists chronically ill or homebound patients or assists medical offices with staffing shortages. Some Travel Nurses work in a variety of settings, including hospitals, schools, and clinics.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nurse Educator</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">A Nurse Educator's primary responsibility is to teach aspiring nurses about patient care by developing a curriculum and teaching through lectures or lab/clinical work. Furthermore, many aspiring nurses regard their educators as mentors or advisors.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Emergency Room Nurse</td>
                                <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Emergency Room nurses collaborate with physicians and other healthcare professionals to provide care and monitor health conditions, plan long-term care needs, administer medicine, use medical equipment, perform minor medical procedures, and advise patients and their families about illness and care.</td>
                            </tr>
                        </table>
                        <center>
                            <button id="view-postBsc" class="btn shadow fs-4 fw- my-3 px-3 py-2" style="background-color: #7A0202; color: #F6A12C; border-radius: 0px;">Post Basic B.SC Nursing<i class="fa-solid fa-arrow-down-long fa-beat ms-2"></i></button>
                        </center>
                        <div id="content-postBsc">
                            <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing (Post Basic) Eligibility Criteria<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">To fulfil eligibility criteria for BSc Nursing (Post Basic) candidates should meet the parameters mentioned below:</p>
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should clear Class 12 from a recognized board preferably in the Science stream</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should be registered as Registered Nurses and Registered Midwives (RNRM)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should possess a three-year diploma in General Nursing and Midwifery (GNM)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should have a minimum of two years of experience in the profession (after registration as RNRM)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Male candidates who have not done midwifery in GNM should possess a certificate in any of the nursing courses of 6-9 months duration prescribed by the Indian Nursing Council instead of midwifery</li>
                            </ul>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;"><b>Note:</b> The eligibility criteria mentioned above are basic and might vary from institute to institute.</p>
                            <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Post Basic Nursing Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Subjects that are typically taught in two-year Post Basic BSc Nursing course include the following: -</p>
                            <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BSc Nursing (Post Basic) Course Curriculum<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <div id="adn">
                                <h3 class="fs-4" style="font-weight: 600;">Year-I<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                                <div>
                                    <table class="w-100" style="border: 2px solid #7A0202;">
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing Foundation</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biochemistry & Biophysics</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Microbiology</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Child Health Nursing</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">English</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nutrition & Dietetics</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Psychology</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Maternal Nursing</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Medical & Surgical Nursing</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Universal Human Values & Personality</td>
                                        </tr>
                                    </table>
                                </div>
                                <h3 class="fs-4" style="font-weight: 600;">Year-II<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                                <div>
                                    <table class="w-100" style="border: 2px solid #7A0202;">
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sociology</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Community Health Nursing</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mental Health Nursing</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Introduction to Nursing Education</td>
                                        </tr>
                                        <tr>
                                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Introduction to Nursing Administration</td>
                                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Introduction to Bio-Statistics and Nursing Research</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Nurses play a significant role in the field of healthcare. Candidates with a degree in P.B.B.Sc. can find decent jobs in government and private hospitals, nursing homes, clinics, rehabilitation centres, community health centres, NGOs, etc. However, to avail better career opportunities, candidates are advised to obtain a master's degree in MSc Nursing after completing the course.</p>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Some of the popular job profiles that BSc Nursing (Post Basic) students can take up include: -</p>
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Chief Nursing Officer: One of the major responsibilities of a chief nursing officer (CNO) is to maintain clinical and patient-care standards. This means that a CNO needs to ensure that patients are safe in the hospital and are receiving appropriate medical care.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Psychosocial Rehabilitation Specialist: A psychosocial rehabilitation specialist treats patients suffering from some emotional or mental disorders. Treatment of such patients usually addresses relationships with family and friends.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Critical Care Nurse: A critical care nurse is responsible for taking care of seriously ill or injured patients. Such a nurse assesses patients' medical condition, performs diagnostic tests, and assists doctors with the required medical procedures.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nurse Instructor: A nurse instructor is responsible for planning, development, and instruction of nursing courses for a medical program.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Paramedic Nurse: Responsibilities of a paramedic nurse include driving and staffing ambulances, responding to emergency 999 calls, helping patients in getting emergency treatment, etc.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nurse Manager: A nurse manager is a professional who evaluates the performance of staff nurses, provides them mentoring, contributes to their professional development, interviews, and hires nurses, etc.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Health Specialist: A community health specialist or a health educator helps develop as well as implement programmes that inform the public about various health-related issues.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Nursing Assistant: A nursing assistant is a trained professional who provides basic care to patients and helps them in daily activities such as bathing.</li>
                            </ul>
                        </div>
                    </div>
                    <div id="msc-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                        <h1 class="text-uppercase fw-bold" style="color: #7A0202;">msc</h1>
                        <div class="d-flex justify-content-start align-items-start">
                            <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                        </div>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">M.Sc. Nursing is a postgraduate degree, to which those who have successfully completed B.Sc. in nursing from a recognized institute can apply. The two-year program offers specialization in various branches of nursing, such as ambulatory care nursing, cardiac nursing, cardiac intervention nursing, critical care nursing, emergency nursing, pediatric nursing, and many more.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility criteria for MSc Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <ul>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should have completed their B.Sc. degree from a recognized institute.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Some institutes have a minimum pass percentage.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Many colleges and universities offer admission based on the performance in the entrance exam conducted by them.</li>
                        </ul>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MSc Nursing Course Duration and Fees<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The average course fees for the two-year degree program are around INR 1.5 Lakhs to INR 3.5 Lakhs, inclusive of all the facilities. The fee in government institutes is comparatively less.</p>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus of MSc. Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <div id="msc-adn">
                            <h3 class="fs-4" style="font-weight: 600;">First Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Advanced nursing and allied subjects</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing education</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Research and statistics</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Nursing, I</td>
                                    </tr>
                                </table>
                            </div>
                            <h3 class="fs-4" style="font-weight: 600;">Second Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <div>
                                <table class="w-100" style="border: 2px solid #7A0202;">
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing management</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Nursing II</td>
                                    </tr>
                                    <tr>
                                        <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Practical (Clinical nursing, thesis viva, nursing education and management)</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Career Scope after MSc Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                        <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A nurse with a Postgraduate degree in nursing has chances of getting jobs in multispecialty hospitals, private or government healthcare units, academic or research institutes, nursing homes, old-age homes, and armed forces. They can work as a nursing instructor, staff nurse, nurse assistant, or nursing supervisor. A postgraduate in the field can expect to earn an average annual salary of around INR 1 Lakh to INR 2 Lakhs. With the increasing need for caregivers and nurses in hospitals, healthcare centres, in old age homes, hospice centres, private nurses at home, demand for nurses is on the rise., so placement opportunities are also very good. With many new specialization streams coming up, there is a need for trained nurses who can specialize in these new branches and can even impart the knowledge to other students. There is a perpetual shortage of trained nurses in India and abroad. Indian nurses are always in high demand in other countries because of their diligence and a loving and empathetic nature.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <script>
        $(document).ready(function() {
            $('#nursing-section-all-btn a').on('click', function() {
                $(this).css({
                    'background-color': '#7A0202',
                    'color': '#F6A12C'
                });

                $(this).siblings().css({
                    'background-color': '#F6A12C',
                    'color': '#7A0202'
                });
            });
            $('#gnm-content').siblings().hide();
            $('#gnm').click(function() {
                $('#gnm-content').siblings().hide();
                $('#gnm-content').fadeIn();
            });
            $('#bsc').click(function() {
                $('#bsc-content').siblings().hide();
                $('#bsc-content').fadeIn();
            });
            $('#msc').click(function() {
                $('#msc-content').siblings().hide();
                $('#msc-content').fadeIn();
            });

            $('#nursing-accodion').accordion({
                collapsible: true,
                active: false,
                icons: {
                    header: 'ui-icon-plus',
                    activeHeader: 'ui-icon-close'
                }
            });

            $('#bsc-accodion').accordion({
                collapsible: true,
                active: false,
                icons: {
                    header: 'ui-icon-plus',
                    activeHeader: 'ui-icon-close'
                }
            });

            $('.ui-accordion-header-icon').css({
                'float': 'right',
                'margin-top': '0.4%'
            });

            $('.hide-Content-2').hide();
            $('.hide-Content-3').hide();
            $('.hide-Content-4').hide();
            $('.hide-Content-5').hide();
            $('.hide-Content-6').hide();
            $('.hide-Content-7').hide();
            $('.hide-Content-8').hide();
            $('.hide-Content-9').hide();
            $('.hide-Content-10').hide();

            $('#sp-details-content-1').click(function() {
                $('.hide-Content').siblings().hide();
                $('.hide-Content').show('slide');
            });

            $('#sp-details-content-2').click(function() {
                $('.hide-Content-2').siblings().hide();
                $('.hide-Content-2').show('slide');
            });

            $('#sp-details-content-3').click(function() {
                $('.hide-Content-3').siblings().hide();
                $('.hide-Content-3').show('slide');
            });
            $('#sp-details-content-4').click(function() {
                $('.hide-Content-4').siblings().hide();
                $('.hide-Content-4').show('slide');
            });
            $('#sp-details-content-5').click(function() {
                $('.hide-Content-5').siblings().hide();
                $('.hide-Content-5').show('slide');
            });
            $('#sp-details-content-6').click(function() {
                $('.hide-Content-6').siblings().hide();
                $('.hide-Content-6').show('slide');
            });
            $('#sp-details-content-7').click(function() {
                $('.hide-Content-7').siblings().hide();
                $('.hide-Content-7').show('slide');
            });
            $('#sp-details-content-8').click(function() {
                $('.hide-Content-8').siblings().hide();
                $('.hide-Content-8').show('slide');
            });
            $('#sp-details-content-9').click(function() {
                $('.hide-Content-9').siblings().hide();
                $('.hide-Content-9').show('slide');
            });
            $('#sp-details-content-10').click(function() {
                $('.hide-Content-10').siblings().hide();
                $('.hide-Content-10').show('slide');
            });

            $('#content-postBsc').hide();

            $('#view-postBsc').click(function() {
                $('#content-postBsc').slideToggle();
            });

            $('#adn').accordion({
                collapsible: true,
                active: false,
                icons: {
                    header: 'ui-icon-arrowthick-1-s',
                    activeHeader: 'ui-icon-arrowthick-1-n'
                }
            });

            $('#adn .ui-accordion-header-icon').css({
                'float': 'right',
                'margin-top': '0.4%'
            });

            $('#msc-adn').accordion({
                collapsible: true,
                active: false,
                icons: {
                    header: 'ui-icon-arrowthick-1-s',
                    activeHeader: 'ui-icon-arrowthick-1-n'
                }
            });

            $('#msc-adn .ui-accordion-header-icon').css({
                'float': 'right',
                'margin-top': '0.4%'
            });

        });
    </script>
</body>

</html>





@include('components.img-slider')
@include('footer')