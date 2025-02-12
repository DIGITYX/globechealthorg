@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #about-us-page .top-section {
            background-color: #F6A12C;
        }

        #about-us-page .top-section h1 {
            font-size: 60px;
        }

        #about-us-page .about-us-body-image {
            height: 580px;
            border-radius: 5%;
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

        .ui-tabs .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            background-color: #7A0202;
            color: #F6A12C;
        }

        .ui-tabs .ui-tabs-nav li a {
            background-color: #F6A12C;
            color: #7A0202;
        }
    </style>
</head>

<body>
    <section id="about-us-page">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">engineering from india</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div id="tabs-btN" class="py-3 d-flex justify-content-center align-items-center mb-5">
                    <a id="btech" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #F6A12C; background-color: #7A0202; border-radius: 0px;">b.e or b.tech</a>
                    <a id="mtech" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">m.e or m.tech</a>
                    <a id="diploma" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">diploma</a>
                    <a id="barch" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">b.arch</a>
                    <a id="march" class="btn text-uppercase px-3 mx-2 fw-bold fs-4" style="color: #7A0202; background-color: #F6A12C; border-radius: 0px;">m.arch</a>
                </div>
                <div id="btech-content" class="p-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">b.e or b.tech</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Bachelor of Engineering (B.E) / Bachelor of Technology (B.Tech) is a professional undergraduate engineering degree programme awarded to candidates after completion of four years of study in the field. In a layman’s language, BE/BTech is the undergraduate programme that is a gateway for you to become an engineer.
                        In India, a B.E/B.Tech degree is offered across various specializations. These specializations include Computer Science Engineering, Mechanical Engineering, Civil Engineering, Chemical Engineering, Aerospace Engineering, Ceramic Engineering, Electrical Engineering, Electronics Engineering, Electronics and Communication Engineering, Electronics and Electrical Communication Engineering, Electronics and Electrical Engineering, Instrumentation Engineering, Metallurgical Engineering, Petroleum Engineering etc.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="text-capitalize w-50 text-center py-2" style="color: #7A0202; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">
                                <h3>eligibility criteria</h3>
                            </th>
                            <th class="text-capitalize w-50 text-center py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">
                                <h3>Course Curriculum for B.E / B.Tech</h3>
                            </th>
                        </tr>
                        <tr>
                            <td class="p-3" style="border-right: 2px solid #7A0202;">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">
                                    The basic eligibility requirement for admissions to any B.Tech programme is:
                                <ul>
                                    <li class="fs-5" style="font-weight: 500; color: #7A0202;">Candidates must have passed Class 10+2 exam from a recognized board with Physics, Chemistry and Mathematics as core subjects.</li>
                                    <li class="fs-5" style="font-weight: 500; color: #7A0202;">They must also have secured a minimum aggregate mark of 60% in the above subjects combined.</li>
                                </ul>
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Please note that the B.Tech eligibility criteria would vary from institute to institute.</p>
                                </p>
                            </td>
                            <td class="p-3">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">
                                    Explore the diverse B.Tech specializations and their unique course curricula tailored to industry demands. Each B.Tech specialization, whether in Computer Science, Mechanical Engineering, or Civil Engineering, offers a distinct syllabus designed to equip students with relevant skills and knowledge. Understanding the specific course structure for popular B.Tech branches can help you choose the right path for your career goals. Dive into the detailed syllabus for top B.Tech specializations to make an informed decision about your engineering education.
                                </p>
                            </td>
                        </tr>
                    </table>
                    <h4 class="text-start mb-4 mt-5 fw-bold fst-italic" style="color: #7A0202;">Take a look at the syllabus/course curriculum for some of the popular B.Tech specializations below :</h4>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Aeronautical Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Aerospace Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Automobile Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Biomedical Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Biotechnology Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Ceramic Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Chemical Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Civil Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Communications Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Computer Science Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Construction Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Electrical Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Electronics & Communication Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Electronics Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Environmental Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Industrial Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Marine Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Mechanical Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Mechatronics Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Metallurgical Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Mining Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Petroleum Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Power Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Production Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Robotics Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Structural Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Telecommunication Engineering</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Textile Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Tool Engineering</td>
                            <td class="text-center fs-5 py-2" style="color: #7A0202; font-weight: 500; border-bottom: 2px solid #7A0202;">Transportation Engineering</td>
                        </tr>
                    </table>
                    <h4 class="mt-5 text-center mb-0 py-2 fw-bold fs-4" style="color: #7A0202; border: 2px solid #7A0202; border-bottom: none;">Difference between BE and BTECH</h4>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">
                                <h4 class="fw-bold">BE</h4>
                            </th>
                            <th class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">
                                <h4 class="fw-bold">BTECH</h4>
                            </th>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">B.E is more theoretical and knowledge oriented. It is a study based on theory.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">B.Tech is skill/data-oriented. The course is more of application engineering.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">The course deals with engineering aspects of science</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">The course deals with the technical aspects of science</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">The course is applied to develop innovative equipment and useful technical <br>gadgets in Science and Technology.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">The course applies the principles of engineering and technology to modify structures and thereby enhance their quality.</td>
                        </tr>
                    </table>
                </div>
                <div id="mtech-content" class="p-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">m.e or m.tech</h1>
                    <h4 class="mt-5 text-center mb-0 py-2 fw-bold fs-4" style="color: #7A0202; border: 2px solid #7A0202; border-bottom: none;">Difference between ME and MTECH</h4>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">
                                <h4 class="fw-bold">ME</h4>
                            </th>
                            <th class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">
                                <h4 class="fw-bold">MTECH</h4>
                            </th>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. is known as Masters of Engineering</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. is known as Masters of Technology.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. is more of a knowledge oriented.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. is more of a skill oriented.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. is usually designed for students who plan for employment <br>upon graduation and who are already in the engineering workforce.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. is designed to produce Research Engineers who can get the <br>position of “Technologist” in the industries and research institutes.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. emphasizes on in-depth concept clarification of facts.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. emphasizes on practical exposure of conceptual knowledge.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. is mostly preferred by private universities or self-affiliated colleges.<br> For instance, IIT.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. is offered by colleges affiliated by various universities.</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202;">M.E. is conventional term used for majorly theory-based study.</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">M.Tech. involves use of technology and other aided.</td>
                        </tr>
                    </table>
                    <table class="mt-5 w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Eligibility Criteria for ME/MTech :</h3>
                            </th>
                            <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Entrance Exam for MTech :</h3>
                            </th>
                        </tr>
                        <tr>
                            <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                <p class="fs-4" style="color: #7A0202;">The basic eligibility requirement for admission to ME/MTech programme is:</p>
                                <ul>
                                    <li class="fs-5" style="color: #7A0202;">Candidates who have completed their BE/BTech degree with a valid score in GATE are eligible for ME/MTech degree course.</li>
                                    <li class="fs-5" style="color: #7A0202;">Candidates who have completed a 5-year program in Science or Applied Sciences resulting in the award of a Master of Science degree are also eligible for Master of Engineering course.</li>
                                    <li class="fs-5" style="color: #7A0202;">Admission is based on rank obtained in the entrance test conducted for ME./MTech.</li>
                                </ul>
                                <p class="fs-5" style="color: #7A0202;">*Please note that the ME/MTech eligibility criteria would vary from institute to institute.</p>
                            </td>
                            <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                <p style="color: #7A0202;" class="fs-4">Graduate Aptitude Test in Engineering (GATE)</p>
                                <p style="color: #7A0202;" class="fs-5">Graduate Aptitude Test in Engineering or popularly known as GATE is a national-level engineering exam conducted every year for admission to postgraduate and doctorate level courses at IITs, NITs and IIITs. The exam is jointly conducted by seven IITs (Bombay, Delhi, Kanpur, Guwahati, Kharagpur, Madras and Roorkee) and the Indian Institute of Science (IISc), Bangalore.</p>
                                <p style="color: #7A0202;" class="fs-5">Various government and private institutions across the country accept the GATE score for admission to their MTech programmes. Moreover, Public Sector Units (PSUs) also recruit engineers through GATE.</p>
                            </td>
                        </tr>
                    </table>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Course Curriculum for ME/MTech :</h3>
                        <p class="fs-5 mt-3" style="color: #7A0202;">The course curriculum for every ME/MTech specialization is different. Herein the syllabus. The course curriculum for some of the popular ME/MTech specializations.</p>
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Chemical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Process Control and Instrumentation Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Computer Science and Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Software Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Electrical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Power Systems Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Mechanical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Thermal Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Electronics and Communication Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">VLSI System Design</td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">ME/MTech: Types of Job profiles and Top recruiters :</h3>
                        <p class="fs-5 mt-3" style="color: #7A0202;">The job opportunities for ME/MTech graduates are huge in technical fields. Any graduate who has successfully pursued the ME/MTech degree can get a job in almost all the sectors in India. Besides being hired as engineers, ME/MTech graduates are also hired as consultants, subject matter experts, researchers, managers, etc. Herein some of the popular job profiles for ME/MTech graduates.</p>
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Computer Science Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Chief Engineer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Assistant Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Lecturer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Executive Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Researcher</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Software Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Ceramic Engineer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Mechanical Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Software Developer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Electronics Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Civil Engineer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Mining Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Production Engineer</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Electronics and Communication Engineer</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Automobile Engineer</td>
                            </tr>
                        </table>
                        <p class="fs-5 mt-3" style="color: #7A0202;">As an ME/MTech graduates, it's important to be aware of the choices that you are or you will be making for your future. To make the right decision, you must be aware of all the choices available to you to lead a better career. Some ME/MTech graduates also launch their own start-ups.</p>
                    </div>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Top recruiters for ME/MTech :</h3>
                        <p class="fs-5 mt-3" style="color: #7A0202;">The demand for ME/MTech graduates is high across every domain. Every company - private of government, big or small recruit engineers in various capacities. Herein the list of some of the top companies recruiting ME./MTech graduates after a successful 2-year programme.</p>
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Google</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Morgan Stanley</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Apple</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Schlumberger</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Microsoft</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">ITC Limited</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Infosys Technologies</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Sysmex</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">IBM Global Services</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">ISRO</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Accenture Services</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Mahindra and Mahindra Limited</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">HCL Technologies</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Triveni Turbine Limited</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Qualcomm</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">ICICI</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Samsung</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">HSBC</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Intel</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Siemens</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">EXL</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Flipkart</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Amazon</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Cairn</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Mckinsey Knowledge Centre</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Rubrik and Uber</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div id="diploma-content" class="p-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">Diploma in Engineering</h1>
                    <table class="mt-5 w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Eligibility for Diploma in Engineering/Polytechnic course</h3>
                            </th>
                            <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Admission procedure</h3>
                            </th>
                        </tr>
                        <tr>
                            <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                <p class="fs-4" style="color: #7A0202;">Following are the Eligibility criteria for the Diploma in Engineering or Polytechnic course-</p>
                                <ul>
                                    <li class="fs-5 mb-3" style="color: #7A0202;">A pass in 10th from any Recognized board. (Any state board or CBSE board)</li>
                                    <li class="fs-5 mb-3" style="color: #7A0202;">12th pass students can also join.</li>
                                    <li class="fs-5 mb-3" style="color: #7A0202;">12th pass students can directly join through the lateral entry in the second year if they have studied Science and Math subjects in the 12th.</li>
                                    <li class="fs-5 mb-3" style="color: #7A0202;">The minimum age to join this course is 14 years.</li>
                                    <li class="fs-5 mb-3" style="color: #7A0202;">The minimum percentage for class 10th should be above 35%.</li>
                                </ul>
                            </td>
                            <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                <p class="fs-4" style="color: #7A0202;">Following are two ways, one interested student can get admission in Diploma in Engineering or Polytechnic course-</p>
                                <ul>
                                    <li class="fs-5" style="color: #7A0202;">Direct Admission</li>
                                    <p class="mt-3 fs-5 mb-0" style="color: #7A0202;">There are many good polytechnic private colleges where you get direct admission as per your 10th percentile.</p>
                                    <p class="fs-5 mb-0" style="color: #7A0202;">But there are some private top colleges which can demand a very good percentage of you in the 10th such as 70 or above.</p>
                                    <p class="fs-5 mb-0" style="color: #7A0202;">Which also depends on which branch you are interested in for admission.</p>
                                    <p class="fs-5" style="color: #7A0202;">Some of the top private polytechnic colleges in which you can get direct admission are given below.</p>
                                    <li class="fs-5" style="color: #7A0202;">Admission through Entrance exam</li>
                                    <p class="mt-3 fs-5 mb-0" style="color: #7A0202;">For admission in the Government Polytechnic College of almost all the states, you must write an entrance exam, every state conducts different entrance exam in which you must qualify.</p>
                                    <p class="fs-5 mb-0" style="color: #7A0202;">On the same page, below is a list of the polytechnic state entrance exams.</p>
                                </ul>
                            </td>
                        </tr>
                    </table>
                    <div class="mt-5">
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <th class="w-50 text-center py-2 fs-4" style="border: 2px solid #7A0202; color: #7A0202;">Duration of Diploma in Engineering course</th>
                                <th class="w-50 text-center py-2 fs-4" style="border: 2px solid #7A0202; color: #7A0202;">Tuition fees for Diploma in Engineering course</th>
                            </tr>
                            <tr>
                                <td class="w-50 text-start py-2 fs-5 px-3" style="border: 2px solid #7A0202; color: #7A0202;">
                                    <p class="mt-2">The diploma in engineering or polytechnic course is of 3 years duration, it is divided into 6 semesters of 6 months each.</p>
                                    <p>Some colleges have only 5 semesters, the first semester is of 1 year and the remaining 2 years have 4 semesters.</p>
                                </td>
                                <td class="w-50 text-start py-2 fs-5 px-3" style="border: 2px solid #7A0202; color: #7A0202;">
                                    <p class="mt-2">The tuition fees for this course vary from college to college. The tuition fees for government colleges are very low, which can range from 5000 per year to 15,000 per year.</p>
                                    <p>At the same time, the fees of private colleges are high, which can be from 20000 per year onwards to 50000 per year.</p>
                                    <p>fees in private colleges also depend on the college and the branch you are going to choose.</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Diploma in Engineering or Polytechnic Courses Available in India</h3>
                        <p class="fs-5 mt-3" style="color: #7A0202;">There are more than 40 polytechnic courses available in India, some of which are more popular and more available in colleges. Some of the major courses that are in high demand in the market right now, and after which you can easily get a good job, are the following</p>
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Mechanical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Civil Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Electrical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Automobile Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in computer science Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Electronics and Communication Engineering</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Metallurgical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Information Technology</td>
                            </tr>
                            <tr>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Aeronautical Engineering</td>
                                <td class="w-50 text-center py-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202;">Diploma in Instrumentation and Control Engineering</td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-5">
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                    <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Career option after Diploma in Engineering course</h3>
                                </th>
                                <th class="w-50 text-center py-3" style="border: 2px solid #7A0202;">
                                    <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Jobs after Polytechnic/diploma in Engineering</h3>
                                </th>
                            </tr>
                            <tr>
                                <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                    <p class="fs-4" style="color: #7A0202;">After taking the Diploma in Engineering course, all your career options are open. There are two important options for which you can choose any of the following. You can either do a job or go for higher education.</p>
                                </td>
                                <td class="w-50 text-start py-3 px-5" style="border: 2px solid #7A0202;">
                                    <p class="fs-4" style="color: #7A0202;">After doing this course, you can work in different fields in different roles, whether it is a government job or a private field job, there is a demand for students doing diploma in engineering courses everywhere. Government jobs after Polytechnic- Talking about the top government companies like</p>
                                    <p class="fs-5" style="color: #7A0202;">1. Railway, 2. IOCL, 3. BPCL, 4. HPCL, 5. Defense, 6. Electricity Department, 7. Public Work Department, 8. Universities and more working places</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div id="barch-content" class="p-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">B.Arch</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">B.Arch. Course is the study of building and its form, it is a course which includes the study of human psychology, physical and chemical properties of different materials. One needs to have a creative mind and should be able to imagine things. Bachelor of Architecture deals with buildings or places that are well designed by a designer or an architect which would be most comfortable for anyone to use. Bachelor of architecture (B.Arch.) is the application of different streams such as Humanities, Environment studies, Mathematics, Engineering and Aesthetics for studying the different aspects of architecture.</p>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The full form of B.Arch. is Bachelor of Architecture and candidates who wish to pursue this course they have to study about the designing of the building, sociological, environmental and systematic aspects. Before proceeding towards understanding all the details about the course, candidates must not forget the full form of B.Arch. B.Arch. Degree includes coursework in the form of theory subjects, research work, project work, studio and assignments which makes the course curriculum interesting, interactive, and creative. There are many group projects assigned to students which increase team-building skills, apart from other necessary skills such as art, creativity, good communication skills, team spirit, creative thinking skills, and observant attitude.</p>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <th class="text-capitalize w-50 text-center py-2" style="color: #7A0202; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">
                                <h3>eligibility criteria</h3>
                            </th>
                            <th class="text-capitalize w-50 text-center py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202;">
                                <h3>B.Arch. Admissions</h3>
                            </th>
                        </tr>
                        <tr>
                            <td class="p-3" style="border-right: 2px solid #7A0202;">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">
                                    The duration of the B.Arch. course is 5 years and mentioned below are the following conditions which needs to be fulfilled by the students to get admission into B.Arch. (Bachelor of Architecture):
                                <ul>
                                    <li class="fs-5" style="font-weight: 500; color: #7A0202;">Students should have completed Class 12 or equivalent with minimum 50 per cent marks along with the compulsory subjects (Physics, Chemistry, Mathematics).</li>
                                    <li class="fs-5" style="font-weight: 500; color: #7A0202;">Students should have completed a Class 10+ 3-year diploma course in any stream from a recognized university/ board/ institution.</li>
                                    <li class="fs-5" style="font-weight: 500; color: #7A0202;">Cleared NATA (National Aptitude Test in Architecture) with the 80 per cent marks conducted by Council of Architecture (CoA)</li>
                                </ul>
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Some colleges take admission based on other architectural entrance exams as well, so it is not compulsory to give NATA. But candidates must prepare and give this exam if they want to take admission in the best B.Arch. college in India.</p>
                                </p>
                            </td>
                            <td class="p-3">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">
                                    The National Aptitude Test in Architecture (NATA) and the Architecture Aptitude Test (AAT) are two of the most popular B.Arch. entrance exams. The former is widely accepted by colleges offering these programmes. The AAT is an entrance exam for admissions to architecture programmes offered by the Indian Institutes of Technology (IITs). Apart from this student can take B.Arch. Admission based on JEE Main score as well. Candidates can take admission in B.Arch. course through NATA or any other architectural entrance exam.
                                </p>
                            </td>
                        </tr>
                    </table>
                    <h4 class="text-start mb-4 mt-5 fw-bold fst-italic" style="color: #7A0202;">B.Arch. Degree Highlights</h4>
                    <table class="w-100" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Course Name</td>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Bachelor of Architecture (B.Arch)</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Duration</td>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">5 Years</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Eligibility</td>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">10+2 with minimum 50% marks</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Admission Process</td>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Entrance Exam</td>
                        </tr>
                        <tr>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">Fees</td>
                            <td class="text-center fs-5 py-2 w-50" style="color: #7A0202; font-weight: 500; border-right: 2px solid #7A0202; border-bottom: 2px solid #7A0202;">INR 2-7 lakhs</td>
                        </tr>
                    </table>
                    <div>
                        <h4 class="mt-5 text-start mb-2 py-2 fw-bold fs-4" style="color: #7A0202;">Types of B.Arch :</h4>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">Bachelor of Architecture (B.Arch.) is a five years undergraduate programme which is pursued after Class 12 with minimum 50 percent marks. B.Arch. course is designed to produce licensed and professional architects who are authorized to do private and government construction work. Architectural study includes the activity of designing models of buildings, preparing the blueprint and other physical structures of any land and building.</p>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">The increasing demand in the commercial industry and construction industry is high. Therefore, after pursuing this course this demand can be fulfilled by experts and professionals.</p>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">B.Arch. course consists of various aspects of humanities, engineering, and aesthetics. B.Arch. syllabus consists of various theory subjects, studio, project work, practical training, and research training.</p>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">Most of the students after studying this professional course, aspire to become architects. Apart from this, you can also become a Project Manager, Urban Planner, City Planner, Landscape Architect, and Project Assistant.</p>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">The national average salary of an architect is INR 3.7 lakhs, and it increases with designation and experience. After the successful completion of Bachelor of Architecture course, students also have the option of studying master courses like M.Arch and MBA. Candidates are also eligible to study any professional Diploma or PG Diploma course to increase their skills.</p>
                    </div>
                    <div>
                        <h4 class="mt-5 text-start mb-2 py-2 fw-bold fs-4" style="color: #7A0202;">Basic steps of B.Arch. admission procedure are as follows :</h4>
                        <ul>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Visit to the official website of the institute or directly visit the admission office of the institute to avail the application forms.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Fill the Bachelor of Architecture application form carefully, upload the documents the college has asked for in the application form in the prescribed dimensions and format.</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Make the final payment of the registration fee (if any)</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Take the print out of the B.Arch. application form</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Give any Architectural Entrance Exam (Like NATA, JEE Mains, etc.)</li>
                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">After this process, students who will get shortlisted in the given entrance exam will be called for the counselling process and based on skills and availability of seats, suitable candidates will be given admission</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="mt-5 text-start mb-2 py-2 fw-bold fs-4" style="color: #7A0202;">Top B.Arch. Entrance Exams</h4>
                        <p class="fs-5" style="color: #7A0202; font-weight: 500;">The top examinations for admission into B.Arch. are as follows :</p>
                        <div id="all-detailss" class="d-flex justify-content-around align-items-center py-3" style="background-color: #F6A12C; border: 2px solid #7A0202;">
                            <a id="details-1" class="text-uppercase fs-5 fw-bold" style="color: #7A0202; cursor: pointer;">nata</a>
                            <a id="details-2" class="text-uppercase fs-5 fw-bold" style="color: #7A0202; cursor: pointer;">aat</a>
                            <a id="details-3" class="text-uppercase fs-5 fw-bold" style="color: #7A0202; cursor: pointer;">jee main</a>
                            <a id="details-4" class="text-uppercase fs-5 fw-bold" style="color: #7A0202; cursor: pointer;">jee advance</a>
                        </div>
                        <div id="details-5" class="mt-2 p-4" style="border: 2px solid #7A0202;">
                            <p class="fs-5" style="color: #7A0202; font-weight: 500;"><span class="fs-4 fw-bold text-uppercase">nata : </span>National Aptitude Test in Architecture (NATA) is a national level entrance examination. The exam is conducted by the Council of Architecture (COA). Through this exam, admission will be offered to 5 years Bachelor of Architecture (B.Arch.) across India. This exam is conducted twice a year in April and July. Many private or government universities and institutes consider NATA scores to provide admission in Architecture courses.</p>
                            <p class="fs-4 fw-bold text-uppercase" style="color: #7A0202;">Highlights about NATA</p>
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates must secure a minimum of 50 per cent marks and 50 per cent aggregate in PCM subjects. 5 percent relaxation is given to SC, ST, OBC-NCL category or PwD (Persons with disability) candidates.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The mode of examination is online, and part A will be based on drawing test (pen paper based)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Total time duration will be 3 hours and 15 minutes. 45 minutes for the aptitude section and 135 minutes for the drawing section.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Total marks will be 125.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Exam will comprise of two sections (Aptitude Section and Drawing Section)</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">There is no negative marking in the exam.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">1.5 marks will be awarded for each correct answer.</li>
                            </ul>
                        </div>
                        <div id="details-6" class="mt-2 p-4" style="border: 2px solid #7A0202;">
                            <p class="fs-5" style="color: #7A0202; font-weight: 500;"><span class="fs-4 fw-bold text-uppercase">aat : </span>Architecture aptitude test (AAT) is for the candidates who qualified JEE advance and wish to take admission in the B.Arch. (Bachelor of Architecture). The programme is offered only by IIT Kharagpur and IIT Roorkee. The admission in B.Arch. courses is not as per AAT rank or score, it is based on JEE Advanced AIR. However, passing AAT is mandatory for being considered for B.Arch. seat allotment. To appear in AAT candidates, need to register separately after JEE Advanced Result. This exam is also held at a national level to appear in which the candidates must use their JEE Advanced Admit Card.</p>
                            <p class="fs-4 fw-bold text-uppercase" style="color: #7A0202;">Highlights about AAT</p>
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The online registration and exam dates are yet to be announced.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The duration of the exams is 3 hours.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Total number of questions asked are 16.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The section contains 4 questions from general knowledge, 3 from geometry drawing, 3 from 3D Aspects, 3 from free handwriting and 3 from imagination and aesthetic sensitivity.</li>
                            </ul>
                        </div>
                        <div id="details-7" class="mt-2 p-4" style="border: 2px solid #7A0202;">
                            <p class="fs-5" style="color: #7A0202; font-weight: 500;"><span class="fs-4 fw-bold text-uppercase">jee main : </span>JEE Main has two papers, paper 1 and paper 2. Candidates may opt for either or both. Paper-1 is for admission to B.E./B.Tech courses and is conducted only online. Paper-2 is for admission in B.Arch. and B. Planning courses and is conducted only offline. The similarity between the two of them is that the question contains only multiple-choice questions. JEE Main has a fixed exam structure and is not subject to change every year.</p>
                            <p class="fs-4 fw-bold text-uppercase" style="color: #7A0202;">Some of the key changes in JEE Main are mentioned below</p>
                            <ul>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">JEE Main will have three papers, one for B.Tech, second for B.Arch., and third examination will be separately conducted for B.Planning.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The number of questions has been reduced from 90 to 75 for each paper. It means that the students must attempt 5 less questions from each section of the paper.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">Each section of the exam will have 25 questions carrying equal weightage to all. Though from this time onwards, 20 questions will be multiple choice questions and 5 questions will be numerical based.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">There will be negative marking for MCQs but numerical questions will not follow the negative mark scheme.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The B.Planning paper will have three parts, Mathematics (like B.Arch.), Aptitude (like B.Arch.), and planning based objective questions.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The newly introduced B.Planning exam will be of 400 marks with a total of 100 questions.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">The drawing part of the B.Arch. examination which carried 3 questions up until 2019 will now have 2 questions carrying 100 marks.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">From this year onwards, candidates having a smaller number of negative responses will get an advantage in case there is a tie score.</li>
                                <li class="fs-5" style="color: #7A0202; font-weight: 500;">From this year onwards, NTA has set up more than 3400 practice centres in the country for the preparation of the exam.</li>
                            </ul>
                        </div>
                        <div id="details-8" class="mt-2 p-4" style="border: 2px solid #7A0202;">
                            <p class="fs-5" style="color: #7A0202; font-weight: 500;"><span class="fs-4 fw-bold text-uppercase">jee advance : </span>Joint Entrance Examination (JEE) Advanced is viable for the students who qualify the JEE Main examination. Therefore, students need to be thorough with their topics before attempting the JEE Advanced examination.</p>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">B.Arch. Specializations :</h4>
                            <p class="fs-5 text-capitalize fw-bold" style="color: #7A0202;">overview</p>
                            <p class="fs-5 text-capitalize" style="color: #7A0202; font-weight: 500;">The bachelor of architecture course seeks the students having skills like drawing, writing, exploration of the given topic, practical and managerial ability in identifying and solving problems and architectural presentation etc. the architect can work according to the need of the client. The architect must be a combination of artist, professional and entrepreneur qualities. Therefore, following are some of the specialization courses for B.Arch.</p>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">Bachelor of Architecture Specialization</h4>
                            <div class="row p-2 mt-3" style="border: 2px solid #7A0202; --bs-gutter-x: 0rem;">
                                <div class="col-md-3 pe-2" id="sp-details">
                                    <ul class="ps-0 mb-0">
                                        <li id="sp-details-content-1" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Architectural Design</h5>
                                        </li>
                                        <li id="sp-details-content-2" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Building Information Modeling</h5>
                                        </li>
                                        <li id="sp-details-content-3" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Art and Design</h5>
                                        </li>
                                        <li id="sp-details-content-4" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Building Technology</h5>
                                        </li>
                                        <li id="sp-details-content-5" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Graphic Design</h5>
                                        </li>
                                        <li id="sp-details-content-6" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Community Design</h5>
                                        </li>
                                        <li id="sp-details-content-7" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Computer-Aided Design</h5>
                                        </li>
                                        <li id="sp-details-content-8" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Engineering</h5>
                                        </li>
                                        <li id="sp-details-content-9" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Environment/Sustainability</h5>
                                        </li>
                                        <li id="sp-details-content-10" style="color: #7A0202; font-weight: 500; list-style: none;">
                                            <h5>Housing</h5>
                                        </li>
                                    </ul>
                                </div>
                                <div id="all-details-bg" class="col-md-9" style="border: 2px solid #7A0202; background-color: #F5E5CE;">
                                    <div class="hide-Content" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Architectural design is a concept that focuses on components or elements of a structure. An architect is generally the one in charge of the architectural design. They work with space and elements to create a coherent and functional structure.</p>
                                    </div>
                                    <div class="hide-Content-2" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Building Information Modeling (BIM) is an intelligent 3D model-based process that gives architecture, engineering, and construction (AEC) professionals the insight and tools to plan more efficiently, design, construct, and manage buildings and infrastructure.</p>
                                    </div>
                                    <div class="hide-Content-3" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Any range or product of creative human activity can be defined as art. Most well associated are the visual arts, such as painting and sculpture. The design is the preliminary planning, when the first seeds of what may become a great work of art are sown. Being taught to come up with the ideas are as important as the creation of the art itself.</p>
                                    </div>
                                    <div class="hide-Content-4" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Building engineering technology involves the process of designing and constructing buildings and other types of structures. A degree in building engineering technology prepares students to manage construction projects as well as design, implement and maintain building components.</p>
                                    </div>
                                    <div class="hide-Content-5" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Graphic design is art with a purpose. It involves a creative and systematic plan to solve a problem or achieve certain objectives, with the use of images, symbols or even words. It is visual communication and the aesthetic expression of concepts and ideas using various graphic elements and tools.</p>
                                    </div>
                                    <div class="hide-Content-6" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Community design stands for an alternative style of practice, based on the idea that professional technical knowledge is often inadequate in the resolution of social problems.</p>
                                    </div>
                                    <div class="hide-Content-7" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">CAD (computer-aided design) software is used by architects, engineers, drafters, artists, and others to create precision drawings or technical illustrations. ... CAD/CAM (computer-aided design/computer-aided manufacturing) is software used to design products such as electronic circuit boards in computers and other devices.</p>
                                    </div>
                                    <div class="hide-Content-8" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Engineering is a scientific field and job that involves taking our scientific understanding of the natural world and using it to invent, design, and build things to solve problems and achieve practical goals. This can include the development of roads, bridges, cars, planes, machines, tools, processes, and computers.</p>
                                    </div>
                                    <div class="hide-Content-9" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Environmental sustainability is defined as responsible interaction with the environment to avoid depletion or degradation of natural resources and allow for long-term environmental quality.</p>
                                    </div>
                                    <div class="hide-Content-10" style="height: 100%;">
                                        <p class="fs-5 text-capitalize p-4 show-content-one" style="color: #7A0202; font-weight: 500;">Housing, or more generally living spaces, refers to the construction and assigned usage of houses and buildings collectively, for the purpose of sheltering people — the planning or provision delivered by an authority, with related meanings.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">B.Arch. Syllabus</h4>
                            <p class="fs-5 text-capitalize" style="color: #7A0202; font-weight: 500;">The bachelor of architecture course seeks the students having skills like drawing, writing, exploration of the given topic, practical and managerial ability in identifying and solving problems and architectural presentation etc. the architect can work according to the need of the client. The architect must be a combination of artist, professional and entrepreneur qualities. Therefore, following are some of the specialization courses for B.Arch.B.Arch. focuses on the subjects from the fields of engineering, arts, and technology to the professional practice of architecture. B.Arch. Course is a generous mix of both theory and studio exercises. Architects are the actual creators of amazing buildings and structures that exist in our surroundings. Career in Bachelor of Architecture is lucrative, attractive and has lots of potential in terms of development. The architectural degree is designed in such a way so that it fulfills the educational component of professional certifying bodies. This field covers different works such as spatial design, aesthetics, material management, safety management etc.</p>
                            <p class="fs-5 text-capitalize fw-bold" style="color: #7A0202;">Subjects in the B.Arch. Syllabus followed :</p>
                            <ol class="row" style="--bs-gutter-x: 0rem;">
                                <div class="col-md-3">
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Building construction</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Theory of Structures</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Building Management</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">History of architecture</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Architectural Drawing</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Computer & Software Lab</li>
                                </div>
                                <div class="col-md-3">
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Workshop Practice</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Architectural appreciation</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Design Applications</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Training</li>
                                    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Thesis Project</li>
                                </div>
                            </ol>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">B.Arch. Salary</h4>
                            <p class="fs-5 text-capitalize" style="color: #7A0202; font-weight: 500;">As a fresher of B.Arch. (Bachelor of Architecture) student starting salary is about Rs. 4 lakhs to Rs. 5 lakhs per annum. The salary will increase with a person’s experience and be improving skills. Salary of experienced architects in India ranges from Rs.8 to 18 lakhs per annum.</p>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">Bachelor of Architecture Salary with Job Profile</h4>
                            <table class="w-100 mt-4" style="border: 2px solid #7A0202;">
                                <tr>
                                    <th class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Job Profile</th>
                                    <th class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Salary per Annum</th>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Design architect</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 4 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Landscape architect</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 4 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Architectural architect</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 4.5 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Project assistant</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 4.7 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Construction contractor</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 5 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Urban planner</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 5.3 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Project manager</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 10 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">City planner</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 10.5 lakh</td>
                                </tr>
                                <tr>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">Technical architect</td>
                                    <td class="text-center fs-5 py-2" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">INR 18 lakh</td>
                                </tr>
                            </table>
                        </div>
                        <div class="mt-5">
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">Scope of B.Arch</h4>
                            <p class="fs-5 text-capitalize mb-1" style="color: #7A0202; font-weight: 500;">B.Arch. Degree is a professional course which is creative and full of challenges. Students who are interested in the different aspects of architecture opt for this course.</p>
                            <p class="fs-5 text-capitalize" style="color: #7A0202; font-weight: 500;">After completing the Bachelor of Architecture course, candidates have several opportunities of employment in the government as well as private sectors. In terms of higher education, aspirants can go for postgraduate degrees such as M.Arch. (Master of Architecture), MBA (Master of Business Administration) and other certified courses to strengthen your way in the architecture field.</p>
                        </div>
                        <div class="mt-5">
                            <table class="w-100 mt-3" style="border: 2px solid #7A0202;">
                                <tr>
                                    <th class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Public Sector for Bachelor of Architecture</th>
                                    <th class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Private Organization for Bachelor of Architecture</th>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Public works department</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Arcop associates</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Archaeological department</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Greenply industries</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Ministry of defense</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">DLF</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">National building organization</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">HBA International</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Hindustan aeronautics limited</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Hafele India</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">City development corporation</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Jindals</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">National institute of urban affairs</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Skets Studio</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Public service commission</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">C.p. Kukreja Associates</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Department of railways</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">IMAXE</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Hindustan prefab limited</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Sleek International</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Urban development corporation</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">L&T</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Housing boards</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Somaya & Kalappa Consultants</td>
                                </tr>
                            </table>
                            <p class="fs-5 text-capitalize mt-4" style="color: #7A0202; font-weight: 500;">Traditionally, B.Arch. Course graduates mainly opt for architect jobs, whose job description includes the responsibility of creating design of construction, coordinating with construction processions, town planning, finalizing projects, construction of residential as well as commercial building etc.</p>
                            <p class="fs-5 text-capitalize" style="color: #7A0202; font-weight: 500;">Apart from this, he/she can work as civil engineer, land developer and structural engineer as well.</p>
                            <h4 class="text-start mb-2 fw-bold fs-4" style="color: #7A0202;">Major B.Arch. jobs are :</h4>
                            <table class="w-100 mt-3" style="border: 2px solid #7A0202;">
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Architectural Engineer</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Architectural Historian</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Art Director</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Building Contractor& Researcher</td>
                                </tr>
                                <tr>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Interior Designer</td>
                                    <td class="w-50 text-center fs-4 py-2" style="color: #7A0202; border: 2px solid #7A0202;">Landscape Architect</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="march-content" class="p-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h1 class="text-uppercase fw-bold" style="color: #7A0202;">M.Arch</h1>
                    <div class="d-flex justify-content-start align-items-start">
                        <h3 class="text-capitalize my-4 fst-italic ps-3 pe-5 py-2 fw-bold" style="color: #7A0202; background-color: #F5E5CE; clip-path: polygon(0% 0%, 80% 0%, 100% 50%, 0% 300%);">overview</h3>
                    </div>
                    <p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">Master of Architecture commonly known as M.Arch is a postgraduate professional degree of architecture. The degree duration of M.Arch is of two years which is divided into four semesters. While pursuing the master course of architecture, aspirants get to know in detail about the advanced way to approach any design, plan or structure. Candidates will find various research concepts of architecture while pursuing M.Arch. The discipline of architecture involves the process of planning, designing and its application on residential or commercial infrastructure. The Council of Architecture (COA) is the authority competent to regulate education and practice of architecture profession across India. The course of M.Arch is not only limited to constructions of buildings but aspirants study also about the designing, planning of parks, gardens, etc.</p>
                    <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Highlights of M.Arch :</h3>
                    <table class="w-100 mt-4" style="border: 2px solid #7A0202;">
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202; font-weight: 500;">Name</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Master of Architecture</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; border-right: 2px solid #7A0202; font-weight: 500;">Abbreviation</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">M.Arch</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Type</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Degree</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Level</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Post Graduate</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Field</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Architecture</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Duration</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">2 Years</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Fee</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Rs. 60,000 to Rs. 300,000 (average)</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Job Opportunities</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Architect, Architect Engineer, Urban Planner,<br> Interior Designer, Landscape Architect</td>
                        </tr>
                        <tr>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500; border-right: 2px solid #7A0202;">Salary</td>
                            <td class="text-center w-50 fs-5 py-2" style="color: #7A0202; border-bottom: 2px solid #7A0202; font-weight: 500;">Rs. 600,000 (average)</td>
                        </tr>
                    </table>
                    <div class="row mt-5" style="--bs-gutter-x: 0rem">
                        <div class="col-md-6 p-3" style="border: 2px solid #7A0202;">
                            <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Advantages of M.Arch</h3>
                            <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">A Master of Architecture is a postgraduate level degree programme. It provides students with the skills and knowledge of planning and executing construction of buildings and public places such as malls, parks, highways, and other places. After successful completion of an M.Arch. programme individuals find numerous opportunities in the field of civil engineering and architecture. They can opt for various careers such as architect, urban planner, architect engineer, landscape architect and interior designer.</p>
                        </div>
                        <div class="col-md-6 p-3" style="border: 2px solid #7A0202; border-left: none;">
                            <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Types of M.Arch (Master of Architecture)</h3>
                            <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">The degree of M.arch is a postgraduate degree for aspirants who have completed their graduation from B.Arch. Candidates can also go through the below mentioned eligibility criteria to know the degree type in detail.</p>
                        </div>
                    </div>
                    <div class="row mt-5" style="--bs-gutter-x: 0rem">
                        <div class="col-md-6 p-3" style="border: 2px solid #7A0202;">
                            <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Master of Architecture (M.Arch) Eligibility</h3>
                            <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">Candidates seeking information eligibility criteria of Master of Architecture, which is required to be fulfilled by aspirants for granting of admission in this course.</p>
                            <ul>
                                <li class="fs-5" style="font-weight: 500; color: #7A0202;">In order to be eligible for M.Arch admission, The minimum qualification possessed by an aspirant is Bachelor of Architecture (B.Arch) from a recognised university. Applicants who are appearing for the final exam of B.Arch can also apply for this course.</li>
                                <li class="fs-5" style="font-weight: 500; color: #7A0202;">It is mandatory for aspirants to secure a 50% aggregate in the qualifying exam.</li>
                                <li class="fs-5" style="font-weight: 500; color: #7A0202;">Various institutes across the country have their own criteria of M.Arch eligibility for granting admission. So, aspirants will get admission as per their M.Arch eligibility conditions.</li>
                            </ul>
                        </div>
                        <div class="col-md-6 p-3" style="border: 2px solid #7A0202; border-left: none;">
                            <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">M.Arch (Master of Architecture) Admissions</h3>
                            <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">Candidates will be granted admission in M.Arch course on the basis of performance of the candidates. Every institute or states have their own M.Arch admission entrance exam for which aspirants have to apply for. Candidates can fill the M.Arch application form in more than one institutes by fulfilling their eligibility criteria and paying the application fee, if they want. The details of the M.Arch entrance exam will be mentioned on the admit card. As per the candidates performance in the M.Arch exam, candidates will have to do further admission formalities as specified by respective institutes. There are various prominent institutes which conduct amplitude tests along with interviews for granting M.Arch admission in their respective institutes.</p>
                        </div>
                    </div>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">Top M.Arch (Master of Architecture) Exams</h3>
                        <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">Candidates can go through the list of top entrance exams conducted for granting admission to M.Arch course.</p>
                        <div id="tabs-z">
                            <ul class="tabzz">
                                <li><a href="#tabs-199" class="fs-5 fw-bold">GATE</a></li>
                                <li><a href="#tabs-200" class="fs-5 fw-bold">CEED</a></li>
                                <li><a href="#tabs-301" class="fs-5 fw-bold">OJEE</a></li>
                                <li><a href="#tabs-401" class="fs-5 fw-bold">TANCET</a></li>
                            </ul>
                            <div id="tabs-199">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Graduate Aptitude Test in Engineering (GATE) is conducted jointly by IITs and the Indian Institute of Science. Candidates will be granted admission in top reputed institutes of M.Arch across India after cracking GATE examination.</p>
                            </div>
                            <div id="tabs-200">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Common Entrance Exam for Design (CEED) is also conducted jointly by IITs and Indian Institute of Science for admission to masters in design programmes offered at IIT Bombay, Delhi, Guwahati, Hyderabad, Kanpur, and IISc Bangalore as well as IIITDM Jabalpur.</p>
                            </div>
                            <div id="tabs-301">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Odisha Joint Entrance Examination Board (OJEEB) will conduct OJEE for granting M.Arch admission in the state of Odisha.</p>
                            </div>
                            <div id="tabs-401">
                                <p class="fs-5" style="font-weight: 500; color: #7A0202;">Anna University is the authority to conduct the Tamil Nadu Common Entrance Test (TANCET) for the admission to M.Arch in various colleges/institutes of Tamil Nadu.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <table style="border: 2px solid #7A0202;" class="w-100">
                            <tr>
                                <th class="w-50 text-center py-2 fs-4" style="border: 2px solid #7A0202; color: #7A0202;">M.Arch. (Master of Architecture) Course</th>
                                <th class="w-50 text-center py-2 fs-4" style="border: 2px solid #7A0202; color: #7A0202;">M.Arch (Master of Architecture) Specializations</th>
                            </tr>
                            <tr>
                                <td class="w-50 text-start p-2 fs-5" style="border: 2px solid #7A0202; color: #7A0202; font-weight: 500;">A master of architecture is a postgraduate level degree programme designed for individuals who want to opt for a career in the field of civil engineering and architecture. The programme provides students with the skills and knowledge required to plan the structure and design of the infrastructure to be constructed. It includes homes, corporate buildings, flats, residential buildings, malls, public parks and other places.</td>
                                <td class="w-50 text-start p-2 fs-5 mb-3" style="border: 2px solid #7A0202; color: #7A0202; font-weight: 500;">This M.Arch course offers specialization in various subjects relevant to the research concept in the field of architecture. Candidates can go through the below-mentioned specialization of M.Arch.
                                    <ul class="row" style="--bs-gutter-x: 0rem;">
                                        <div class="col-md-6">
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Housing projects (urban and rural)</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Industrial Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Institutional Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Commercial Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Infrastructure Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Urban Design</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Urban Renewable/ Redevelopment</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Interventions in heritage precincts</li>
                                        </div>
                                        <div class="col-md-6">
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Environmental Design</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Landscape Design</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">History of Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Ancient Indian culture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Contemporary Architecture</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Architectural design detailing</li>
                                            <li class="fs-5" style="color: #7A0202; font-weight: 500;">Inclusive Architecture</li>
                                        </div>
                                    </ul>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-5">
                        <h3 class="fs-4 fw-bold fst-italic" style="color: #7A0202;">M.Arch (Master of Architecture) Syllabus</h3>
                        <p class="text-start fs-5 mt-4" style="color: #7A0202; font-weight: 500;">The syllabus for this M.Arch course is designed for students according to the course curriculum regulated by the COA. The M.Arch syllabus is divided into the four semesters as the degree is of two year. Candidates can go through the semester wise syllabus of M.Arch from the table below.</p>
                        <table class="mt-3 w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <th class="w-25 py-2 text-center fs-4" style="color: #7A0202; border: 2px solid #7A0202;">Semester 1</th>
                                <th class="w-25 py-2 text-center fs-4" style="color: #7A0202; border: 2px solid #7A0202;">Semester 2</th>
                                <th class="w-25 py-2 text-center fs-4" style="color: #7A0202; border: 2px solid #7A0202;">Semester 3</th>
                                <th class="w-25 py-2 text-center fs-4" style="color: #7A0202; border: 2px solid #7A0202;">Semester 4</th>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Design Studio (Urban Design)</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Design Studio (Conservation)</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Seminar I (Architectural Pedagogy)</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Thesis</td>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Research Techniques in Architecture <br>& Planning</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Sustainable Heritage</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Seminar Ii (Legislative Policies in Arch.)</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Infrastructure Planning</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Vernacular Architecture</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Dissertation</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Mass Housing Strategies</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Architectural Conservation Theory</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Contemporary Architecture Theory <br>and Trends</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Project Management and Planning</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                            </tr>
                            <tr>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Remote Sensing and Gis</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;">Research Seminar</td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                                <td class="w-25 py-2 text-center fs-5" style="color: #7A0202; border: 2px solid #7A0202;"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-5">
                        <table class="w-100" style="border: 2px solid #7A0202;">
                            <tr>
                                <th class="fs-4 w-50 text-center py-2" style="border: 2px solid #7A0202; color: #7A0202;">Scope of M.Arch (Master of Architecture)</th>
                                <th class="fs-4 w-50 text-center py-2" style="border: 2px solid #7A0202; color: #7A0202;">Careers opportunities after M.Arch (Master of Architecture)</th>
                            </tr>
                            <tr>
                                <td class="w-25 p-3 text-start fs-5" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">
                                    <p>Candidates seeking information regarding the scope of M.Arch can check it below. As, After successful completion of this M.Arch course, students should be equipped:</p>
                                    <ul>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">To develop awareness and understanding in themselves of advanced building services employed in various complex buildings. They can address environmental issues related to these services.</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Master of Architecture is a rigorous and comprehensive program, which will prepare its graduates for the full range of professional activities in the field of architecture.</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates will be equipped with a solid base of knowledge in history, theory, technology, the social environment, and professional practice.</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Aspirants after completing M.Arch can easily understand the integration of services in the sustainable design solutions.</li>
                                    </ul>
                                </td>
                                <td class="w-25 p-3 text-start fs-5" style="color: #7A0202; border: 2px solid #7A0202; font-weight: 500;">
                                    <p>The career opportunities after pursuing M.Arch are very broad. As, M.Arch graduates can either opt for a job or even go for advanced studies and take up a Ph.D. in the preferred stream. The job position of an architect is very vibrant as it continuously customizes with updated scenarios of career. Therefore the career prospects after M.Arch are always on a rise. Candidates completing the M.Arch postgraduate degree have their future careers in design and planning. Interested aspirants can work with colleges as a lecturer or professor.</p>
                                    <p>Candidates after successful completion of M.Arch can work in various below mentioned fields of architect.</p>
                                    <ul>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Architecture firms</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Building development firms</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Department of Railways</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Organizations of Housing and Urban Developments</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">National Building Organization</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Town and Country Planning Organization</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">National Institutes of Urban Affairs</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Private Construction Organizations</li>
                                        <li class="fs-5" style="color: #7A0202; font-weight: 500;">Public Works Department (PWD)</li>
                                    </ul>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @include('components.img-slider')
    </section>

    <script>
        $('#mtech-content').hide();
        $('#diploma-content').hide();
        $('#barch-content').hide();
        $('#march-content').hide();
        $(document).ready(function() {
            $('#mtech').click(function() {
                $('#btech-content').hide();
                $('#diploma-content').hide();
                $('#barch-content').hide();
                $('#march-content').hide();
                $('#mtech-content').fadeIn();
            });
            $('#btech').click(function() {
                $('#btech-content').fadeIn();
                $('#diploma-content').hide();
                $('#barch-content').hide();
                $('#march-content').hide();
                $('#mtech-content').hide();
            });
            $('#diploma').click(function() {
                $('#btech-content').hide();
                $('#diploma-content').fadeIn();
                $('#barch-content').hide();
                $('#march-content').hide();
                $('#mtech-content').hide();
            });
            $('#barch').click(function() {
                $('#btech-content').hide();
                $('#diploma-content').hide();
                $('#barch-content').fadeIn();
                $('#march-content').hide();
                $('#mtech-content').hide();
            });
            $('#march').click(function() {
                $('#btech-content').hide();
                $('#diploma-content').hide();
                $('#barch-content').hide();
                $('#march-content').fadeIn();
                $('#mtech-content').hide();
            });

            $('#tabs-btN a').on('click', function() {
                $(this).css({
                    'background-color': '#7A0202',
                    'color': '#F6A12C'
                });
                $(this).siblings().css({
                    'background-color': '#F6A12C',
                    'color': '#7A0202'
                });
            });

            $('#details-6, #details-7, #details-8').hide();

            $('#details-1').click(function() {
                $('#details-5').slideDown();
                $('#details-6').hide();
                $('#details-7').hide();
                $('#details-8').hide();
            });
            $('#details-2').click(function() {
                $('#details-6').slideDown();
                $('#details-5').hide();
                $('#details-7').hide();
                $('#details-8').hide();
            });
            $('#details-3').click(function() {
                $('#details-7').slideDown();
                $('#details-5').hide();
                $('#details-6').hide();
                $('#details-8').hide();
            });
            $('#details-4').click(function() {
                $('#details-8').slideDown();
                $('#details-5').hide();
                $('#details-6').hide();
                $('#details-7').hide();
            });

            $('#all-detailss a').on('click', function() {
                $(this).css({
                    'color': '#fff'
                });
                $(this).siblings().css({
                    'color': '#7A0202'
                });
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

            $('#tabs-z').tabs();
        });
    </script>
</body>

</html>




@include ('footer')