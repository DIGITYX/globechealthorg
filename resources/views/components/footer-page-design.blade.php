@include ('header')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        #Ph-D .top-section {
            background-color: #F6A12C;
        }

        #Ph-D .top-section h1 {
            font-size: 60px;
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
        
    </style>
    @yield ('css')
</head>

<body>
    <section id="Ph-D">
        <div class="top-section p-5">
            <h1 class="text-light text-center text-uppercase fw-bold my-3">@yield ('heading')</h1>
        </div>
        <div class="p-5" style="background-color: #F5E5CE; position: relative;">
            <div class="p-5">
                <div class="p-5 mt-5" style="background-color: #F9F5EF; border: 2px solid #7A0202;">
                    @yield ('content')
                </div>
            </div>
        </div>
    </section>
    @yield ('js')
</body>

</html>
@include ('components.img-slider')
@include ('footer')