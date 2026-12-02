<x-LoginLayout pagename="center">
    @section('extracss')
    <style>
        #center {
            height: 100vh;
            width: 100%;
            background-color: {{ brand('soft', '#F9EFC8') }};
        }
    </style>
    @endsection

</x-LoginLayout>
