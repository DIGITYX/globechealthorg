<x-DefaultLayout>
    <x-Navbar />
    <div id="directormessage">
        <div class="container-fluid h-100 d-flex justify-content-center align-items-center">
            <div>
                <h1 class="fw-bold main-font" style="font-size: 30px; font-size: 13vh; text-shadow: 2px 2px #7a02028a;">Director Message</h1>
            </div>
        </div>
    </div>
    <div id="directorinfo">
        <div class="container-fluid p-5">
            <div class="row">
                <div class="col-md-4">
                    <div class="w-50">
                        <p class="fze main-font text-center p-2 shadow rounded-pill text-uppercase font-500"><i class="bi bi-chat-right-dots-fill me-2"></i>director's message</p>
                    </div><br>
                    <div class="d-block">
                        <h2 class="text-capitalize main-font fze-1 font-600">introduction to the best institute in kolkata!</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <p class="text-capitalize fze main-font">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi dignissimos, architecto nemo rem officiis placeat consectetur, quia temporibus eum eaque delectus provident consequatur autem totam cupiditate voluptatem reprehenderit illum molestiae.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <p class="text-capitalize fze main-font">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi dignissimos, architecto nemo rem officiis placeat consectetur, quia temporibus eum eaque delectus provident consequatur autem totam cupiditate voluptatem reprehenderit illum molestiae.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="directorinfo-product">
        <div class="container-fluid p-5 pt-3">
            <div class="row">
                <div class="col-md-4 px-2">
                    <div class="card border-0 shadow-sm bg-transparent rounded-pill">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://img.freepik.com/free-photo/best-price-offer-promotion-commerce-marketing-concept_53876-125395.jpg?t=st=1742534131~exp=1742537731~hmac=fe6be39672af7d93ab4077351942c97539961d04a1a7c013dc1c30af77e06047&w=740" class="img-fluid rounded" alt="Best-price">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Bridging Education & Expertise</h5>
                                    <p class="card-text">The healthcare sector is rapidly evolving, demanding skilled individuals who can contribute effectively to patient care and medical advancements. At GAHSC, we bridge the gap between academic learning and practical expertise through our high-quality vocational training programs. Our diverse range of courses, from nursing assistance to advanced medical technology, ensures that learners gain the necessary competencies to excel in the healthcare industry..</p>
                                    <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2">
                    <div class="card border-0 shadow-sm bg-transparent rounded-pill">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="..." class="img-fluid rounded-start" alt="...">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Job-Ready Empowerment</h5>
                                    <p class="card-text">Our mission is to empower students with hands-on training, modern infrastructure, and expert mentorship. With affiliations to top healthcare institutions and real-world exposure through internships and practical training, we prepare candidates to be job-ready from day one</p>
                                    <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-2">
                    <div class="card border-0 shadow-sm bg-transparent rounded-pill">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="..." class="img-fluid rounded-start" alt="...">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Healthcare Revolution</h5>
                                    <p class="card-text">We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.</p>
                                    <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('extracss')
    <style>
        #directormessage {
            height: 100vh;
        }

        #directormessage .container-fluid {
            background-image: url("https://img.freepik.com/free-photo/leader-authority-boss-coach-director-manager-concept_53876-133859.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042");
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>