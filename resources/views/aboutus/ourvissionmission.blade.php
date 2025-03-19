<x-DefaultLayout subheading="Our Vision Mission">
    <x-Navbar />
    <div id="our-vision-mision">
        <div class="container-fluid px-0" style="height: 100vh;">
            <div class="step-1 h-100 d-flex flex-column justify-content-center align-items-center">
                <h1 class="fw-bold" style="color: #FBD13A; font-size: 65px;">Our vision &<br> Mission</h1>
            </div>
        </div>
    </div>
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h1>What is serif?</h1>
            <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. <br> numquam cupiditate dolore possimus alias! Laudantium, magnam animi! Fugit eius quos voluptatibus natus unde?<br> Et temporibus obcaecati iusto veniam officia atque!</p>
        </div>
    </div>
    @section('extracss')
    <style>
        #our-vision-mision .step-1 {
            background-image: url('https://img.freepik.com/free-photo/portrait-business-people-worker-team-outside_1150-2596.jpg?t=st=1742374393~exp=1742377993~hmac=029d9c07c41f3f9f6d1bb8c1c3cd8463fa98d240343a2e8c0d84cc1238d9a5f3&w=900');
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }
        #our-vision-mision .card-body{
            position: absolute;
        }
    </style>
    @endsection

    <x-Footer />
</x-DefaultLayout>