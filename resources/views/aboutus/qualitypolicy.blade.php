<x-DefaultLayout subheading="Our Facilities">
    @php($qp = \App\Models\AboutUsContent::page('quality-policy'))
    @php($qpParas = preg_split('/\n\s*\n/', trim($qp['intro']['body'] ?? '')))
    <x-Navbar />
    {{--Our QualityPolicy Start--}}
    <main id="quality-policy">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center h-100">
            <div>
                <h1 style="text-shadow:2px 2px  {{ brand('primary', '#7a0202') }}8a; font-size: 10vh;" class="fw-bold text-uppercase text-center main-font">Quality Policy</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="#">About Us</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">Quality Policy</li>
                    </ol>
                </nav>
            </div>
        </div>
    </main>
    {{--Our QualityPolicy End--}}

    {{--Our QualityPolicy Info Start--}}
    <section id="quality-policy-info">
        <div class="container-fluid">
            <div class="row m-5 align-items-center">
                <div class="col-md-6">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/standard-quality-control-collage_23-2149631009.jpg?t=st=1743505299~exp=1743508899~hmac=4e72ae65a2167ce30e6035c55ae731807650bf3aebba28d23b5d976b0ff4d900&w=900" alt="" class="single-img px-3">
                </div>
                <div class="col-md-6 px-3">
                    <h1 class="main-font fw-bold text-uppercase fze-4 pb-3">{{ $qp['intro']['title'] ?? ('Quality Policy of ' . org_name('Globe Allied Healthcare Skill Council') . '') }}</h1>
                    @foreach($qpParas as $qpPara)
                    <p class="main-font  fze pb-3">{{ $qpPara }}</p>
                    @endforeach
                    <button class="btn rounded-pill web-btn-3 fze fw-bold text-capitalize">view more</button>
                </div>
            </div>
        </div>
    </section>
    {{--Our QualityPolicy Info End--}}

    {{--Our QualityPolicy product Start--}}
    <section id="quality-policy-product" style="background-color: {{ brand('soft', '#F9EFC8') }};">
        <div class="container-fluid">
            <div class="row p-3 align-items-center">
                <div class="col-md-4 pe-3 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/standard-quality-control-collage-concept_23-2149595838.jpg?t=st=1743505098~exp=1743508698~hmac=708b4abe435b6397ffb4937f8e9f1fd0a417fec28ab5570a171755b839cb1989&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-center fze-1 pb-3">{{ $qp['points']['items'][0]['title'] ?? 'Skill-Based Learning' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][0]['text'] ?? 'Ensure industry-aligned curriculum that focuses on practical, hands-on training. Regular updates to course content based on advancements in medical science and technology.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pe-3 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/front-view-business-man-looking-charts_23-2148763828.jpg?t=st=1743505273~exp=1743508873~hmac=9455fbae601ec67c37abe9a59fa474dbd870115f6422f584460129f37d9c30f5&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">{{ $qp['points']['items'][1]['title'] ?? 'Expert Faculty' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][1]['text'] ?? 'Engage highly qualified medical educators and industry experts. Continuous professional development for trainers to maintain teaching excellence.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/standard-quality-control-collage_23-2149631009.jpg?t=st=1743505299~exp=1743508899~hmac=4e72ae65a2167ce30e6035c55ae731807650bf3aebba28d23b5d976b0ff4d900&w=900" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">{{ $qp['points']['items'][2]['title'] ?? 'Modern Training Facilities' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][2]['text'] ?? 'Provide modern training facilities, including simulation labs, medical equipment, and e-learning platforms. Maintain hygienic, safe, and well-equipped learning environments.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pe-3 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/standard-quality-control-collage-concept_23-2149595838.jpg?t=st=1743505098~exp=1743508698~hmac=708b4abe435b6397ffb4937f8e9f1fd0a417fec28ab5570a171755b839cb1989&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-center fze-1 pb-3">{{ $qp['points']['items'][3]['title'] ?? 'Continuous Improvement' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][3]['text'] ?? 'Implement a quality management system (QMS) for regular audits and improvements. Gather student feedback and employer insights to enhance training effectiveness.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pe-3 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/front-view-business-man-looking-charts_23-2148763828.jpg?t=st=1743505273~exp=1743508873~hmac=9455fbae601ec67c37abe9a59fa474dbd870115f6422f584460129f37d9c30f5&w=996" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">{{ $qp['points']['items'][4]['title'] ?? 'Regulatory Compliance' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][4]['text'] ?? 'Adhere to national healthcare education standards and regulatory requirements. Maintain compliance with health and safety protocols for practical training.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 h-100" style="background-color: #fff;">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/standard-quality-control-collage_23-2149631009.jpg?t=st=1743505299~exp=1743508899~hmac=4e72ae65a2167ce30e6035c55ae731807650bf3aebba28d23b5d976b0ff4d900&w=900" alt="" class="three-img rounded-circle">
                            </div>
                            <h1 class="main-font fw-bold text-uppercase fze-1 pb-3 text-center">{{ $qp['points']['items'][5]['title'] ?? 'Ethical & Professional Values' }}</h1>
                            <p class="main-font fze pb-3">{{ $qp['points']['items'][5]['text'] ?? 'Promote a culture of integrity, responsibility, and patient safety. Emphasize professional ethics and compassionate healthcare practices.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Our QualityPolicy product End--}}


    {{--Our QualityPolicy Additional Content Start--}}
    <section id="quality-policy-student" class="py-5">
        <div class="container-fluid">
            <div class="row px-lg-5">
                <div class="col-md-12 text-center mb-4">
                    <h2 class="main-font fw-bold fze-4">{{ $qp['student']['title'] ?? 'Student-Centric Approach' }}</h2>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="main-font fw-bold fze"><i class="fa-solid fa-user-graduate me-2" style="color: #F8CC39;"></i>{{ $qp['student_cards']['items'][0]['title'] ?? 'Interactive Learning' }}</h5>
                            <p class="main-font fze">{{ $qp['student_cards']['items'][0]['text'] ?? 'Encourage interactive learning, critical thinking, and problem-solving skills among students.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="main-font fw-bold fze"><i class="fa-solid fa-briefcase me-2" style="color: #F8CC39;"></i>{{ $qp['student_cards']['items'][1]['title'] ?? 'Career Counseling' }}</h5>
                            <p class="main-font fze">{{ $qp['student_cards']['items'][1]['text'] ?? 'Provide career counseling and placement assistance to ensure employability and professional growth.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--Our QualityPolicy Additional Content End--}}

    {{--Our Facilities QualityPolicy  CSS Start--}}
    <style>
        #quality-policy {
            height: 100vh;
        }

        #quality-policy .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/front-view-business-man-looking-charts_23-2148763828.jpg?t=st=1743505273~exp=1743508873~hmac=9455fbae601ec67c37abe9a59fa474dbd870115f6422f584460129f37d9c30f5&w=996");
            background-size: cover;
            background-repeat: no-repeat;
        }

        #quality-policy-info .single-img {
            width: 100%;
            height: 40vh;
        }
        #quality-policy-product .three-img {
            width: 15vh;
            height: 15vh;
            object-fit: fill;
            margin-bottom: 2vh;
        }
    </style>
    {{--Our Facilities QualityPolicy  CSS END--}}


    <x-Footer />
</x-DefaultLayout>