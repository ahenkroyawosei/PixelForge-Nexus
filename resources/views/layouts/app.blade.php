<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard</title>
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="description" content="" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta property="og:title" content="" />
        <meta property="og:type" content="" />
        <meta property="og:url" content="" />
        <meta property="og:image" content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
 
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{  asset('assets/imgs/people/avatar1.jpg')}}" />
        <!-- Template CSS -->
        <link href="{{ asset('assets/css/main.css?v=1.1') }}" rel="stylesheet" type="text/css" />
       
        
        


    </head>

    <body>
        @auth
        <div class="screen-overlay"></div>

        <!--sidebar-->
        @include('layouts.sidebar')

        <!--header-->
        <main class="main-wrap">
            
           @include('layouts.header')

           @endauth

           @yield('admin_content') 
            <!-- content-main end// -->

            @auth
            <!--footer-->
            @include('layouts.footer')

            @endauth
            
        </main>
       
 
        <script src="{{ asset('assets/js/vendors/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/select2.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/perfect-scrollbar.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/jquery.fullscreen.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/cropper.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/alpine.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/sweetalert2.all.min.js') }}"></script>
      
        <!-- Main Script -->
        <script src="{{ asset('assets/js/main.js?v=1.1') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/js/custom-chart.js') }}" type="text/javascript"></script>
        <!--logout-->
        <script>
    document.getElementById('logoutBtn').addEventListener('click', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    });
</script>
           


</body>
</html>
