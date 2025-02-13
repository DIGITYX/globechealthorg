<x-DefaultLayout>
    <x-Navbar />
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @endsection
    @section('extracss')
    <style>
        /* main content */
        #main-content {
            height: 100vh;
            width: 100%;
        }

        #main-content .swiper {
            width: 100%;
            height: 100%;
        }

        #main-content .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #main-content .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content">
        <div class="swiper main-content-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">Slide 1</div>
                <div class="swiper-slide">Slide 2</div>
                <div class="swiper-slide">Slide 3</div>
                <div class="swiper-slide">Slide 4</div>
                <div class="swiper-slide">Slide 5</div>
                <div class="swiper-slide">Slide 6</div>
                <div class="swiper-slide">Slide 7</div>
                <div class="swiper-slide">Slide 8</div>
                <div class="swiper-slide">Slide 9</div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </main>
    {{--main content end--}}
    <x-Footer />
    @section('extrajscdns')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            var swiper = new Swiper(".main-content-slider", {
                cssMode: true,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                },
                mousewheel: true,
                keyboard: true,
            });
        });
    </script>
    @endsection
</x-DefaultLayout>