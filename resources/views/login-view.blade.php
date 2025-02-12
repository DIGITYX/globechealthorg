<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- bootstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- favicon start -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/Brilliaant Logo PNG.png') }}">
    <!-- favicon end -->
    <title>Brilliaant Career Solution</title>

    <style>
        #login-view .main-view .anchor-cstm a {
            text-decoration: none;
            height: 72px;
            width: 300px;
        }

        #login-view {
            background: linear-gradient(135deg, rgba(28, 90, 5, 1) 0%, rgba(96, 199, 187, 1) 100%);
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Figtree", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
        }

        #login-view .main-view {
            height: 75vh;
            width: 80vw;
            background: linear-gradient(10deg, rgba(237, 224, 252, 1) 0%, rgba(255, 255, 255, 1) 72%);
            border-radius: 20px;
            border: 10px solid #fff;
        }

        #login-view .col-md-7 {
            border-left: 4px solid #4E190E;
        }

        #login-view .main-view .row {
            --bs-gutter-x: 0rem;
        }
    </style>


</head>

<body id="login-view">

    <!-- form start -->
    <section class="main-view">
        <div class="row p-5">
            <div class="col-md-5" style="padding-right: 30px;">
                <img class="mt-3" src="{{ asset('assets/images/Brilliaant Logo PNG.png') }}" alt="logo" style="height: 120px; border: 2px solid #4E190E; border-radius: 50%;">
                <div class="mt-5">
                    <h1 class="text-capitalize lh-base fw-bold" style="color: #1C5A05; font-size: 50px;"><span style="color: #CA0000;">brilliaant</span> <br>career solution</h1>
                    <p class="fs-5 mt-3" style="font-weight: 500; color: #1C5A05;">Brilliaant Career Solution is a leading educational service provider in India and Abroad.</p>
                    <div class="d-flex justify-content-start align-items-center mt-5">
                        <a class="px-3 py-2 text-light me-2" style="border-radius: 10px; background-color: #0072b1;" href="https://www.linkedin.com/company/brilliaantcs/?originalSubdomain=in" target="_blank"><i class="fa-brands fa-linkedin-in fs-4"></i></a>
                        <a class="px-3 py-2 text-light me-2" style="border-radius: 10px; background-color: #1877F2;" href="https://www.facebook.com/brilliaantcs" target="_blank"><i class="fa-brands fa-facebook fs-4"></i></a>
                        <a class="px-3 py-2 text-light me-2" style="border-radius: 10px; background-color: #25D366;" href="https://wa.me/9477008515" target="_blank"><i class="fa-brands fa-whatsapp fs-4"></i></a>
                        <a class="px-3 py-2 text-light me-2" style="border-radius: 10px; background-color: #405DE6;" href="https://www.instagram.com/brilliaantcs/" target="_blank"><i class="fa-brands fa-instagram fs-4"></i></a>
                        <a class="px-3 py-2 text-light me-2" style="border-radius: 10px; background-color: #1DA1F2;" href="https://x.com/brilliaantcs" target="_blank"><i class="fa-brands fa-twitter fs-4"></i></a>
                    </div>
                </div>

            </div>
            <div class="col-md-7 pe-5 pb-3" style="padding-left: 80px;">
                <h2 class="text-capitalize" style="color: #4E190E;">welcome to login pannel!</h2>
                <h5 class="text-capitalize mt-2 fs-5" style="color: #4E190E;">start your journey</h5>
                <div class="mt-5 d-flex align-items-center justify-content-start anchor-cstm">
                    <div>
                        <div class="d-flex mb-4">
                            <a href="{{route('loginid')}}" class="text-capitalize text-center pt-3 fs-3 me-5" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-user-secret me-3"></i>admin login</a>
                            <a href="#" class="text-capitalize text-center pt-3 fs-3 me-5" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-clipboard-user me-3"></i>employee login</a>
                        </div>
                        <div class="d-flex mb-4">
                            <a href="#" class="text-capitalize text-center pt-3 fs-3 me-5" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-graduation-cap me-3"></i>student login</a>
                            <a href="#" class="text-capitalize text-center pt-3 fs-3 me-5" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-building-columns me-3"></i>institute login</a>
                        </div>
                        <div class="d-flex">
                            <a href="#" class="text-capitalize text-center pt-3 fs-3 me-5" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-users-viewfinder me-3"></i>associate login</a>
                        </div>
                    </div>
                </div>
                <div class="d-flex mt-5">
                    <p class="text-capitalize text-center px-5 py-3 fs-3 me-3 mb-0" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;">
                        <span id="date" class="me-2"></span><span id="time"></span>
                    </p>
                    <a href="{{url('/')}}" class="text-capitalize text-center text-decoration-none px-4 py-3 fs-3" style="background-color: #F8F4FE; border-radius: 50px; color: #4E190E;"><i class="fa-solid fa-plane-departure me-3"></i>home</a>
                </div>
            </div>
        </div>
    </section>
    <!-- form end -->

    <!-- bootstrap js link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<script>
    function updateDateTime() {
        const now = new Date();

        // Get date components
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0'); // Add leading zero
        const day = String(now.getDate()).padStart(2, '0'); // Add leading zero

        // Get day of the week and day of the week name
        const daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        const dayOfWeek = daysOfWeek[now.getDay()];

        // Get time components
        let hours = now.getHours();
        const minutes = String(now.getMinutes()).padStart(2, '0'); // Add leading zero
        const seconds = String(now.getSeconds()).padStart(2, '0'); // Add leading zero

        // Determine AM or PM
        const amPm = hours >= 12 ? 'Pm' : 'Am';

        // Convert hours from 24-hour to 12-hour format
        hours = hours % 12;
        hours = hours ? hours : 12; // Handle midnight (0 hours)

        // Format hours with leading zero if necessary
        hours = String(hours).padStart(2, '0');

        // Update the HTML elements
        document.getElementById('date').textContent = `${dayOfWeek}, ${day}`;
        document.getElementById('time').textContent = `(${hours}:${minutes}:${seconds} ${amPm})`;
    }

    // Initial call to display date and time immediately
    updateDateTime();

    // Update every second
    setInterval(updateDateTime);
</script>

</html>