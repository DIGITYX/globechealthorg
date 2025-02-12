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
        #dashboard {
            font-family: "Figtree", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
            height: 100vh;
        }

        #dashboard .col-md-2 {
            background-color: #0E261C;
            height: 100vh;
            display: flex;
            justify-content: center;
            z-index: 1;
        }

        #dashboard .col-md-2 .admin-logo {
            height: 100px;
            width: 100px;
        }

        #dashboard .col-md-2 .custom-scroll-design {
            height: 75vh;
            overflow-x: hidden;
            overflow-y: scroll;
        }

        ::-webkit-scrollbar {
            width: 0;
            background-color: transparent;
        }

        #dashboard ul li {
            list-style: none;
            cursor: pointer;
        }

        #dashboard ul {
            padding: 0;
        }

        #dashboard .col-md-10 .admin-floating-menu {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-2 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-3 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-4 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-5 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-6 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-7 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-8 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-9 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-10 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-11 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-12 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-13 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-14 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-15 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-16 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-17 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-18 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-19 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-20 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-21 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-22 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-23 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-24 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }

        #dashboard .col-md-10 .admin-floating-menu-25 {
            height: 88vh;
            background-color: #CA0000;
            width: 250px;
            position: absolute;
            top: 12%;
            padding: 30px;
            text-align: left;
            transition: 0.3s all ease;
            margin-left: -1000px;
        }
    </style>
</head>

<body>
    <section id="dashboard">
        <div class="row" style="--bs-gutter-x: 0rem;">
            <div class="col-md-2">
                <div class="text-left">
                    <div class="d-flex align-items-center mt-5">
                        <img src="{{ asset('assets/images/Brilliaant Logo PNG.png') }}" alt="admin-logo" class="admin-logo me-2">
                        <h5 class="text-light text-capitalize mb-0"><span style="font-size: 30px;">brilliaant</span> <br>career solution</h5>
                    </div>
                    <div class="mt-5 custom-scroll-design ms-4">
                        <ul>
                            <li id="op-1" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-clipboard-user me-3 fs-5"></i>dashboard</li>
                            <li id="op-2" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-screwdriver-wrench me-3 fs-5"></i>web setting</li>
                            <li id="op-4" class="text-light text-capitalize fs-5 pe-3 py-3"><i class="fa-solid fa-envelope-open-text me-3 fs-5"></i>notification & notice</li>
                            <li id="op-5" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-house-user me-3 fs-5"></i>home</li>
                            <li id="op-6" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-address-card me-3 fs-5"></i>about us</li>
                            <li id="op-7" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-hotel me-3 fs-5"></i>services</li>
                            <li id="op-8" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-user-graduate me-3 fs-5"></i>study india</li>
                            <li id="op-9" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-building-circle-check me-3 fs-5"></i>study abroad</li>
                            <li id="op-10" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-building-user me-3 fs-5"></i>study MBBS</li>
                            <li id="op-11" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-seedling me-3 fs-5"></i>refer & earn policy</li>
                            <li id="op-12" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-photo-film me-3 fs-5"></i>header</li>
                            <li id="op-15" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-font-awesome me-3 fs-5"></i>footer</li>
                            <li id="op-17" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-circle-user me-3 fs-5"></i>employee login</li>
                            <li id="op-18" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-clipboard-user me-3 fs-5"></i>student login</li>
                            <li id="op-19" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-user-tie me-3 fs-5"></i>institute student</li>
                            <li id="op-22" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-money-check-dollar me-3 fs-5"></i>payment details</li>
                            <li id="op-23" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-money-bills me-3 fs-5"></i>fee structure</li>
                            <li id="op-13" class="text-light text-capitalize fs-5 pe-5 py-3"><i class="fa-solid fa-circle-exclamation me-3 fs-5"></i>popup settings</li>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="col-md-10" style="position: relative;">
                <div class="all-menu-items">
                    <div class="admin-floating-menu">
                        <ul>
                            <li class="text-capitalize fs-5 text-light">dashboard</li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-2">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-3">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-4">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-5">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-6">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-7">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-8">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-9">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-10">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-11">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-12">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-13">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-14">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-15">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-16">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-17">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-18">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-19">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-20">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-21">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-22">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-23">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-24">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                    <div class="admin-floating-menu-25">
                        <ul>
                            <li class="text-capitalize fs-5 text-light"></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            var menuStates = {};

            // Close all menus
            function closeAllMenus() {
                $('[class^="admin-floating-menu"]').css('margin-left', '-1000px');
                for (var key in menuStates) {
                    menuStates[key] = false;
                }
            }

            // Handle menu clicks
            $('[id^="op-"]').click(function() {
                var menuIndex = $(this).attr('id').split('-')[1];
                var menuKey = 'menuOpen' + menuIndex;
                var menuClass = menuIndex == 1 ? '.admin-floating-menu' : '.admin-floating-menu-' + menuIndex;

                if (menuStates[menuKey]) {
                    closeAllMenus();
                } else {
                    closeAllMenus();
                    $(menuClass).css('margin-left', '0px');
                    menuStates[menuKey] = true;
                }
            });
        });
    </script>


</body>

</html>