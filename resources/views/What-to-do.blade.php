@include ('header')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        #what-should .top-section {
            background-color: #F6A12C;
        }

        #what-should .top-section h1 {
            font-size: 60px;
        }

        #what-should .ui-widget-content {
            background-color: transparent;
        }

        #what-should .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            background-color: #7A0202;
            color: #fff;
        }

        #what-should .ui-tabs .ui-tabs-nav {
            padding: 0px;
        }
    </style>
</head>

<body>
    <section id="what-should">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">what should you do?</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    <h2 class="text-start fw-bold" style="color: #7A0202;">Embrace Your Uniqueness: Discover the Path That Fits You Perfectly</h2>
                    <p class="fs-5 mt-4" style="color: #7A0202;">Why should we worry about being a square peg in a round hole? If guided properly, you can find your best fit on your own. Everyone is unique in their own way, just like everybody else. You need to find your calling, what motivates you, excites you, makes you get out of the bed early in the morning. If you are one of those, still thinking what to do after school, what career to choose, what path to walk on, then go after a career that best fits your personality and goes with your style. Only then will you be able to achieve something extraordinary in that field. You will be able to prove yourself in this life.
                    </p>
                    <div class="mt-5" id="tabs">
                        <ul>
                            <li><a id="tab-op-1" class="fs-5 text-capitalize" href="#tabs-1">our focus</a></li>
                            <li><a class="fs-5 text-capitalize" href="#tabs-2">our aim</a></li>
                        </ul>
                        <div style="background-color: #f6a12c66;" id="tabs-1">
                            <p class="fs-5" style="color: #7A0202;">Education, the one necessity that cannot be avoided at any cost. Having a graduation degree is what is expected at least from any student who aspires to make a strong career. Often everyone is confused about how to make a good career, what to choose, what not to pursue, how to walk on that thin line between a good career with broad scope and a career in one’s own interests. This is where career counselling comes into the picture.</p>
                        </div>
                        <div style="background-color: #f6a12c66;" id="tabs-2">
                            <p class="fs-5" style="color: #7A0202;">The main aim of career counselling is to help students choose a field that is in tune with their skills and their job expectations. Thus, with the help of career counselling, most candidates end up choosing the right career and perform their level best, which ultimately helps them succeed.</p>
                        </div>
                    </div>
                    <div class="d-flex mt-5">
                        <a href="" class="btn btn-outline-danger fs-5 px-3 py-2" style="border-radius: 0px;">Learn More</a>
                        <a href="" class="btn text-capitalize fs-5 px-3 py-2 ms-3" style="color: #7A0202;"><i class="fa-solid fa-pause me-3"></i>watch video</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.img-slider')

    <script>
        $(document).ready(function() {
            $('#tabs').tabs({
                collapsible: true,
                show: {
                    effect: "slideDown",
                    duration: 500
                },
                hide: {
                    effect: "slideUp",
                }
            });
            $('#tabs').css({
                'border': '1px solid #7A0202',
                'padding': '5px',
            });
        });
    </script>
</body>

</html>




@include ('footer')