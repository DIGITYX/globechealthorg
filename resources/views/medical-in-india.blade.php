@include ('header')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #medical .top-section {
            background-color: #F6A12C;
        }

        #medical .top-section h1 {
            font-size: 60px;
        }

        #brilliant-accordian .ui-accordion-content-active {
            height: 150px;
        }

        #brilliant-accordian .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #brilliant-accordian .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #syllabusTabs-1 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #syllabusTabs-1 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Periodontology-2 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Periodontology-2 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Oral-3 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Oral-3 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Conservative-4 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Conservative-4 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Orthodontics-5 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Orthodontics-5 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Maxillofacial-6 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Maxillofacial-6 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #jit-7 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #jit-7 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Pediatric-8 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Pediatric-8 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #Medicine-9 .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Medicine-9 .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }


        #syllabusTabs-1 .ui-accordion-content-active {
            height: 100px;
        }

        #syllabusTabs-1 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #syllabusTabs-1 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Periodontology-2 .ui-accordion-content-active {
            height: 100px;
        }

        #Periodontology-2 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Periodontology-2 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Oral-3 .ui-accordion-content-active {
            height: 100px;
        }

        #Oral-3 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Oral-3 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Conservative-4 .ui-accordion-content-active {
            height: 100px;
        }

        #Conservative-4 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Conservative-4 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Orthodontics-5 .ui-accordion-content-active {
            height: 100px;
        }

        #Orthodontics-5 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Orthodontics-5 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Maxillofacial-6 .ui-accordion-content-active {
            height: 100px;
        }

        #Maxillofacial-6 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Maxillofacial-6 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #jit-7 .ui-accordion-content-active {
            height: 100px;
        }

        #jit-7 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #jit-7 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Pediatric-8 .ui-accordion-content-active {
            height: 100px;
        }

        #Pediatric-8 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Pediatric-8 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Medicine-9 .ui-accordion-content-active {
            height: 100px;
        }

        #Medicine-9 .ui-accordion-header-active {
            background-color: #7A0202;
            color: #F6A12C;
        }

        #Medicine-9 .ui-accordion-header-collapsed {
            color: #7A0202;
        }

        #Mdtab .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #Mdtab .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #MdtabTwo .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #MdtabTwo .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }

        #MdtabThree .ui-state-active a {
            background-color: #7A0202;
            color: #F6A12C;
            font-weight: 600;
        }

        #MdtabThree .ui-state-default {
            color: #7A0202;
            background-color: #F6A12C;
        }
    </style>

</head>

<body>

    <section id="medical">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">medical from india</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div id="medical-section" class="d-flex justify-content-center align-items-center">
                    <a id="mbbs" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #F6A12C; background-color: #7A0202; border-radius: 0px;">mbbs</a>
                    <a id="bams" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">bams</a>
                    <a id="bhms" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">bhms</a>
                    <a id="bums" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">bums</a>
                    <a id="bnys" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">bnys</a>
                    <a id="bds" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">bds</a>
                    <a id="mds" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">mds</a>
                    <a id="md" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">md</a>
                    <a id="ms" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">ms</a>
                </div>
                <div id="mbbs-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">MBBS</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">During one year of MBBS internship, students can work with hospitals and healthcare centers as consultants, physicians, and medical assistants in critical care units. They can also work in health campaigns organized by the government and create awareness among public about diseases, medicines, health, and fitness through conferences.
                        On completion of MBBS internship, the students can get themselves registered as doctors with the Medical Council of India (MCI). They can either apply for a post-graduate degree in medical science i.e., MD/MS or continue working in the health sector as qualified doctors.
                        While pursuing further education in medical science, MBBS-degree holders can also associate with pharmaceuticals as research associates. Moreover, the option for taking Combined Medical Services Examination is also open for MBBS graduates. They can be employed with the central government organizations, including hospitals, defense sector, railways, and with the local/state government.</p>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility for MBBS Degree<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must have passed Class 12/higher secondary/pre-university qualifying examination with science subjects i.e., Physics, Chemistry, and Zoology/Botany. They also must have studied English as the main subject as a criterion for qualifying examination.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Moreover, candidates also need to fulfil the age limit criteria i.e., they must have completed 17 years of age at the time of admissions.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">There are additional eligibility conditions as mentioned by the regulatory authorities for MBBS i.e., Medical Council of India (MCI).There are additional eligibility conditions as mentioned by the regulatory authorities for MBBS i.e., Medical Council of India (MCI).</li>
                    </ul>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">What are the required skills for MBBS?</h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Every medical and health sciences practitioner must have the following skills: -</p>
                    <ul class="row">
                        <div class="col-md-5">
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Ability to work in a critical and dynamic environment</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Professional commitments and medical ethics</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Desire for knowledge and learning new research</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Scientific research and development skills</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Sharp memory and prompt approach</li>
                        </div>
                        <div class="col-md-4">
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Communication interpersonal skills</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Counselling and caring skills</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Approachable and empathetic skills</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medical writing skills</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Patience and perseverance</li>
                        </div>
                    </ul>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Subjects in MBBS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">In the MBBS course curriculum, aspiring doctors not only learn about everything in and around the medical and healthcare industry, but they also learn the ethical practices, get to intern with hospitals and volunteering projects. Check the table below for subjects in the MBBS course:</p>
                    <p class="mt-3 mb-0 fs-4 py-2 fw-bold text-center" style="color: #fff; background-color: #7A0202; font-weight: 500;">Bachelor of Medicine and Bachelor of Surgery (MBBS) Syllabus</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="p-3 w-50 text-center fs-5" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Anatomy</td>
                            <td class="p-3 w-50 text-center fs-5" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Dermatology & Venereology</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Biochemistry</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Medicine</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Physiology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Obstetrics & Gynecology</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Forensic Medicine & Toxicology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Ophthalmology</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Microbiology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Orthopedics</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Pathology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Otorhinolaryngology</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Pharmacology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Pediatrics</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Anesthesiology</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Psychiatry</td>
                        </tr>
                        <tr>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Community Medicine</td>
                            <td class="p-3 text-center fs-5 w-50" style="border: 2px solid #7A0202; color:#7A0202; font-weight: 500;">Surgery</td>
                        </tr>
                    </table>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MBBS Entrance Exams<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">To get admission in MBBS course in India, a student needs to appear for the National Eligibility cum Entrance Test (NEET). In fact, this is the only entrance test to get admission in MBBS course and is accepted by both government and private institutions. There used to be two other major entrance tests for admission in MBBS course in India were JIPMER MBBS Exam and AIIMS MBBS Exam. However, these examinations were scrapped in 2019 making NEET the most important medical entrance test in India.</p>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MBBS Scope, Top Companies/Employers & Salary<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">There is a plethora of career opportunities after completing MBBS. Considered to be one of the noblest professions, medical practitioner, or doctor tops the list of careers after MBBS. The following section talks about popular career options or specializations to opt for after completing an MBBS degree.</p>
                    <p class="mt-3 fs-5 mb-1" style="color: #7A0202; font-weight: 500;"><b>General Physician:</b> MBBS degree holders can start their career as a general physician, who studies, diagnoses, and cures illnesses of patients. Commonly, a physician treats illnesses at primary stages, and if, after diagnosis, the disease is found to be in a critical stage, the patient is referred to a relevant medical practitioner.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The average salary offered to a general physician is <b>Rs 4-5 lakh per annum*</b>.</p>
                    <p class="mt-3 fs-5 mb-1" style="color: #7A0202; font-weight: 500;"><b>Pediatrician:</b> A medical practitioner who specializes in the treatment of illnesses in children and examines their general growth and development. A pediatrician heals children right from their time of birth to their adolescence and even later. They help in early diagnosis of any illness in developing children, guide parents on food and their allergies to children. The practitioner provides preventive care, helps in the growth and development of children with special needs, and monitoring side effects and allergies of medicines.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The starting salary offered to a pediatrician is over <b>Rs. 4.5 lakh per annum</b>.</p>
                    <p class="mt-3 fs-5 mb-1" style="color: #7A0202; font-weight: 500;"><b>Medical Assistant (Surgery):</b> Starting a career as a medical assistant in specialization such as cardiology, dermatology, oncology, nephrology, neurology, gynecology, and ophthalmology, is a good way to learn about performing surgeries on patients. After completing the studies of specialized medical courses, they will be equipped to diagnose and treat patients with modern surgical techniques as per their medical specialty. Over the years, with the help of modern science and technology, there are medical achievements by renowned surgeons, which shows that this profession is entirely based on continuous learning and practicing.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The average salary offered to a medical assistant is <b>Rs. 3-4 lakh per annum</b>.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;"><b>*Source:</b>Payscale.com</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">MBBS career options are inclusive but not limited to the above professions. There are several avenues and industries where medical practitioners or MBBS degree holders play a crucial role.</p>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top Recruiters<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">MBBS career options aThe top recruiters for MBBS degree holders are majorly Hospitals, Medical Research Centers, and Pharmaceuticals, etc. The list of recruiters for MBBS degree includes:</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.medanta.org/careers" target="_blank">Medanta Hospitals <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.fortishealthcare.com/careers-at-fortis" target="_blank">Fortis Healthcare Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://sunpharma.com/careers/" target="_blank">Sun Pharmaceutical Industries Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.hdfcergo.com/career/career-path" target="_blank">Apollo Munich Health Industries Co Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://sgrh.com/working-at-sir-ganga-ram" target="_blank">Sir Ganga Ram Hospital<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://lilavatihospital.com/Careers" target="_blank">Lilavati Hospital and Research Centre<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.wockhardt.com/careers/careerwockhardt/" target="_blank">Wockhardt Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.apollohospitals.com/corporate/careers/" target="_blank">Apollo Hospitals Enterprises Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.cipla.com/careers" target="_blank">Cipla Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.careinsurance.com/rhicl/careers" target="_blank">Religare Health Insurance Company Ltd<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                        <tr>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.apollohospitals.com/corporate/careers/" target="_blank">Indraprastha Apollo Hospitals<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                            <td class="w-50 fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none;"><a style="color: #7A0202;" href="https://www.aiims.edu/index.php/en/notices/recruitment/aiims-recruitment" target="_blank">All India Institute of Medical Sciences<i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a></td>
                        </tr>
                    </table>
                </div>
                <div id="bams-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">bams</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Following BAMS, candidates will have the chance to serve in prestigious government agencies and hospitals. This government employment cost as much as a doctor's wage. After graduating from BAMS, the Indian government permits the degree holders to open their Ayurvedic pharmacy or clinic. Following BAMS, students can obtain a PhD or MD in Ayurveda or related fields and work for top Ayurvedic companies and brands like Himalaya. In addition to job possibilities and career opportunities, learning BAMS would include understanding Ayurveda's roots and applications of our daily lives, which will aid in the transition to a healthy lifestyle.</p>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Why should one pursue BAMS Course?</h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Ayurveda is an ancient method of treating sickness or illness. It is well known all over the world. Since the World Health Organization (WHO) has offered avenues to spread Ayurveda, BAMS provides students with career opportunities both in India and abroad.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Degree Level</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Undergraduate</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Course Duration</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">5 Years</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Minimum Academic Requirement</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Class 12 with Physics, Chemistry and Biology (Medical Stream)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Subject Requirement</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physics, Chemistry and Biology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Minimum Aggregate Score Requirement</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50 percent or more</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Frequency of Exam</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Annual</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Admission/ Selection Process</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Entrance Exam Based</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Exams Accepted</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">NEET, OJEE, KEAM, etc.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Course Fee</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs 20,000 - Rs 3,00,000 per year</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Initial Salary</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs 3 Lakh per annum - Rs 15 Lakh per annum</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Job Roles</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Business Development Officer, Ayurvedic Doctor, Category Manager, Resident Medical Officer, Jr. Clinical Trial Coordinator, Medical Representative, etc.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-30 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Areas of Employment</td>
                            <td class="fs-5 py-2 w-70 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Government/Private Hospitals, Nursing Homes, Ayurvedic Clinics, Own Business, Wellness Centres, etc.</td>
                        </tr>
                    </table>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility Criteria for BAMS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">To pursue BAMS course in Indian colleges/ universities, aspirants should clear Class XII in Science stream with PCB (Physics, Chemistry, Biology) subjects.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">In most cases, the minimum percentage of students require in Class XII to be eligible for BAMS course admissions is 50% to 60%. However, the minimum percentage criteria change depending on a college/ university policy.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Some universities may also have a minimum age bar as their BAMS eligibility criteria.</li>
                    </ul>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Candidates who fulfil the above eligibility criteria must appear for the National Eligibility cum Entrance Test (NEET) and qualify for it. Admission to the BAMS course is through centralized counselling based on the NEET merit list.</p>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BAMS Admissions Process<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">NEET is used to determine admission to BAMS (National Eligibility cum Entrance Test). Many medical programmes, including BAMS, now require this entry test. Following NEET, BAMS aspirants will be eligible to receive a centralized counselling invitation to select a college based on their results. After that, colleges can conduct a personal interview round to narrow down the candidates further.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The BAMS course does not offer any specializations. Postgraduate programmes in Ayurveda Medicine and Surgery require candidates to choose domains. M.S. (Master of Surgery) (Ayurveda) and M.D. (Doctor of Medicine) are two of these programmes (Ayurveda).</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">In MS (Ayurveda) and MD (Ayurveda) programmes, candidates can choose from the specializations mentioned below.<i class="fa-solid fa-angles-right fa-fade ms-2"></i></p>
                    <ul class="row">
                        <div class="col-md-3">
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Padartha Vigyan</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Sharir Rachana</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Sharir Kriya</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Swasthavritta</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Rasa Shastra</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Agad Tantra</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Rog Vikriti Vigyan</li>
                        </div>
                        <div class="col-md-3">
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Charak Samhita</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Prastuti and Stri Roga</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">KaumaraBhritya</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Kayachikitsa</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Shallya Tantra</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Shalakya Tantra</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Charak Samhita</li>
                        </div>
                    </ul>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Course Curriculum for BAMS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">BAMS is a five year and 6-month long bachelor degree course. The course duration includes 4.5 years of academic sessions and one year of internship. The 4.5 years of educational sessions are divided into three professional courses of 1.5 years each. In the first professional course, students are taught about the following subjects:</p>
                    <table class="w-100">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">First professional course</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Second professional course</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Third professional course</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">History of the Ayurvedic system</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Toxicology</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Modern anatomy</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Basic principles of Ayurveda</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Pharmacology</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Principle of surgery</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Anatomy</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Ayurvedic Pharmaceutical Science</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">ENT</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Physiology</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Skin</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Obstetrics</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Gynecology</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Pediatrics</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Internal Medicine</th>
                        </tr>
                    </table>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BAMS Fee Structure<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The fee structure for BAMS colleges depends depending on whether they are public or private. The cost of a course often varies by jurisdiction. Aspirants should, however, look at the table below to get a sense of the fee structure.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-2 w-50" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #fff; background-color: #7A0202;">Year/Process</th>
                            <th class="fs-4 text-center py-2 w-50" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #fff; background-color: #7A0202;">Fee in Rupees</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">BAMS first year fee</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">50,000 to 2,50,000</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">BAMS full course fee without yearly charges</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">3,00,000 to 10,00,000</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">BAMS full course fee with yearly charges</th>
                            <td class="fs-5 text-center py-3" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">5,00,000 to 18,00,00</th>
                        </tr>
                    </table>
                    <h4 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Job Profile and Top Recruiters for BAMS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">In the past, there were majorly two options available for freshly graduated Ayurveda doctors higher studies or personal practice by opening a clinic. However, these days there are a plethora of job opportunities available for BAMS graduates in both public and private sectors. Some of the industries in which students can look forward to making a career after clearing BAMS are:</p>
                    <p class="mt-3 fs-4 mb-0 py-2 text-center" style="color: #fff; background-color: #7A0202; font-weight: 500;">Relevant Industries for BAMS Graduates</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Healthcare industry</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Pharmaceutical industry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Education industry</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Nursing industry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Life Science industry</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Medical Tourism industry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Hotel industry</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">-</td>
                        </tr>
                    </table>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Look at different job opportunities available for BAMS graduates below: -</p>
                    <ol>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Physician:</b> Before students start their clinical practice, it is always advised to work under some senior practitioners to gain relevant experience. Along with regular exercise under a practitioner, students can opt for specialized practice (such as treatment for spinal disorders, skin diseases, etc.) after gaining complete knowledge.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Teacher:</b> If a student wishes to build their career in teaching, it becomes necessary to complete post-graduation. For post-graduation, students can choose to pursue either MD or postgraduate diplomas in any subject of their choice. Once students have their post-graduation degree, they can join any government or private college as a lecturer.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Manager:</b> Students who wish to enter management can pursue courses such as Masters in Public Health (MPH), Masters in Health Administration (MHA), and MBA in Hospital and Healthcare Management. Such courses are in great demand and offer promising employment opportunities for students.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Clinical Research Associate:</b> These days, many universities have different postgraduate courses in clinical research. Students can pursue such courses to secure a job as a Clinical Research Associate in the research units of other pharmaceutical companies.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Drug Manufacturer:</b> Manufacturing of Ayurveda medicines and related products such as cosmetics is a booming business these days. To make a career in the field, students can choose to pursue courses such as MSc in Pharmaceutical Medicine and Diploma in Herbal Medicinal Manufacturing after completing the BAMS course.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Health Supervisor/ Therapist:</b> Many international tourists look towards taking natural Ayurveda treatments in health resorts and spa centers across India. Tourists usually prefer natural therapies for arthritis, obesity, migraine, premature ageing, skin diseases, high cholesterol, and diabetes. BAMS students can opt to work as supervisors in such health centers of various hotels and resorts. Students can also open their health center.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Medical Supervisor:</b> This option includes working as a medical supervisor in companies that prepare Ayurveda medicines.</li>
                    </ol>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">When it comes to hiring, government and private hospitals are the major recruiters for BAMS graduates. However, top recruiters that offer jobs to Ayurveda practitioners other than hospitals are mentioned below:</p>
                    <p class="mt-3 fs-4 mb-0 py-2 text-center" style="color: #fff; background-color: #7A0202; font-weight: 500;">Top Recruiters for BAMS Graduates</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Patanjali Ayurved Limited</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Dabur</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">The Himalaya Drug Company</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Zandu Pharmaceuticals Works Limited</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Surya Herbal Limited</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Vicco Laboratories</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Charak Pharma Private Limited</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Emami Limited</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Hamdard Laboratories</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Baidyanath</td>
                        </tr>
                    </table>
                    <h4 class="mt-3 fs-4 mb-2" style="color: #7A0202; font-weight: 600;">BAMS Salary<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h4>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">BAMS graduates earn between INR 4,00,000 and INR 12,00,00 per year.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">BAMS graduates are well compensated in government organizations, while in the private sector, the remuneration of BAMS graduates varies greatly depending on the employer, ranging from INR 4,00,000 to INR 8,00,000.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Salary is determined by a person's talents, experience in the area, job description, and other factors.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Below is a table with specific information on wage statistics based on: experience and job profile: -</li>
                    </ul>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 600;">Experience wise</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Below is the table showing the salary data of BAMS qualified candidates based on their experience level in the field:</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-2 w-50" style="font-weight: 600; color: #fff; background-color: #7A0202;">Level of Experience</th>
                            <th class="fs-4 text-center py-2 w-50" style="font-weight: 600; color: #fff; background-color: #7A0202;">Average Annual Salary</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Freshers Level</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 2,00,000- 6,00,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Experience Level</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 3,00,00-9,00,000</td>
                        </tr>
                    </table>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 600;">Job Role-wise</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Below is the table showing the salary data of BAMS qualified candidates based on their job profile in the field:</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-2 w-50" style="font-weight: 600; color: #fff; background-color: #7A0202;">Job Profile</th>
                            <th class="fs-4 text-center py-2 w-50" style="font-weight: 600; color: #fff; background-color: #7A0202;">Average Salary</th>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Ayurvedic Physician</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 3,58,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Medical Officer</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 4,98,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Sales Representative</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 2,46,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Lecturer</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 2,97,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Pharmacist</td>
                            <td class="fs-5 text-center py-2" style="border: 2px solid #7A0202; font-weight: 500; text-decoration: none; color: #7A0202;">Rs 2,26,000</td>
                        </tr>
                    </table>
                </div>
                <div id="bhms-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">bhms</h1>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility Criteria for Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The minimum eligibility for pursuing BHMS is X and XII qualifications from an approved educational board with Biology/Chemistry/Physics/English as the major subjects studied in class XII, with an aggregate score of at least 50 per cent. The minimum age limit prescribed is 17 years.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Required Skillset for Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Homeopathy doctors require a unique set of skills to best serve their patients; some of which are inherent, and others which can be learned. Everyday duties will necessitate distinct skills, and by perfecting and refining these skills they can make themselves more competitive and their work will be much more attainable and enjoyable. The vital skills necessary for pursuing BHMS are as mentioned below:-</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Interest in promoting natural health and being proficient in homeopathic remedies</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Ability to explain complex ideas easily, and using logic/reasoning to identify the strengths/weaknesses of alternative solutions</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Ability to priorities work and manage workload including the ability to work under pressure</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Building and developing excellent relationships with patients</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Emotional resilience and initiative and willingness to work in a pressured environment and challenging/stressful situations</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Enthusiastically looking for ways to help others and a compassionate/caring approach to other people's feelings</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Giving full attention to what others are conveying, taking time in understanding the points stated, asking queries as apt, and avoiding untimely interruption</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Strong verbal and listening skills, an open mind and willingness to learn</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The ability to work efficiently as part of a multidisciplinary healthcare team</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Course Duration and Admission Criteria for Pursuing Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">BHMS is an undergraduate academic degree course which covers medical knowledge of the homeopathic system. The duration of the course is 5.5 years which includes 4.5 years of study followed by 1 year of internship. Each student must undergo a compulsory rotating internship of one year, after passing the final BHMS examination. Thereafter only, the student shall be eligible for the award of the degree of BHMS by the respective college/university/institute.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Admission to BHMS course is done through the entrance exam. Candidates need to go through different entrance exams conducted at the state-level and national-level. Some of the entrance exams conducted for admissions to BHMS are:</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">National Eligibility Cum Entrance Test (NEET)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Bharati Vidyapeeth Common Entrance Test (BVP CET)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Engineering, Agricultural, and Medical Common Entrance Test (Telangana and Andhra Pradesh) (EAMCET)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Indraprastha University Common Entrance Test (IPU CET)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Kerala Engineering, Agriculture and Medical (KEAM) and</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Punjab University Common Entrance Test (PUCET)</li>
                    </ul>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Candidates are selected based on the marks obtained in the 12th final exam and the respective entrance exam, which is followed by a round of personal interview and group discussion. With this, the abilities and skills of candidates are judged and they are shortlisted. Candidates who are shortlisted can appear for further counselling rounds.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Course Curriculum for Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">BHMS course comprises theoretical and practical knowledge of the homeopathic medication system. The course curriculum cover topics such as Human Anatomy, Physiology, Biochemistry, Community Medicine, among others. The course includes a compendium of pre-clinical and clinical subjects.</p>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The academic program of BHMS is divided into four parts. The first part is 1.5 years long, and the 2nd, 3rd and 4th parts are a year-long each. Adequate prominence is given to the theoretical part of learning along with hands-on practical sessions. While the crux of the syllabus is followed in most colleges/institutes/universities across the country, minor deviations from the regulated curriculum are observed in a few colleges/institutes/universities.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus of Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p id="base" class="mt-3 py-2 mb-0 text-start fs-4 ps-5" style="color: #FFF; background-color: #7A0202; font-weight: 500; cursor: pointer;">BHMS - First Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></p>
                    <table id="base_content" class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Organon of Medicine, Principles of Homoeopathic Philosophy and Psychology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physiology including Biochemistry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy, Histology, and Embryology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homeopathic Materia Medica</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homeopathic Pharmacy</td>
                        </tr>
                    </table>
                    <p id="base_2" class="mt-3 py-2 mb-0 text-start fs-4 ps-5" style="color: #FFF; background-color: #7A0202; font-weight: 500; cursor: pointer;">BHMS - Second Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></p>
                    <table id="base_content_2" class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pathology and Microbiology including Virology and Parasitology Bacteriology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Organon of Medicine and Principles of Homeopathic Philosophy</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Forensic Medicine and Toxicology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homoeopathic Materia Medica</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Surgery including ENT, Eye Dental and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Practice of Medicine and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Obstetrics and Gynecology Infant Care and Homeo Therapeutics</td>
                        </tr>
                    </table>
                    <p id="base_3" class="mt-3 py-2 mb-0 text-start fs-4 ps-5" style="color: #FFF; background-color: #7A0202; font-weight: 500; cursor: pointer;">BHMS - Third Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></p>
                    <table id="base_content_3" class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">The Practice of Medicine and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Obstetrics and Gynecology Infant Care and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Surgery including ENT, Ophthalmology, Dental and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Organon of Medicine</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homoeopathic Materia Medica</td>
                        </tr>
                    </table>
                    <p id="base_4" class="mt-3 py-2 mb-0 text-start fs-4 ps-5" style="color: #FFF; background-color: #7A0202; font-weight: 500; cursor: pointer;">BHMS - Fourth Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></p>
                    <table id="base_content_4" class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">The Practice of Medicine and Homeo Therapeutics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Organon of Medicine</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homoeopathic Materia Medica</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Repertory</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-100 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Community Medicine</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Specializations in Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ol class="d-flex">
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Homeopathic Pharmacy</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Homeopathic Pediatrics</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Homeopathic Psychiatry</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Homeopathic Skin Specialist</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Homeopathic Infertility Specialist</li>
                    </ol>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Post-Graduate Courses after Bachelor of Homeopathic Medicine and Surgery (BHMS)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Candidates can either work or opt for higher studies in homeopathy and the allied areas. Given below is a list of specializations in which post-graduation can be done after completing BHMS</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Materia Medica</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Clinical Research</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Organon of Medicine and Philosophy</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Human Genome</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Practice of Medicine</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Applied Psychology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Case Taking and Reperforation</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Medical Biochemistry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Psychiatry</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Health Sciences and Yoga Therapy</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Pediatrics</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">PGDM Holistic Health Care</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.D (Hom) Pharmacy</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">PGDM Acupuncture</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Epidemiology</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">PGDM Preventive and Promotive Health Care</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Medical Biochemistry</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">PGDM Diabetes Mellitus</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Medical Anatomy</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">PGDM Clinical Diabetology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Neuroscience</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">MHA (Master of Hospital Administration)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Genetics</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">MBA (Healthcare Management)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">M.Sc. Food and Nutrition</td>
                            <td class="fs-5 py-2 w-50 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">MPH (Master of Public Health)</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Job Profile and Average Salaries<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">Over the years, the efficacy of homeopathic medicines has grown manifold; mainly due to the on-going research in this field. This has also led to a surge in the career opportunities it offers to students. There are bright job prospects in this field in India as well as overseas as these days people are looking for medical care which does not have side-effects</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Job Type</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Job Description</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Average Annual Salary in INR(Freshers)</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Average Annual Salary in INR(Experienced)</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Homeopathic Doctor</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conducting medical tests, running diagnosis, treating patients, and prescribing medicines.</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">7-8 lakhs</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">10-50 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Public Health Specialist</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Analyzing and developing programs to enhance the health of people.</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">4 lakhs</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">5-15 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Private Practitioner</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Providing private services to their patients concerned with health, psychological issues, and other problems</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">8-10 lakhs</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">15-60 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharmacist</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Owns a pharmacy and interprets the doctor's prescription, and identifies therapeutic incompatibilities.</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1-1.5 lakhs</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">3-6 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Teacher/Lecturer</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Teach courses in their subject area, prepare, and deliver lectures and lead classroom discussions, assess students and grade them, arrange for outdoor medical camps.</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">2 lakhs</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">4 lakhs</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Employment Areas/Recruiters for BHMS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ol>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Clinics/Nursing Homes/Hospitals (Private/Government)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medical Colleges/Research Institutes/Training Institutes</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Homeopathic Medicine Stores/Pharmacies</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Dispensaries</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Consultancies</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Charitable Institutions/NGOs/Healthcare Community</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Life Science and Pharmaceutical Industries</li>
                    </ol>
                </div>
                <div id="bums-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">bums</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Bachelor of Unani Medicine & Surgery (B.U.M.S.) is an undergraduate medical degree in the field of Unani medicine and surgery. B.U.M.S. is a degree that is considered completed in 5.5 years which involves 4.5 years of main course classes and 1-year internship. B.U.M.S education and training in India is regulated by Central Council of Indian Medicine (CCIM), which is a statutory body under the Department of Ayurveda, Yoga & Naturopathy, Unani, Siddha, and Homeopathy (AYUSH). As per the official notification by CCIM, there are 1,706 seats for B.U.M.S. across the country. Aspiring candidates must fulfill the eligibility criteria of B.U.M.S. The admissions to the course are done through NEET.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">What is the B.U.M.S. full form?</h3>
                    <p class="mt-3 fs-5" style="color: #7A0202; font-weight: 500;">The full form of B.U.M.S. is Bachelor of Unani Medicine & Surgery. It is 5.5-years undergraduate degree course which includes application of Unani system and medical knowledge. BUMS (Unani) is different from BAMS (Ayurveda). Unani system of medicine has existed for a long time in this world and is still dominant.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Highlights<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Degree Name</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Bachelor of Unani Medicine and Surgery</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Abbreviation</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">B.U.M.S.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Degree Type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Undergraduate (regular)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Duration</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">5.5 years</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Discipline</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Unani Medical Science</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Internship Duration</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 year mandatory</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Fee</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 50,000 to Rs. 650,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Salary</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs.200,000 to Rs. 1,200,000 per annum</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Career Options</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Scientist, Consultant, Pharmacist, Therapist, Drug Inspector, Medical Assistant, Professor</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Advantages of B.U.M.S.<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A career in Unani medicine is based on ancient healing processes with herbal medications.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The practice of Unani Medicine is older than 6000 years. The Unani medicine science is based on the four components of the system. It includes fire, water, earth, and air. Unani is based on principles of four humors. It includes blood in the human body, phlegm, yellow bile, and black bile. Unani medicines are greatly effective in treatment of infertility, vitiligo, diabetes, kidney stone and numerous other disorders. A Bachelor of Unani Medicine and Surgery is an undergraduate programme which provides numerous career opportunities in the field of Unani medical science.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Graduates of B.U.M.S. can opt for numerous career options such as professor, therapist, Unani consultant, pharmacist and various other roles.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Type of B.U.M.S. Degree<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">B.U.M.S. is an undergraduate medical degree.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">B.U.M.S. Eligibility</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates must qualify the minimum eligibility criteria of B.U.M.S. to get admission in the course. The following table can be referred to know about the B.U.M.S. eligibility criteria.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Eligibility Criteria<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Particulars</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Details</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Age limit</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Minimum 17 years of age on December 31 of the application year.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Qualifying Exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates must have passed 10+2 or equivalent examination with Physics, Chemistry, Biology/Biotechnology and English as the core subjects.</p>
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates must have passed Class 10th with Urdu or Arabic or Persian language as a subject, or must have passed the test of Urdu of Class 10th.</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Qualifying Exam Marks</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">All General category candidates must have at least 50% marks in 10+2 or equivalent examination.</p>
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Reserved category candidates must have at least 40% marks.</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Qualifying Entrance Exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Candidates must have valid NEET score card</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The admissions to B.U.M.S. is done based on marks secured by the candidates in NEET, which is a national-level medical entrance exam. Candidates qualifying the NEET cutoff will be considered for admission in B.U.M.S. course. The entire B.U.M.S. admission process will be done through the counselling process for NEET aspirants.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates aspiring for admission in B.U.M.S. course must know about the exam pattern of NEET. The following table can be referred to understand NEET exam pattern: -</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">NEET Exam Pattern<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Particulars</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Details</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mode of Exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pen-paper based examination</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Medium of Exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">NEET is conducted in 11 languages- English, Hindi, Assamese, Bengali, Gujarati, Kannada, Marathi, Odia, Tamil, Telugu, and Urdu.</p>
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates are required to choose the language of exam while filling the application form.</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Duration</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">3 hours</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sections</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">There are three sections-
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Physics</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Chemistry</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Biology</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Number of Questions</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">No. of questions per section are-
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Physics- 45 Questions</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Chemistry- 45 Questions</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Biology- 90 Questions</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Total Number of Questions</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">180 multiple-choice questions</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Total Marks</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">720 marks</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Marking Scheme</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates are awarded 4 marks for each correct answer.</p>
                                <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">1 mark is deducted for each incorrect answer.</p>
                            </td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Course<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A B.U.M.S. (Bachelor of Unani Medicine and Surgery) is an undergraduate degree programme in the field of medical science with specialization in Unani methods of healing and treatment. There are various other undergraduate programmes similar to B.U.M.S. mentioned below.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">M.B.B.S. (Bachelor of Medicine and Bachelor of Surgery)</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">B.A.M.S. (Bachelor of Ayurvedic Medicine and Surgery)</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">B.H.M.S. (Bachelor of Homeopathic Medicine and Surgery)</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Specializations<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">There are not any specializations in B.U.M.S. programme. It is itself a specialized programme.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The syllabus of B.U.M.S. covers subjects that provide extensive knowledge of Unani to the students. Some of the major subjects included are Anatomy, Physiology, Pathology, etc. The B.U.M.S. Syllabus for the entire 4.5 years academic course (excluding internship) is mentioned below. Candidates can refer to the following table to know the detailed curriculum or syllabus of B.U.M.S.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BUMS Syllabus for 1st & 2nd Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Professional Year I</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Professional Year II</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Arabic and Mantiq wa Falsafa (Logic Philosophy and Astronomy)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pen-paper based examinationTareekh-e-tib (History of Medicine)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Kulliyat Umoore Tabiya (Basic Principles of Unani Medicine)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tahaffuzi wa Samaji Tib (Preventive and Community Medicine)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tashreeh Ul Badan (Anatomy)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ilmul Advia</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Munafeul Aaza (Physiology)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Mahiyatul Amraz (Pathology)</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BUMS Syllabus for 3rd & 4th Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 w-50 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Professional Year III</th>
                            <th class="fs-4 w-50 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Professional Year IV</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Communication skills</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Moalajat - I (General Medicine)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ilmul Saidla wa Murakkabat (Unani Pharmacy)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Moalajat - II</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tibbe Qanooni wa Ilmul Samoom (Medical Jurisprudence and Toxicology)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Amraze Niswan (Gynaecology)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sareeriyat wa Usoole Ilaj (Bedside clinic and principles of management)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ilmul Qabalat wa Naumalood (Obstetrics and Neonatology)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ilaj Bit Tadbeer (Regional Therapy)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ilmul Jarahat (Surgery)</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Amraz-e-Atfal (Paediatrics)</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ain, Uzn, Anaf, Halaq wa Asnan (Ophthalmology and Diseases of Ear, Nose and Throat)</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Scope of B.U.M.S.<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The scope of B.U.M.S. is not only limited to India but has its reach outside India also. B.U.M.S. degree holders can get involved in research work conducted by various organizations in India and abroad in the field of Unani. Candidates with the degree are qualified as Hakeems or Doctors and can-do private practice. There is always a chance to get into teaching, so such degree holders can also get jobs in the teaching field.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Career options after B.U.M.S.<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Some of the top job roles that a candidate can get after pursuing B.U.M.S. are-</p>
                    <ul class="row">
                        <div class="col-md-3">

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Scientist</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Consultant</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Lecturer</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Therapist</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Pharmacist</li>
                        </div>
                        <div class="col-md-3">
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Unani Distributor</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Drug Inspector</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Hakeem</li>

                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medical Assistant</li>
                        </div>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">B.U.M.S. Salary<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates can earn a starting salary of 20,000 to 25,000 per month. It means the average package that a fresher gets after B.U.M.S. is 2.4 lacs- 3 lacs. However, this package increases with the experience.</p>
                </div>
                <div id="bnys-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">bnys</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Merriam Webster defines Naturopathy as 'A system of treatment of disease that avoids drugs and surgery and emphasizes the use of natural agents such as air, water, and herbs.' Therefore, students of the BNYS course specialize in providing naturopathy treatment by enlisting themselves in regular medical practice through non-traditional methods.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility Criteria for BNYS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">For admissions into the BNYS course, students must ensure they satisfy the basic eligibility criteria. The BNYS course eligibility includes passing the 10+2 examinations with a minimum of 50%. Students must have had physics, chemistry, and biology as their subjects in 10+2. Students fulfilling the basic criteria also need to pass the entrance exam conducted by the respective institutions. The maximum age limit for appearing to BNYS is 25 years.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Degree</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bachelors</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Full Form</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bachelor of Naturopathy and Yogic Science</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Duration</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Course Duration of Bachelor of Naturopathy and Yogic Sciences [BNYS] is 5.5 Years.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Age</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Maximum of 25 years</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Minimum Percentage</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50% in 10+2</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Fees Incurred</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">INR 50,000- 2 LPA</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Salary Offered</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">INR 3-5 LPA [Source: PayScale]</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Employment Roles</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Naturopathy Doctor, Chiropractor, Physician, Lecturer, Research Assistant, Professor, Yoga Specialist, and Publication Officer.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Placement Opportunities</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ministry of AYUSH, Government Hospitals, Healthcare Clinics, Nursing Homes, National Institutes, and Research Centers.</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">How to Get Admission into BNYS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Applications for the BNYS course may be availed by going to the college website or directly visiting the admissions office of the concerned institution. Listed below are some of the details of the Bachelor of Naturopathy and Yogic science admission process in general:</p>
                    <div id="brilliant-accordian">
                        <h3 class="fs-4" style="font-weight: 600;">How to Apply?</h3>
                        <div>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">BNYS course details are available on the college website for the online method through which the students can begin their application process. For the students applying offline, they need to enquire in the official admission office near them. Aspirants of the BNYS course can fill out their application details either offline or online mode. While filling out their personal details, students need to provide scanned copies of the required documents for the same.</p>
                        </div>
                        <h3 class="fs-4" style="font-weight: 600;">Selection Process</h3>
                        <div>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The selection process for BNYS is conducted based on the candidate’s performance in the entrance examinations. To secure admission to the best college for BNYS, students must ensure a sound performance in the NEET and other relevant entrance exams. The admit card and other relevant details for the BNYS course is published on the college website beforehand. Candidates can view their entrance exam results by logging in to the college portal or receive it directly via email.</p>
                        </div>
                    </div>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Popular Entrance Exams for BNYS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">In order to secure admission into a reputable BNYS best college in India, students must ensure they pass the entrance examination process. Candidates must ensure timely preparation for the entrance process along all the lines of requirements.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Some of the entrance examinations conducted for the BNYS course selection process are listed below:</p>
                    <ol class="d-flex">
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">NEET</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">JNEE</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">SUET</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">CG BNYS</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">UP CPAT</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">EAMCET</li>
                    </ol>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">A Quick Glance at the BNYS Entrance Exams<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates wishing to apply for the entrance-based selection process should study the BNYS course details beforehand. This ensures the student to do a timely preparation along all the lines of requirements. BNYS colleges ensure they select the best candidates with the desired academic readiness and the required pragmatic skills for the course. Listed below are the BNYS entrance exam details in general:</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The mode of exam is online</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The maximum number of marks to be obtained is 200</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Objective type questions are asked</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">There is a total of 200 questions</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">The question paper is divided into three sections</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus and Subjects for BNYS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The best BNYS colleges in India focus not only on learning the concepts and theories of the course but also to provide adequate on-field training to meet professional requirements.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The students also must complete an internship of a one-year duration to display their understanding and skills acquired. Listed below are some of the subjects taught in the BNYS course:</p>
                    <ol>
                        <div class="d-flex">
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Biochemistry</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Human Microbiology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Basic Pharmacology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Human Anatomy</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Community Medicine</li>
                        </div>
                        <div class="d-flex mt-2">
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Hospital Management</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Pathology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Human Physiology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Gynecology and Obstetrics</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Yoga Therapy</li>
                        </div>
                        </ul>
                </div>
                <div id="bds-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">BDS</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After MBBS, one of the most desirable courses in the health sector is a Bachelor of Dental Surgery, commonly known as BDS. Candidates who wish to groom their careers in dental surgery can know all about BDS from this page. To have comprehensive knowledge and skills in Dental Surgical & Training, BDS is only an undergraduate approved and recognized degree in India. B.D.S. is an undergraduate course for five years duration, of which four years will be for theory, while one year will be for a rotatory internship. The curriculum of BDS is being regulated by the Dental Council of India (DCI). In order to get the admission to BDS course, it is mandatory for students to appear and qualify in the National Eligibility cum Entrance Test (NEET), for admission to a total of 26,949 BDS seats offered in 313 government, private, and deemed institutes of the nation. As no other exam will be considered for granting BDS admission, interested applicants can check the article for more information on, eligibility, admission procedure, exams, colleges, and other details below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS Highlights<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Course name</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Bachelor of Dental Surgery</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Abbreviation</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">BDS</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Degree Programme</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Level</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Undergraduate</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Field</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Health</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Fees</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 50,000 to Rs. 1,200,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Average Salary</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 400,000 to Rs. 600,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Career Opportunities</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dental Technician, Prosthodontist, Dental Hygienist, Dental Consultant, Dentist</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Advantages of BDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">BDS stands for Bachelor of Dental Surgery. It is an undergraduate level degree programme in the field of oral healthcare. It is focused on extraction of tooth, tooth fillings, scaling, and smile design through the procedure of tooth alignment which requires putting braces on an individual's upper and lower tooth surfaces for a duration of time. Several people go through extreme pain due to wisdom teeth; such people go to dental clinics for extraction of it. BDS graduates with required certification also perform anesthesia to calm the patient and avoid extreme pain while extraction of tooth. Graduates of Bachelor of Dental Surgery usually gets the opportunity to work in dental clinics and perform all such tasks. They may work full-time in a hospital or own their dental clinic. BDS graduates can opt for numerous careers such as dental technician, prosthodontist, dental hygienist, dental consultant, and numerous other roles.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Types of BDS (Bachelor of Dental Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">BDS (Bachelor of Dental Surgery) is an undergraduate course for five years duration. Under this degree duration, four years will be for theory and one year will be for a rotatory internship. Dental Council of India (DCI) regulates dental education in the country.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS (Bachelor of Dental Surgery) Eligibility<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates must fulfill the specified criteria in terms of nationality, age limit if any, qualifying exam, pass percentage, and more. In addition, they must also qualify NEET 2020. The eligibility criteria for BDS admissions as per NEET are given below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS Eligibility Criteria<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Parameters</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Eligibility Criteria</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nationality</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Indian Nationals</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Non-Resident Indians (NRIS)</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Overseas Citizen of India (OCI)</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Persons of Indian Origin (PIO)</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Foreign Nationals (for 15% quota All India Quota only). The norms for state admissions will be different.</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Qualifying Exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must pass a recognized Higher/Senior Secondary Examination or the Indian School Certificate Examination equivalent to 10+2 Higher/Senior Secondary Examination after a period of 12 years study</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">NIOS candidates are eligible for now subject to the matter subjudice in the court.</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Students from Foreign/International Boards are eligible if their qualified exam meets the equivalency determined by the Association of Indian Universities (AIU) as per regulations of the Dental Council of India and the concerned University.</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Subjects to be studied in the qualifying exam</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Physics, Chemistry, Biology/Biotechnology (including practical tests in these subjects)</li>
                                    AND
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Mathematics or any other elective subject with English as prescribed by the NCERT</li>
                                    <p class="fs-5 mb-1" style="color: #7A0202; font-weight: 500;"><b>Note:</b> Candidates who have studied Biology/Biotechnology as an additional subject can also apply to the judgment of the Supreme court where the matter is subjudice.</p>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Required Pass Percentage in </td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Unreserved candidates and OCI, NRI, foreign candidates must have secured at least 50% in their qualifying exam in Physics, Chemistry and Biology/ Biotechnology.</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">10+2 or equivalent</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates belonging to Scheduled Castes, Scheduled Tribes or Other Backward Classes (OBC)must have secured 40%</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">PwD candidates must have secured 45% in their qualifying exams.</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Age Limit</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must have completed 17 years at the time of admission or before December 31 of the year of admission.</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">The upper age limit criteria have been removed subject to the judgment pending in the Supreme Court.</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">NIOS candidates</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Candidates who have passed 10+2 from Open School or as private candidates are eligible subject to the ruling of the court as the matter is subjected.</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Percentile obtained in NEET UG</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates belonging from the general category must have to obtain a minimum of 50th percentile.</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">For SC/ST/OBC candidates, the minimum marks shall be at the 40th percentile.</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">In respect of candidates with locomotor disability of lower amendments, the minimum marks shall be at 45th percentile.”</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">State Admissions</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">
                                <ul>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">While the eligibility for NEET applies to all the BDS admissions, domicile, and residency regulations in addition to other eligibility criteria will be applicable as per the regulations of the respective states.</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Admissions will be based on the State Merit List announced by each state.</li>
                                </ul>
                            </td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS (Bachelor of Dental Surgery) Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Since in India, NEET is the single dental entrance examination, no exam is conducted for granting undergraduate dental admission in the country. So, the admission to BDS degree will be done only based on NEET 2020 scores. To pursue a BDS degree, aspirants are required to appear and qualify the National Eligibility Entrance Test. The admission process of the BDS degree comprises filling the application form of NEET, followed by admit card, conducting the exam, result, and counseling.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates are required to fill the NEET BDS application form by paying the requisite amount within the due dates. Successfully registered candidates will be issued the admit card for a BDS degree, that needs to be carried at the exam center for verification purposes.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After the conduction of the NEET BDS exam, authorities will release the results as per their schedule. The result of BDS will be released in online mode in the form of a scorecard. Aspirants can download the BDS result-cum-scorecard by logging in using the required credentials. Aspirants who will secure the BDS cutoff will only be considered qualified and eligible for the counselling process. Qualified candidates are required to participate in the counselling process by registering themselves for successful granting of BDS admission within the due dates.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS (Bachelor of Dental Surgery) Courses<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">As per the Dental Council of India, the BDS course shall be of four academic years with 240 teaching days in each academic year, plus a year paid rotating Internship in a recognized dental college. All candidates will be required to undergo one year paid rotating internship after passing the final BDS examination. The internship is compulsory and BDS Degree shall be granted after completion of one-year paid Internship and passing of BDS examination.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">All candidates pursuing their 5th year BDS Course must complete their theory in 4 (four) subjects with 160 Lecture hours within a period of 6 (six) months as given below:</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS subjects and lecture hours<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Subject</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Lecture Hours</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral & Maxillofacial Surgery</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">30</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative Dentistry & Endodontics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Prosthodontics and Crown & Bridge</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Public Health Dentistry</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">30</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Total</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">160</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS rotatory internship<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After passing the examination, all candidates shall be allowed to do a one-year mandatory rotating internship program in all the departments for the duration indicated against each department as given below: -</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS internships department and period of posting<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Department</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Period of Posting</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Medicine & Radiology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral & Maxillofacial Surgery</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 and a half Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Prosthodontics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 and a half Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Periodontics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative Dentisttal</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pedodontics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Pathology & Microbiology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">15 days</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Orthodontics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 Month</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Community Dentist/Rural Service</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">3 Months</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Elective</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">15 days</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Total</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">12 months</td>
                        </tr>
                    </table>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;"><b>Note:</b> Any student who does not clear the BDS Course in all the subjects within a period of 9 years, including a year mandatory rotatory paid internship from the date of admission shall be discharged from the course.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS (Bachelor of Dental Surgery) Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates can go through the below-mentioned syllabus of BDS degree, which an aspirant has to go through while completing the degree.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS Syllabus :-<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">First Year</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Second Year</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Third Year</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Fourth Year</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Human Anatomy including Embryology and Histology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Pathology and Microbiology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Orthodontics & Dentofacial Orthopedics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Human Physiology and Biochemistry, Nutrition and Dietetics</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General and Dental Pharmacology and Therapeutics</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Surgery</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Medicine & Radiology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dental Anatomy Embryology and Oral Histology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dental Materials</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Pathology and Oral Microbiology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatric & Preventive Dentistry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dental Materials</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Preclinical Conservative Dentistry</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative dentistry and Endodontics</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Periodontology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pre-clinical Prosthodontics and Crown & Bridge</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pre-clinical Prosthodontics and Crown & Bridge</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral & Maxillofacial Surgery</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral & Maxillofacial Surgery</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Pathology & Oral Microbiology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Medicine and Radiology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Prosthodontics and Crown & Bridge</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Orthodontics & Dentofacial Orthopedics</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative Dentistry and Endodontics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatric & Preventive Dentistry Periodontology</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative Dentistry and Endodontics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Prosthodontics and Crown & Bridge</td>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Public Health Dentistry</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">BDS (Bachelor of Dental Surgery) Salary<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The salary of dental graduates depends upon their caliber and experience. Aspirants can earn a handsome salary both in the private and government sector. The experience wise salary after completing the graduation is mentioned below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Year wise salary for BDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Experience (in years)</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Salary scale (Average)</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">0-6 years</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">3 to 4 lakh per annum</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">6-12 years</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">6 to 9 lakh per annum</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">12-20 years</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">10 to 12 lakh per annum</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Scope of BDS (Bachelor of Dental Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">In today's world, where oral health is one of the primary concerns for everyone, the scope of BDS in India and abroad is very high. People like to visit the dentist for their oral checkup in a month or two. The scope of Bachelor of Dental Surgery (BDS) in India is very vast and increasing at a rapid speed day by day. It depends on the respective aspirant's skills, knowledge, calibers, and the place they are practicing. The course of BDS is very career-oriented and serves society with its application. BDS graduates can easily earn a handsome salary by working in both private or government organizations. Some of the employment area after graduating from BDS are mentioned below</p>
                    <ol class="d-flex">
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Dental Clinics</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Government hospitals</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Dental Institutions</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Pharmaceutical Companies</li>
                        <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Dental Products Manufactures</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Private Practice</li>
                    </ol>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Careers opportunities after BDS (Bachelor of Dental Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A plethora of career choices is open for students after BDS. The most obvious choice would be to practice as a dentist. However, that has choices of where for whom and as what. An important point is that students must register with the Dental Council of India to be able to practice as a dentist. Some of the career options are mentioned below:</p>
                    <ul>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;"><b>Set up private practice:</b> A common option followed by many dentists who have passed and registered themselves with the Dental Council of India. This will require some amount of funds and a good location. It also will take some time before the dentists can establish themselves.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;"><b>Consultant:</b> In case setting up one's own practice is not appealing, working as a consultant with established hospitals is another option. Here, one would be like an employee who is required to take on the patients who visit the hospital for their dental problems.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;"><b>Teaching:</b> Generally, freshers are not taken in for teaching. The job requires experienced doctors who can answer queries and teach well. Mostly the doctors attached to the Govt hospitals also work as consulting professors to the students at the attached colleges. However, teaching is an option for dentists who have an inclination for it albeit after gaining some experience working as a dentist.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;"><b>Government Job:</b> Most Govt hospitals, organizations, PSUs require doctors including dentists. So, students can go in for these jobs for job security.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;"><b>Options Abroad:</b> To work abroad or practice as a dentist, one needs to check the regulations of the country and fulfill them to start work.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Further Study:</b> Another option would be to go in for a Masters in Dental Surgery. The specializations available allow the dentist to choose the area in which they would like to mark their career. They have a choice of 9 specializations to choose from while pursuing their masters as given below.</li>
                    </ul>
                    <ol>
                        <div class="d-flex">
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Oral Medicine, Diagnosis, and Radiology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Oral and Maxillofacial Surgery</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Oral Pathology and Microbiology</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Public Health Dentistry</li>
                        </div>
                        <div class="d-flex mt-3">
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Conservative Dentistry and Endodontics</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Orthodontics</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Prosthodontics</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Periodontal Surgery and Oral Implantology</li>
                            <li class="fs-5 me-5" style="color: #7A0202; font-weight: 500;">Pedodontics</li>
                        </div>
                    </ol>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">MDS is not just the only option that is open for students. Dentists can also pursue a management course like MHA (Masters in Hospital Administration) or MPH (Masters in Public Health). This will allow them to step into the management side of health organizations or hospital chains.</p>
                </div>
                <div id="mds-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">mDS</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Master of Dental Surgery is a postgraduate course for admission to 6377 MDS courses offered by 259 dental colleges of India. The admission to MDS courses and colleges are regulated by Dental Council of India (DCI). BDS graduates who wish to study development, anatomy and diseases of the teeth can opt for MDS for their post-graduation. M.D.S. course is a three years duration course, but candidates with a postgraduate diploma can complete their MDS degree within the two years of span. Through MDS aspirants can improve the skills of critical analysis, research, and advanced clinical skills.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">For admission to MDS course across the country, aspirants need to appear for the National Eligibility cum Entrance Test Masters of Dental Surgery (NEET MDS), which is conducted by the National Board of Examinations (NBE). However, separate entrance exams of AIIMS and JIPMER are conducted, as the institutes were established under Institute of National Importance (INIs) under Parliament Act.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Advantages of MDS (Masters of Dental Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">MDS is the highest academic degree in the field of Dentistry. After pursuing this degree one can become an expert in this field.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Going for an MDS makes an individual more focused. Not only that, it saves time as the candidate can focus entirely on the specialization subjects.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After completing an MDS degree one can also become a professor in a dental school or college.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Having a master's degree in dentistry opens several doors for jobs overseas.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MDS Eligibility<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">For admission to M.D.S. aspirants need to fulfil the eligibility conditions as prescribed by the NBE. Since, MDS is granted through NEET MDS exams, therefore, candidates can check some basic eligibility criteria of MDS below.</p>
                    <ul>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">He/she must be an Indian citizen. Overseas Citizens of India (OCI) and Persons with Indian Origin (PIOs) are also eligible to take the entrance test.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Aspirants need to complete their BDS degree which must be recognized by DCI</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">One should have a provisional or permanent registration certificate issued by DCI or State Dental Council (SDC) by March 31, of the academic year.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Candidates must possess the compulsory rotatory internship of a year which must be approved by DCI.</li>
                        <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">PG dental graduates should be of 21 years of age.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">It is mandatory to appear for the entrance exam and secure NEET MDS cutoff to pass the entrance examination.</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MDS Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Dental graduates who want to take admissions in MDS courses can pass any of the four entrance exams namely NEET MDS, AIIMS MDS, JIPMER MDS and PGIMER MDS. There is a tough competition for aspirants who want to study or research more about the development, anatomy and diseases of teeth or any oral hygiene. To participate in any of the entrance tests, one must fill the application forms till the last date. Only the registered candidates will be issued the admit card, which must be carried at the exam centre with other documents for verification. For admissions, one must secure the minimum qualifying percentile to pass the entrance exam. The cutoff percentile and scores will be released along with the result. Aspirants who will qualify the exam will be eligible for counselling process and admission procedure. Such shortlisted candidates will be required to get their documents verified at the time of reporting at the allotted colleges. The admission to MDS specializations will be done based on preferences chosen, rank secured in the exam, seat available, reservation criteria and other factors. The requisite amount of fees should be paid to reserve the seat in an allotted MDS college.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top MDS Exams<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The following are the MDS entrance exams conducted by respective authorities for admission to Masters of Dental Surgery. As mentioned above, aspirants need to qualify in these exams to take admission to MDS courses. Also, it is advised to be clear about the specializations they wish to take before applying for admissions.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">NEET MDS</h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The computer-based test conducted by NBE for eligible candidates. The regulatory authority conducts NEET MDS for admission to 6228 MDS courses for admission to 50% All India Quota (AIQ), 50% state quota, all seats deemed/central universities and ESIC. 50% AIQ seats will be reserved in government dental colleges, while remaining 50% seats will be reserved for state quota seats. NEET MDS is conducted once a year with 240 multiple choice questions for which only one response is correct. The duration of NEET MDS exam was 3 hours and the total marks will be 960. As per the exam pattern, 4 marks will be awarded for every correct response, while 1 mark will be the wrong answer.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">AIIMS MDS</h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">All India Institute of Medical Sciences (AIIMS), New Delhi conducts AIIMS MDS entrance exam for admission to 147 seats offered by seven institutes located at Delhi, Bhopal, Bhubaneswar, Jodhpur, Patna, Raipur and Rishikesh. AIIMS MDS is conducted twice a year in January and July session. The duration of the exam will be 3 hours with 200 objective type questions. The marking scheme has been mentioned below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">NEET MDS marking scheme<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Type of questions</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Marking scheme</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Negative marking</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Single best answer type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 mark for correct answer</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/3 for an incorrect answer</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Multiple true-false type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/5 mark for each alternative/statement</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/5 for each incorrect alternative/statement</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Match the following type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/4 mark for each response</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">- 1/4 for every wrong attempt</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sequential arrangement type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 mark for full correct sequence</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 mark for an incorrect sequence</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Multiple completion type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 mark for a correct option</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/4 will be deducted for wrong option</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Reason assertion type</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 for correct answer</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/4 mark for a wrong answer</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Extended matching items/questions</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1/2 mark for each scenario</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1 /2 for every incorrect number of scenarios</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">JIPMER MDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Jawaharlal Institute of Postgraduate Medical Education and Research (JIPMER), Puducherry conducts JIPMER MDS exam twice a year in the January and July session for admission to 2 seats. Candidates need to secure JIPMER MDS cutoff percentile to qualify the entrance examination. As per the exam pattern, JIPMER MDS will be held for one hour thirty minutes with 100 multiple choice questions. For every correct response, 4 marks will be awarded, while one mark will be deducted for an incorrect answer.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">PGIMER MDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Postgraduate Institute of Medical Education and Research (PGIMER), Chandigarh will conduct PGIMER MDS entrance exam for admission to 11 MDS seats offered in the campus. The exam will be held twice a year in the January and July session. It is important for candidates to secure PGIMER MDS cutoff as prescribed by the authority. The authority will conduct the exam in computer-based mode in one hour thirty minutes with 100 objective type questions. As per the marking schemes, the negative marks will be deducted.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MDS Specializations<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The course of M.D.S. includes both Applied Basic Sciences and subject of concerned specialty. The specialization of MDS courses is mentioned in the table below.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Sl. No.</th>
                            <th class="fs-4 text-center py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Specialties</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">1</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Prosthodontics and Crown & Bridge</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">2</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Periodontology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">3</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral and Maxillofacial Surgery</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">4</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Conservative Dentistry and Endodontics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">5</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Orthodontics and Dentofacial Orthopedics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">6</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral and Maxillofacial Pathology and Oral Microbiology</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">7</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Public Health Dentistry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">8</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatric Dentistry</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-center" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">9</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Oral Medicine and Radiology</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MDS syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The syllabus of MDS includes both Applied Basic Sciences and subjects of concerned specialty. The syllabus in Applied Basic Sciences varies according to the specialty, also aspirants need to acquire adequate knowledge in other subjects related to respective specialties.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus of MDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Prosthodontics and Crown & Bridge</p>
                            <div id="syllabusTabs-1">
                                <ul>
                                    <li><a href="#syllabusTabs-1">Part-I</a></li>
                                    <li><a href="#syllabusTabs-2">Part-II</a></li>
                                </ul>
                                <div id="syllabusTabs-1">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied anatomy, embryology, growth and development Genetics, Immunology, anthropology, Physiology, nutrition and Biochemistry, Pathology and Microbiology, virology, applied pharmacology, Research Methodology and biostatistics, Applied Dental anatomy and histology, Oral pathology & oral Microbiology, Adult, and geriatric psychology. Applied dental materials.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="syllabusTabs-2">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Removable Prosthodontics and Implant supported prosthesis (Implantology), Geriatric dentistry and Crania facial Prosthodontics</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Fixed Prosthodontics, occlusion, TMJ and esthetics.</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Periodontology</p>
                            <div id="Periodontology-2">
                                <ul>
                                    <li><a href="#Periodontology-3">Part-I</a></li>
                                    <li><a href="#Periodontology-4">Part-II</a></li>
                                </ul>
                                <div id="Periodontology-3">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy, Physiology, and Biochemistry, Pathology, Microbiology, Pharmacology, Research Methodology and Biostatistics.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Periodontology-4">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Normal Periodontal structure, Etiology and Pathogenesis of Periodontal diseases, epidemiology as related to Periodontics</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Periodontal diagnosis, therapy and Oral implantology</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Oral & Maxillofacial Surgery</p>
                            <div id="Oral-3">
                                <ul>
                                    <li><a href="#Oral-5">Part-I</a></li>
                                    <li><a href="#Oral-6">Part-II</a></li>
                                </ul>
                                <div id="Oral-5">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy, Physiology, & Biochemistry, Pathology, Microbiology, Pharmacology, Research Methodology and Biostatistics.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Oral-6">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Minor Oral Surgery and Trauma</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Maxillo-facial Surgery</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Conservative Dentistry and Endodontics</p>
                            <div id="Conservative-4">
                                <ul>
                                    <li><a href="#Conservative-7">Part-I</a></li>
                                    <li><a href="#Conservative-8">Part-II</a></li>
                                </ul>
                                <div id="Conservative-7">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy, Physiology, Pathology including Oral Microbiology, Pharmacology, Biostatistics and Research Methodology and Applied Dental Materials.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Conservative-8">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Conservative Dentistry</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Endodontics</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Orthodontics and Dentofacial Orthopedics</p>
                            <div id="Orthodontics-5">
                                <ul>
                                    <li><a href="#Orthodontics-9">Part-I</a></li>
                                    <li><a href="#Orthodontics-10">Part-II</a></li>
                                </ul>
                                <div id="Orthodontics-9">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied anatomy, Physiology, Dental Materials, Genetics, Pathology, Physical Anthropology, Applied Research methodology, Bio-Statistics and Applied Pharmacology.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Orthodontics-10">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Orthodontic history, Concepts of occlusion and esthetics, Child and Adult Psychology, Etiology and classification of malocclusion, Dentofacial Anomalies, Diagnostic procedures and treatment planning in Orthodontics, Practice management in Orthodontic</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Clinical Orthodontics</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500; font-size: 18px;">Oral and Maxillofacial Pathology and Oral Microbiology</p>
                            <div id="Maxillofacial-6">
                                <ul>
                                    <li><a href="#Maxillofacial-11">Part-I</a></li>
                                    <li><a href="#Maxillofacial-12">Part-II</a></li>
                                </ul>
                                <div id="Maxillofacial-11">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied anatomy, Physiology (General and oral), Cell Biology, General Histology, Biochemistry, General Pathology, General and Systemic Microbiology, Virology, Mycology, Basic Immunology, Oral Biology (oral and dental histology), Biostatistics and Research Methodology</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Maxillofacial-12">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Oral pathology, Oral Microbiology, and Immunology and Forensic Odontology</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Laboratory techniques and Diagnosis and Oral Oncology</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Public Health Dentistry</p>
                            <div id="jit-7">
                                <ul>
                                    <li><a href="#jit-13">Part-I</a></li>
                                    <li><a href="#jit-14">Part-II</a></li>
                                </ul>
                                <div id="jit-13">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy and Histology, Applied Physiology and Biochemistry, Applied Pathology, Microbiology, Oral Pathology, Physical and Social Anthropology, Applied Pharmacology and Research Methodology and Biostatistics.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="jit-14">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Public Health</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Dental Public Health</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Pediatric Dentistry</p>
                            <div id="Pediatric-8">
                                <ul>
                                    <li><a href="#Pediatric-15">Part-I</a></li>
                                    <li><a href="#Pediatric-16">Part-II</a></li>
                                </ul>
                                <div id="Pediatric-15">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy, Physiology, and Biochemistry, Pathology, Microbiology, Pharmacology, Research Methodology and Biostatistics Growth and Development and Dental plaque, Genetics.</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Pediatric-16">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Clinical Pedodontics</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Preventive and Community Dentistry as applied to pediatric dentistry</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <p class="text-start fs-5 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 500;">Oral Medicine & Radiology</p>
                            <div id="Medicine-9">
                                <ul>
                                    <li><a href="#Medicine-17">Part-I</a></li>
                                    <li><a href="#Medicine-18">Part-II</a></li>
                                </ul>
                                <div id="Medicine-17">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Applied Basic Sciences: Applied Anatomy, Physiology, and Biochemistry, Pathology, Microbiology, Pharmacology, Research Methodology and Biostatistics</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="Medicine-18">
                                    <div class="syllabusTabsAccordian">
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-I</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Oral and Maxillofacial Radiology</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-II</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Oral Medicine, therapeutics, and laboratory investigations</p>
                                        </div>
                                        <p class="text-start fs-5" style="font-weight: 500;">Paper-III</p>
                                        <div>
                                            <p class="text-start" style="color: #7A0202; font-weight: 500;">Descriptive and analyzing type question</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3" style="border: 2px solid #7A0202; background-color: #fff;">
                        <div class="col-md-6" style="border-right: 2px solid #7A0202;">
                            <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Scope of MDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The scope of MDS degree holders will be available in the arenas, which have been mentioned below.</p>
                            <ul>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Research</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Practice in private and government hospitals</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Analysis of dental surgery</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Medicine analysis</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Super Specialty after MDS</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Serve as a private practitioner</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Educationist in colleges/institutions</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Consultant</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Medical officer</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Careers Opportunities after MDS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The job opportunities available for MDS graduates have been mentioned below. One can earn a better income through the below available jobs.</p>
                            <ul>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Dental Surgeon</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Dental Assistant</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Dental Lab Technician</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Medical Representative</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Professors and Home Tutors</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Private Practitioner</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Forensics and Oral Pathologist</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Dental Hygienist</li>
                                <li class="fs-5 mb-2" style="color: #7A0202; font-weight: 500;">Sales Representative</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="md-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">mD</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Doctor of Medicine, commonly known as MD, is a postgraduate degree where graduates study medicine in detail. It is a two-year course that trains medical graduates in the study, prevention, diagnosis, and the treatment of adult diseases. Someone who holds an MBBS degree can pursue MD degree to obtain training on a specialization of choice. Some of the specializations include pediatrics, gynecology, obstetrics, ophthalmology, and dentistry. Graduates should know that the admission to MD course in many of the colleges is granted through the National Eligibility Cum Entrance Test PG, commonly known as NEET PG. On the other hand, colleges that do not come under the ambit of the exam have their own admission criteria. As per the Medical Council of India, there are a total of 220 medical colleges in India (both government and private) that offer around 17950 seats for MD course.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Advantages of MD<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">There are several advantages when it comes to pursuing a degree in Doctor of Medicine. Some of them are mentioned below:</p>
                    <ol>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Better quality education- This applies to a postgraduate or specialization degree in any field. When an individual goes for a higher degree, it helps him or her in acquiring a better quality of education. Not only that one also gets to know about several things in depth.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">International opportunities- In the field of medical sciences and healthcare there is a shortage of specialized professionals in several countries. Therefore, by pursuing a Doctor of Medicine degree one also has an option of working abroad.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Broader Scope- Once an individual completes Doctor of Medicine, he or she gets a much broader scope or opportunities. By pursuing this degree, the candidate will be offered better job opportunities with better pay packages.</li>
                    </ol>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Types of MD (Doctor of Medicine)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Doctor of Medicine i.e., MD is a postgraduate degree, which can be opted after completing MBBS.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD (Doctor of Medicine) Eligibility<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">To pursue MD, aspirants must fulfill the eligibility criteria set by the authority. The eligibility criteria include a mix of educational qualifications, registration, internship requirement, etc. It should be noted that aspirants who seek admission through NEET PG must fulfill NEET PG eligibility criteria to qualify. On the other hand, those who seek admission through AIIMS, JIPMER or any other institutes where NEET PG scores are not applicable can also check the eligibility below.</p>
                    <h3 class="fs-4 mt-3 mb-0 py-2 ps-2" style="color: #fff; background-color: #7A0202; font-weight: 600;">MD Eligibility criteria<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <div id="Mdtab">
                        <ul>
                            <li><a href="#Mdtab-1">NEET PG</a></li>
                            <li><a href="#Mdtab-2">AIIMS PG</a></li>
                            <li><a href="#Mdtab-3">JIPMER</a></li>
                            <li><a href="#Mdtab-4">PGIMERPGIMER</a></li>
                        </ul>
                        <div id="Mdtab-1">
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Aspirants must hold an MBBS degree or provisional MBBS pass certificate as recommended under the Indian Medical Council Act 1956.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must hold a permanent or provisional registration certificate issued by MCI or State Medical Council showing MBBS qualification.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Graduates also need to have completed one year of internship or must complete it on or before March 31 in the admission year.</li>
                            </ul>
                        </div>
                        <div id="Mdtab-2">
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medical graduates must have an MBBS degree for enrolling in the MD course. The degree must be recognized by the Medical Council of India (MCI)/Dental Council of India (DCI)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Aspirants must complete their mandatory 12 months rotatory internship.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Medical graduates must secure a minimum of 50% marks in aggregate if belonging to SC/ST - PwBD category, 55% if OBC - PWBD category in all of their MBBS/BDS professional examinations</li>
                            </ul>
                        </div>
                        <div id="Mdtab-3">
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Aspirant must have an MBBS Degree or any other equivalent degree from the MCI or State Medical Council (SMC)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must have completed/completed their 12 months rotatory internship.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The minimum qualifying marks for General (UR)/Sponsored/Foreign Nationals (FN)/Other Backward Classes (OBC)/ Economic weaker Section (EWS) is 55% and for Scheduled Castes (SC)/Scheduled Tribe (ST) it is 50%</li>
                            </ul>
                        </div>
                        <div id="Mdtab-4">
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates need to have a valid MBBS degree from a University/Institute recognized by the Medical Council of India (MCI).</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Aspirants also must have completed a one-year rotatory internship.</li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD (Doctor of Medicine) Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The admission in MD to most of the colleges is granted based on NEET PG scores along with counselling sessions. However, other institutes/universities such as AIIMS, JIPMER & PGIMER conduct their own entrance exam along with group discussion/personal interview. Every institute conducts the exam in different patterns. The name of the major entrance exams for MD has been mentioned below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top MD (Doctor of Medicine) Exams<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Listed below are the major entrance exams on the grounds of which admission to MD is granted through various medical colleges. It is to be noted that the admission procedure of all these entrance examinations is different.</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">NEET PG Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">PGIMER Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">JIPMER PG Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">CMC Vellore PG Medical Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">COMEDK PGET PG Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">MU OET PG Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">AIIMS PG Medical Entrance Exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">AIPGMEE</li>
                    </ul>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Listed below are division MD seats that are filled after the declaration of NEET PG result.</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">50% All India quota seats (all states except Jammu & Kashmir)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">State quota seats. (Including Jammu & Kashmir)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">DNB Broad specialty courses</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Armed Forces Medical Services Institutions</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">All Private Medical Colleges, Institutions & Universities/Deemed Universities</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top MD Courses<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Doctor of medicine does not have any further division of course since it is a course itself. However, there are several specializations in this degree which are mentioned below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD (Doctor of Medicine) Specializations<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">All the specialties in MD (Doctor of Medicine) have been listed in the table below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD Specializations<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Aerospace Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Marine Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Radiotherapy</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Medical Genetics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Respiratory Medicine</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anesthesiology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Microbiology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Sports Medicine</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biochemistry</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nuclear medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Immunohematology and Blood transfusion</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biophysics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatrics</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Infectious Diseases</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Community medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Palliative Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Tropical Medicine</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Dermatology, Venereology & Leprosy</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pathology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Hospital Administration</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Emergency Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharmacology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Radio diagnosis</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Family Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Psychiatry</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Health Administration</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Forensic Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physical Medicine & Rehabilitation</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Geriatrics</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Medicine</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physiology</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pulmonary medicine</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD (Doctor of Medicine) Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">It is to be noted that the syllabus for MD varies from institution to institution, as well as from the specialization. However, candidates can refer to the syllabus of major specialties in MD set by Medical Council of India (MCI) below.</p>
                    <div id="MdtabTwo">
                        <ul>
                            <li><a href="#MdtabTwo-1">MD in Aerospace Medicine</a></li>
                            <li><a href="#MdtabTwo-2">MD in Anatomy</a></li>
                            <li><a href="#MdtabTwo-3">MD in Anesthesia</a></li>
                            <li><a href="#MdtabTwo-4">MD in Biochemistry</a></li>
                            <li><a href="#MdtabTwo-5">MD in Community Medicine</a></li>
                            <li><a href="#MdtabTwo-6">MD in Dermatology, Venereology & Leprosy</a></li>
                        </ul>
                        <div id="MdtabTwo-1">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The motive of training the students for MD in Aerospace medicine is to produce a postgraduate student who after undergoing the required training can deal with the requirements of the community and should be competent to handle all. The student should also acquire skills in teaching medical/para-medical students in the subject that the student has received his/her training. The student should be aware of his/her limitations.</p>
                        </div>
                        <div id="MdtabTwo-2">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Students should also acquire skills in teaching anatomy to medical and para-medical students and be able to integrate the teaching of Anatomy with other relevant subjects while being aware of her/his limitations. Students should also acquire skills in teaching anatomy to medical and para-medical students and be able to integrate the teaching of Anatomy with other relevant subjects while being aware of her/his limitations. </p>
                        </div>
                        <div id="MdtabTwo-3">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Students with training in anesthesiology should be able to recognize the health needs of the community. He or she should be competent to handle effectively medical problems and should be aware of the recent advances pertaining to his/her specialty. She/he should be a highly competent anesthesiologist with a broad range of skills that will enable him/her to practice anesthesiology independently. Students should also acquire basic skills in teaching medical/para-medical students. They are also expected to know the principles of research methodology and modes of the consulting library. They should attend conferences, workshops, and CMEs regularly to upgrade his/her knowledge. </p>
                        </div>
                        <div id="MdtabTwo-4">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The student who has obtained an MD degree in Biochemistry should be well-versed in basic concepts and recent advances in the subject and should have acquired skills and expertise in various laboratory techniques applicable to metabolic and molecular aspects of medicine and in research methodology. Training during the course should equip the student with skills to become an effective teacher, able to plan and implement teaching programs for students in medical and allied health science courses, set up/manage a diagnostic laboratory, generate, evaluate, and interpret diagnostic laboratory data, interact with clinicians to contribute to more effective patient care and carry out a research project and publish its results.</p>
                        </div>
                        <div id="MdtabTwo-5">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Community Medicine is an academic subject, a branch of medicine which deals with the promotion of health and prevention of diseases, involving people’s participation, utilizing professional management skills. The Community Medicine specialist will inculcate a holistic view of health and medical interventions primarily focused on Community Health/Population Health. Thus, he/she should be equipped with the knowledge, skills, competencies in primary, secondary & tertiary care, control and prevention of outbreaks/epidemics, community diagnosis, health needs assessment, epidemiological assessment, research and planning evidence-based health policies and programs.</p>
                        </div>
                        <div id="MdtabTwo-6">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Students having undergone the required training should be able to recognize the health needs of the community, should be competent to handle effectively the medical problems and aware of recent advances pertaining to the discipline. Students should acquire basic skills in teaching medical/para-medical students. The student should be able to counsel patients and relatives in infectious diseases like HIV/AIDS, STDs, cutaneous tuberculosis, leprosy, and any event of serious illness or death. </p>
                        </div>
                    </div>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MD (Doctor of Medicine) Salary in India<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The salary in MD depends on the experience of the graduate, the hospital/institution as well as the location. The more you work in the field and gain experience the more you will get paid for it. However, if we talk about the starting salary in MD for freshers, then it is somewhere between INR 25,000 to 30,000. Graduates with an experience of a year two, can earn up to INR 40,000 to 45,000. And of course, as the experience grows, the salary can go up to INR 70,000.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Level of Experience</th>
                            <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Estimated Salary in INR</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Freshers</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Between 25,000 to 30,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Graduates with an experience of a year or two</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Between 40,000 TO 45,000</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Graduates with more than two years of experience</td>
                            <td class="fs-5 py-2 ps-2 text-start" style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Up to 70,000</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Scope of MD (Doctor of Medicine)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">After completing an MD degree, graduates can not only call themselves an MBBS/MD, however, they can also opt for some amazing career prospects. It is indeed true that an MD has better career prospects in the long run. Few big career opportunities that an MD graduate can opt for after completing the degree are mentioned below.</p>
                    <div id="MdtabThree">
                        <ul>
                            <li><a href="#MdtabThree-1">Government Jobs</a></li>
                            <li><a href="#MdtabThree-2">Clinical set up</a></li>
                            <li><a href="#MdtabThree-3">Private job</a></li>
                            <li><a href="#MdtabThree-4">Non-Governmental Organization (NGO) </a></li>
                            <li><a href="#MdtabThree-5">Further studies</a></li>
                        </ul>
                        <div id="MdtabThree-1">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">It is not easy but not impossible either. After completing the course, candidates can apply for MD jobs in the government sector. These government jobs will pay a hefty salary and will come along with many additional benefits. Candidates would be pleased to know that a lot of doctor recruitment exams are conducted by UPSC where MD qualified doctors can try their luck</p>
                        </div>
                        <div id="MdtabThree-2">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">MD graduates also have an option to set up their own clinic. Having set up a clinic, candidates can have their own rules made on a convenience basis. The beginning might not be great but if you cope through that then undoubtedly your future is safe and secure</p>
                        </div>
                        <div id="MdtabThree-3">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Because of the ever-increasing demand and shortage of medical practitioners, there are many MD jobs in the private sector which are always in the hiring process for MD specialized doctors.</p>
                        </div>
                        <div id="MdtabThree-4">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">If you believe in serving the poor and needy then NGOs are the best options for you. Also, you must note that not all jobs in NGOs are unpaid as some will pay u well. If you think you got the nerve for it then go hit the nail</p>
                        </div>
                        <div id="MdtabThree-5">
                            <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">This is never an option for an MD degree holder, it is always a choice. Having said that, it does not at all mean that this is not a good option. It is great if you decide to study further and add more feathers to your cap. However, candidates must keep in mind that their super-specialty option will depend upon the specialization that they opted for while pursuing MD.</p>
                        </div>
                    </div>
                </div>
                <div id="ms-content" class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">mS</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Master of Surgery commonly known as MS is a three-year postgraduate programme designed for aspirants to have comprehensive knowledge and skills in surgical training. Candidates pursuing an MS degree will go through the high-quality health care details and the advancement in the cause of science and medical fields through having deeper research & training. The course Master of surgery provides all the necessary and scientific knowledge to become a surgeon in their respective area of specialization. The study of MS degree comprises the learning about the common diseases along with the study and method to diagnose it with proper treatment.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Advantages of MS (Master of Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Some of the advantages of pursuing a master of surgery are:</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">One can acquire some excellent ward management as well as postoperative management skills</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Being a surgeon, the other branches of specialization give an individual some extra respect as it is considered as one of the most difficult master's degrees.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">As a surgeon one can operate on several patients with a wide variety of surgeries. Therefore, the field is so vast that one must go for a master's degree.</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Not only that, a master of surgery can help in easy placements in the semi urban or urban areas with a better pay package.</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Types of MS (Master of Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">MS (Master of Surgery) is a postgraduate degree and it is mandatory for students to complete their MBBS degree before proceeding for their MS degree studies. Medical Council of India (MCI) regulates post graduate medical education in the country. The regulations postulated by MCI are referred to as “The Postgraduate Medical Education Regulations 2000.”</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MCI Regulations for MS Education<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Duration-</b> Post graduate medical education degree courses, like Master of Surgery (MS), will have a duration of three years</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Curriculum-</b> The authorities have decided upon a competency-based MS academic curriculum</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Learning-</b> There will be self-directed and autonomous learning</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Assessments-</b> A necessary ingredient in the PG program is formative and summative assessment</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Approach-</b> To achieve systemic exposure to different subspecialties of a discipline a modular approach is recommended</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Participation-</b> To learn the needs of a community active participation in community-based activities is sought</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Major components of MS curriculum:<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Theoretical knowledge</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Practical and clinical skills</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Thesis skills</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Attitudes including communication skills</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Training in research methodology</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery (MS) Eligibility<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">NEET PG exam is conducted by National Board of Examinations (NBE) and is the basis of admission to the MS degree course among all medical colleges in India. There are some exceptional colleges which are established by an act of parliament like JIPMER and AIIMS. These colleges have their own procedure of examination and admissions. To pursue MS courses in the medical college's candidates, have to fulfil certain NEET PG eligibility criteria which includes age limit, academic qualification and internship requirements.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility criteria of NEET PG for Master of Surgery course<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Degree-</b> Candidates must possess MBBS degree or provisional MBBS pass certificate</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Registration certificate-</b> Aspirants must obtain provisional or permanent registration certificate issued by MCI or State Medical Council (SMC)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Internship-</b> Candidates, must complete one-year rotatory internship and get the completion certificate of the same issued by March 31 of the academic year</li>
                    </ul>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Institutes like AIIMS, JIPMER and PGIMER will conduct their own individual exams and consequently may have their own eligibility criteria. Please note that the broad criteria may remain the same, like an applicant needs to be an MBBS degree holder, but there may be some minor points that the candidate needs to be aware of.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery Admissions<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Admissions to the postgraduate course of MS is done based on NEET PG examination. Every year around 1.5 lakh candidates register for NEET PG out of which in the year 2019, a total of 79,633 candidates qualified the same and a significant number of them opted for MS. It must also be noted that institutes like AIIMS, JIPMER PG and PGIMER are not covered by NEET PG as they conduct their own exams. There are more than 200 medical colleges in the nation that offer MS courses and the total seat intake of these colleges is 10826. NEET PG is conducted nationwide by the National Board of Education (NBE) and is the common exam for admission to both MS and MD courses. It is at the time of counselling that the candidates must choose whether they wish to opt for MD or MS. The allotment of seats will be based on merit rank of each candidate and score.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MS seats to be filled based on NEET PG<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">50% All India quota seats (all except erstwhile state of Jammu & Kashmir)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">State quota seats. (Including Jammu & Kashmir)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">All Private Medical Colleges, Institutions & Universities/Deemed Universities</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Armed Forces Medical Services Institutions</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">DNB Broad specialty courses</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Qualifying Percentile for NEET PG<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The qualifying percentile, commonly known as cutoff, is the minimum percentile that a candidate is required to score in the examination to qualify. This means that if any candidate scores below the minimum qualifying percentile, s/he will not be permitted to participate in the admission processes. It must be noted that NEET PG cutoff is category specific, thus, candidates are required to refer to the qualifying percentile mentioned in the column of their category. Another important point is that candidates need to keep in mind is that the qualifying percentile reflected in the table is not the same as raw score and that it is only a reflection of a candidate's performance in comparison to their scores.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Qualifying Percentile for NEET PG<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Category</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Qualifying Percentile</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">50th Percentile</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">OBC, SC, and ST</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">40th Percentile</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">UR-PwD</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">45th Percentile45th Percentile</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Top MS (Master of Surgery) Exams<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">NEET PG</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">AIIMS PG</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">PGIMER</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">JIPMER PG</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">NIMHANS PG exam</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Sree Chitra Tirunal Institute for Medical Sciences and Technology PG entrance exam</li>
                    </ul>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Master of Surgery (MS) - Course, Master of surgery itself is a course. However, there are several specializations available in the degree which are mentioned in the article below.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery (MS) Specializations<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The specializations and course that are available and can be chosen by MS aspirants while completing their postgraduate degree are:</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">ENT (Ears, nose, and throat)</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Obstetrics & Gynecology</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Orthopedics</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">General Surgery</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Ophthalmology</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Otorhinolaryngology</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Traumatology & Surgery</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery (MS) curriculum includes<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Discussion on clinical cases</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Various seminars, journal clubs and patient care services are organized</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Provided with hands-on experience of assisting and performing supervised surgeries</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Clinical training in operation rooms and cadaveric dissection lab for improving the clinical skills in the field of otorhinolaryngology.</li>
                    </ul>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Candidates can go through the below mentioned syllabus of MS degree, which an aspirant has to go through while completing the postgraduate degree.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <div class="d-flex ms-Syllabus justify-content-center align-items-start mt-3">
                        <button type="button" class="btn shadow px-3 py-2 fs-5 me-2 ent-btn">ENT and General Surgery</button>
                        <button type="button" class="btn shadow px-3 py-2 fs-5 me-2 Gynecology-btn">Syllabus for Obstetrics & Gynecology and Ophthalmology</button>
                        <button type="button" class="btn shadow px-3 py-2 fs-5 Orthopedics-btn">Syllabus of Orthopedics</button>
                    </div>
                    <div>
                        <div class="mt-3 ent-content">
                            <table class="w-100" style="border: 2px solid #7A0202;">
                                <tr>
                                    <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Level of Experience</th>
                                    <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Estimated Salary in INR</th>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">ENT</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">General Surgery</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Embryology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Plastic & Reconstructive surgery</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Disorders of salivary glands</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physiology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharynx, larynx, and neck</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Radiology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Thyroid</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharmacology of drugs commonly used in ENT</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Parathyroid and adrenal glands</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biochemistry</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Breast</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Other applied basic sciences like Allergy and Immunity related to ENT</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Thorax</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Otology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Cardiac Surgery</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Neuro-otology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Arterial disorders</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Audiology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Venous disorders</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Vestibulometry</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Lymphoedema</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nose</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Esophagus</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Paranasal Sinuses</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Stomach and duodenum</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Throat</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Liver</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nasopharynx</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Spleen</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Esophagus</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Gallbladder and bile ducts</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Head & Neck</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatric Surgery</td>
                                </tr>
                            </table>
                        </div>
                        <div class="mt-3 Gynecology-content">
                            <table class="w-100" style="border: 2px solid #7A0202;">
                                <tr>
                                    <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Level of Experience</th>
                                    <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Estimated Salary in INR</th>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Obstetrics & Gynecology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ophthalmology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy & Physiology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Anatomy</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Medical Genetics</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Developmental Anatomy of Eye</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Antenatal</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Physiology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Intrapartum</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Biochemistry</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Postpartum</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pharmacology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Newborn</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pathology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Gynecology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Microbiology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Operative Gynecology</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Applied optics</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Family Welfare and Demography</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Ophthalmology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Essentials Diagnostic skills</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Operating theatre</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">-</td>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Research skills</td>
                                </tr>
                            </table>
                        </div>
                        <div class="mt-3 Orthopedics-content">
                            <table class="w-100" style="border: 2px solid #7A0202;">
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Orthopedics & Gynecology</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Metabolic Bone Diseases</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Diseases of Muscles Anatomy of Eye</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Trauma</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Fractures</td>
                                </tr>
                                <tr>
                                    <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Arthrodesis</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Master of Surgery - Roles and Salary offered<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Aspirants after completing their postgraduate can bag lots of job roles with handsome salary. Candidates can go through the various roles which they can opt for after completing the MS degree. In respect of money, MS graduates easily earn more than a medical graduate as a major surgery costs higher money and dedication than an average salary of a physician. There are many hospitals across our country, where job opportunities are vast for the MS graduates.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Job roles and Salary after MS<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Job profile</th>
                            <th class="fs-4 text-start ps-2 py-3" style="border: 2px solid #7A0202; font-weight: 600; text-decoration: none; color: #7A0202;">Average salary offered (annually)</th>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Lab technician</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 4- 5 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Ophthalmologist</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 5 - 7 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Neonatal Surgeon</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 8 - 14 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Vascular Surgeon</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 7 - 12 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Plastic Surgeon</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs 10 - 15 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Researcher</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 4 - 6 lakhs</td>
                        </tr>
                        <tr>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Pediatric surgeon</td>
                            <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Rs. 7 - 13 lakhs</td>
                        </tr>
                    </table>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Scope of MS (Master of Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">In today's world, where health is the primary concern for everyone, the scope of MS in India and abroad is very high. People now are more approaching the doctors who are specialists in it. The scope of Master of Surgery (MS) in India is very wide and variable. It depends on the respective aspirants’ skills, knowledge, calibers, and the place they are practicing. The course of MS is very career oriented and serves the society with its application. MS is a degree, as after completing this, candidates not only are benefited with money but also with the value and respect in the societies. Working as a surgeon may be tough & challenging but it is of gratification at the same time. Careers in surgery are always rewarding as surgeons use to serve the health of the nation.</p>
                    <h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Careers opportunities after MS (Master of Surgery)<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">It is an interesting fact about MS courses that candidates pursuing the same are exposed to a lot of exciting and new opportunities which includes a better package and higher security. There has not been much increase in specialty and super-specialty hospitals far and near in recent years and this is going to remain a trend for quite some time. This in other ways means that there will be ever increasing demands for MS specialists in the medicine field. Some careers options for MS degree holders are mentioned-below:</p>
                    <ul>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Medical clinic -</b> The leisure of having a medical clinic privately owned by a doctor is not something that everybody can afford to set up. It benefits a medical practitioner in various ways like having private ownership over the medical clinic, setting visiting hours and fees on a convenience basis, location of the clinic can be any and much more. One of the much more important things required to pursue this career is a clear conscience. It is very important that a medical practitioner remains ethical and does not resort to unethical ways of earning</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Government job -</b> There is a huge demand for doctors in railways, public sector, and other government initiatives, like NRHM. This is also sure to provide the practitioners with job satisfaction and high security</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Private jobs -</b> India has several hospitals which are highly rated in India as well as internationally acclaimed. Some of these are Fortis, Medanta, Apollo Hospitals. It is not unknown that even the communities abroad are looking up to India in praise of its potential as a medical destination. The private sector is booming and this in turn means that there is and will be a high demand of doctors which includes those who pursued MS</li>
                        <li class="fs-5" style="color: #7A0202; font-weight: 500;"><b>Continue studies -</b> Candidates also have an option to keep continuing with their higher studies and pursue super specialty or Magister Chirurgiae. The course duration is three years, with degree holders frequently lapped up by super-specialty hospitals. It must be noted that doctors who hold this degree are the best paid in this profession.</li>
                    </ul>
                </div>
            </div>
        </div>
        </div>
        @include('components.img-slider')
    </section>

    <script>
        $(document).ready(function() {
            $('#medical-section a').on('click', function() {
                $(this).css({
                    'background-color': '#7A0202',
                    'color': '#F6A12C'
                });

                $(this).siblings().css({
                    'background-color': '#F6A12C',
                    'color': '#7A0202'
                });
            });

            $('#mbbs-content').siblings().hide();

            $('#mbbs').click(function() {
                $('#mbbs-content').siblings().hide();
                $('#mbbs-content').fadeIn();
            });

            $('#bams').click(function() {
                $('#bams-content').siblings().hide();
                $('#bams-content').fadeIn();
            });
            $('#bhms').click(function() {
                $('#bhms-content').siblings().hide();
                $('#bhms-content').fadeIn();
            });
            $('#bums').click(function() {
                $('#bums-content').siblings().hide();
                $('#bums-content').fadeIn();
            });
            $('#bnys').click(function() {
                $('#bnys-content').siblings().hide();
                $('#bnys-content').fadeIn();
            });
            $('#bds').click(function() {
                $('#bds-content').siblings().hide();
                $('#bds-content').fadeIn();
            });
            $('#mds').click(function() {
                $('#mds-content').siblings().hide();
                $('#mds-content').fadeIn();
            });
            $('#md').click(function() {
                $('#md-content').siblings().hide();
                $('#md-content').fadeIn();
            });
            $('#ms').click(function() {
                $('#ms-content').siblings().hide();
                $('#ms-content').fadeIn();
            });

            $('#base_content').hide();
            $('#base_content_2').hide();
            $('#base_content_3').hide();
            $('#base_content_4').hide();
            $('#base').on('click', function() {
                $('#base_content').fadeToggle(1000);
            });
            $('#base_2').on('click', function() {
                $('#base_content_2').fadeToggle(1000);
            });
            $('#base_3').on('click', function() {
                $('#base_content_3').fadeToggle(1000);
            });
            $('#base_4').on('click', function() {
                $('#base_content_4').fadeToggle(1000);
            });

            $('#brilliant-accordian').accordion({
                collapsible: true
            });

            $('#syllabusTabs-1').tabs({
                collapsible: true,
                active: false
            });
            $('#Periodontology-2').tabs({
                collapsible: true,
                active: false
            });
            $('#Oral-3').tabs({
                collapsible: true,
                active: false
            });
            $('#Conservative-4').tabs({
                collapsible: true,
                active: false
            });
            $('#Orthodontics-5').tabs({
                collapsible: true,
                active: false
            });
            $('#Maxillofacial-6').tabs({
                collapsible: true,
                active: false
            });
            $('#jit-7').tabs({
                collapsible: true,
                active: false
            });
            $('#Pediatric-8').tabs({
                collapsible: true,
                active: false
            });
            $('#Medicine-9').tabs({
                collapsible: true,
                active: false
            });


            $('.syllabusTabsAccordian').accordion({
                collapsible: true
            });

            $('#Mdtab').tabs({
                collapsible: true
            });
            $('#MdtabTwo').tabs({
                collapsible: true
            });
            $('#MdtabThree').tabs({
                collapsible: true
            });

            $('.ms-Syllabus button').css({
                'background-color': '#F6A12C',
                'color': '#7A0202',
                'font-weight': '600'
            });

            $('.ms-Syllabus button').first().css({
                'background-color': '#7A0202',
                'color': '#F6A12C',
                'font-weight': '600'
            });

            $('.ms-Syllabus button').on('click', function() {
                $(this).css({
                    'background-color': '#7A0202',
                    'color': '#F6A12C',
                });

                $(this).siblings().css({
                    'background-color': '#F6A12C',
                    'color': '#7A0202'
                });
            });

            $('.ent-content').siblings().hide();
            $('.ent-btn').click(function() {
                $('.ent-content').siblings().hide();
                $('.ent-content').slideDown().fadeIn();
            });

            $('.Gynecology-btn').click(function() {
                $('.Gynecology-content').siblings().hide();
                $('.Gynecology-content').slideDown().fadeIn();
            });

            $('.Orthopedics-btn').click(function() {
                $('.Orthopedics-content').siblings().hide();
                $('.Orthopedics-content').slideDown().fadeIn();
            });
        });
    </script>

</body>

</html>
@include ('footer')