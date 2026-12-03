<x-DefaultLayout subheading="Our Vision Mission">
    @php($ovm = \App\Models\AboutUsContent::page('our-vision-mission'))
    <x-Navbar />
    <div id="our-vision-mision">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 h-100 d-flex  justify-content-center align-items-center position-relative">
                <div>
                    <h1 class="fw-bold main-font text-center text-uppercase" style="font-size: 13vh; text-shadow: 2px 2px {{ brand('primary', '#7a0202') }}8a;">Our vision &<br> Mission</h1>
                    <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                            <li class="breadcrumb-item active fze fw-bold" aria-current="page">Mission & Vision</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="card position-absolute w-75 main-font border-0 shadow-sm py-3" style="left: 30vh; top: 75vh;background-color: {{ brand('soft', '#F9EFC8') }};">
        <div class="card-body main-font">
            <h1 class="text-center main-font fw-bold mb-2">{{ $ovm['intro']['title'] ?? org_name('Globe Allied Healthcare Skill Council') }}</h1>
            <center>
                <p class="text-center w-75">{{ $ovm['intro']['body'] ?? ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.') }}</p>
            </center>
            <center>
                <button class="btn shadow-none border-0 fze" style="color: #E6B031;"><i class="fa-solid fa-angle-down"></i>
                </button>
            </center>
        </div>

    </div>
    <div class="row px-5 step-3" style="background-color: {{ brand('soft', '#F9EFC8') }}4d; padding-top: 15vh; padding-bottom: 8vh;">
        <div class="col-md-12 text-center main-font fw-bold fze-4 my-5">Our Vision & Mission</div>
        <div class="col-md-4 ps-lg-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="text-center fze-1 font-600">{{ $ovm['top_cards']['items'][0]['title'] ?? 'Our Mission' }}</h2>
                    <p class="text-center fze font-500 main-font mission-vision-text">{{ $ovm['top_cards']['items'][0]['text'] ?? 'We strive to develop a skilled workforce equipped with practical knowledge and hands-on experience in various healthcare domains. Our programs focus on producing competent professionals ready to contribute effectively to hospitals, clinics, and healthcare institutions.' }}</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card main-font border-0 shadow-lg rounded" style="background-color: {{ brand('soft', '#F9EFC8') }};">
                <center>
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">{{ $ovm['top_cards']['items'][1]['title'] ?? 'Our Mission Goals' }}</h2>
                    <p class="card-text fze text-center font-500 mission-vision-text">{{ $ovm['top_cards']['items'][1]['text'] ?? 'Innovative Learning Approach – To integrate modern technology, research-driven curricula, and digital learning methodologies. Healthcare Accessibility – To contribute to the healthcare sector by producing highly skilled professionals who can serve in hospitals, clinics, and community healthcare settings.' }}</p>
                    <center class="mt-2">
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-4 pe-lg-5">
            <div class="card main-font border-0 bg-transparent">
                <center>
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/red-dart-arrow-hitting-target-center-dartboard_91128-1576.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid" class="card-img-top" alt="mission-vision-image">
                </center>
                <div class="card-body">
                    <h2 class="fze-1 text-center font-600">{{ $ovm['top_cards']['items'][2]['title'] ?? 'Our Vision' }}</h2>
                    <p class="fze text-center font-500 mission-vision-text">{{ $ovm['top_cards']['items'][2]['text'] ?? 'To be a globally recognized leader in healthcare skill development, empowering individuals with industry-relevant expertise, fostering innovation in medical education, and bridging the gap between demand and skilled professionals. Our vision is to create a sustainable ecosystem where healthcare professionals are equipped with the necessary competencies to enhance patient care, promote well-being, and contribute to the global healthcare sector.' }}</p>
                    <center>
                        <button class="btn shadow-none border-0 main-font fze">Read More</button>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-5" style="background-color: {{ brand('soft', '#F9EFC8') }}4d;">
        <div class="row px-lg-5">
            <div class="col-md-12 text-center mb-4">
                <h2 class="main-font fw-bold fze-4">Our Mission Pillars</h2>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-graduation-cap fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][0]['title'] ?? 'Quality Skill Development' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][0]['text'] ?? 'To provide world-class skill training in healthcare, ensuring competency-based education and hands-on practice for aspiring professionals.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-handshake fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][1]['title'] ?? 'Industry Collaboration' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][1]['text'] ?? 'To establish strong industry partnerships that facilitate real-world learning, internship opportunities, and employment placements.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-lightbulb fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][2]['title'] ?? 'Innovative Learning Approach' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][2]['text'] ?? 'To integrate modern technology, research-driven curricula, and digital learning methodologies for comprehensive skill enhancement.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-hospital fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][3]['title'] ?? 'Healthcare Accessibility' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][3]['text'] ?? 'To contribute to the healthcare sector by producing highly skilled professionals who can serve in hospitals, clinics, and community healthcare settings.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-globe fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][4]['title'] ?? 'Global Standards' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][4]['text'] ?? 'To align with international healthcare education standards and certifications, making skilled professionals globally competitive.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-users fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][5]['title'] ?? 'Inclusive Education' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][5]['text'] ?? 'To promote accessible learning opportunities for students from diverse backgrounds, including rural and underprivileged communities.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mx-auto">
                <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                    <div class="card-body text-center">
                        <i class="fa-solid fa-chart-line fze-4 mb-3" style="color: #F8CC39;"></i>
                        <h5 class="main-font fw-bold fze">{{ $ovm['pillars']['items'][6]['title'] ?? 'Sustainable Growth' }}</h5>
                        <p class="fze main-font">{{ $ovm['pillars']['items'][6]['text'] ?? 'To continuously upgrade our training programs based on industry trends and healthcare advancements, ensuring long-term career growth for professionals.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('extracss')
    <style>
        #our-vision-mision .step-1 {
            background-image: url('https://img.freepik.com/free-photo/business-strategy-success-target-goals_1421-33.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .card-img-top {
            height: 15vh;
            width: 15vh;
            border-radius: 50%;
            mix-blend-mode: multiply;
        }

        /*Media Query*/
        @media (max-width: 600px) {
            #our-vision-mision .step-1 .text-uppercase {
                padding-top: 15vh !important;
                font-size: 6vh !important;
            }

            .position-absolute {
                position: relative !important;
                top: 0 !important;
                left: 0 !important;
            }

            .w-75 {
                width: 100% !important;
            }

            .col-md-12 {
                margin-top: -6rem !important;
                font-size: 3vh;
            }

        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            let missionvision = $('.mission-vision-text').text().trim();
            let missionvision1 = missionvision.split(/\s+/);
            let wordCount = missionvision1.length;

            if (wordCount > 30) {
                let truncatedText = missionvision1.slice(0, 30).join(" ") + " ...";
                $('.mission-vision-text').text(truncatedText);
            }
        });
    </script>
    @endsection


    <x-Footer />
</x-DefaultLayout>