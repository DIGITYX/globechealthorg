<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brilliaant Career Solution</title>

    <!-- favicon start -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/Brilliaant Logo PNG.png') }}">
    <!-- favicon end -->

    <!-- bootstrap css cdn start -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- bootstrap css cdn end -->

    <!-- fontawesome cdn start -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- fontawesome cdn end -->

    <!-- google font link start -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- google font link end -->

    <!-- jquery ui css link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/themes/base/jquery-ui.min.css" integrity="sha512-F8mgNaoH6SSws+tuDTveIu+hx6JkVcuLqTQ/S/KJaHJjGc8eUxIrBawMnasq2FDlfo7FYsD8buQXVwD+0upbcA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        #form-page {
            height: 100vh;
            width: 100vw;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, rgba(28, 90, 5, 1) 0%, rgba(96, 199, 187, 1) 100%);
        }

        #form-page * {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
        }

        #form-page .Form {
            height: 600px;
            width: 700px;
            border-radius: 25px;
        }
    </style>

</head>

<body id="form-page">
    <form action="{{route('authinticate')}}" method="POST" class="Form shadow p-5" style="background-color: #f7f7f7;">
        @csrf
        <h2 class="text-uppercase text-center my-4 fw-bold fs-1" style="color: #CA0000;">admin login</h2>
        <div class="my-4">
            <label id="email" class="form-label fs-4" style="font-weight: 500; color: #CA0000;">Email Address</label>
            <input name="email" type="text" class="form-control fs-4 ps-2 py-2" style="color: #CA0000;" id="email" value="{{old('email')}}">
            <span class="text-danger fw-bold fst-italic">@error('email'){{$message}}@enderror</span>
        </div>
        <div class="mb-5">
            <label for="pass" class="form-label fs-4" style="font-weight: 500; color: #CA0000;">Password</label>
            <input name="password" type="password" class="form-control fs-4 ps-2 py-2" style="color: #CA0000;" id="pass" value="{{old('password')}}">
            <span class="text-danger fw-bold fst-italic">@error('password'){{$message}}@enderror</span>
        </div>
        <center>
            <button type="submit" class="btn btn-outline-success text-capitalize fs-5 px-3 py-2">Submit</button>
        </center>
        <center>
            <p class="fs-5 mt-4 fs-3" style="color: #CA0000;"><a style="color: #CA0000;" href="{{route('admin-pannel')}}"><i class="bi bi-plugin me-2 fs-3"></i></a>or<a style="color: #CA0000;" href="{{url('/')}}"><i class="bi bi-house-add ms-2 fs-3"></i></a></p>
        </center>
    </form>
</body>

</html>