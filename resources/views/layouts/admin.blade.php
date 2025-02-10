<!DOCTYPE html>
<html lang="ar" dir="rtl" data-nav-layout="vertical" class="" data-header-styles="dark" data-menu-styles="dark" >

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Panel - {{get_setting('website_title')}} </title>
    <meta name="robots" content="no index,no follow">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/'.get_setting('logo'))}}">
   
    <!-- Style Css -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css?v=1.7')}}">
    <link rel="stylesheet" href="{{asset('assets/css/simplebar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/nano.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/sweetalert2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css?v=0.001')}}">
    <link rel="stylesheet" href="{{asset('assets/css/notifications.css')}}">
    @stack('css')
    <!-- Main JS -->
    <link rel="stylesheet" href="{{asset('assets/css/custom.css?v=2.34')}}">
</head>

<body class="">
    <script>
  
    (function() {

    let onpageLoad = localStorage.getItem("theme") || "";
    if (onpageLoad != '') {
        let element = document.querySelector("html");
        element.classList.add(onpageLoad);
    }
    
    })();

    function themeToggle() {
        let element = document.querySelector("html");
        element.classList.toggle("dark");

        let theme = localStorage.getItem("theme");
        if (theme && theme === "dark") {
            localStorage.setItem("theme", "");
        } else {
            localStorage.setItem("theme", "dark");
        }
    }
    </script>
    <!-- SWITCHER -->

    <div class="page">

        @include("layouts.admin.menu")

        <div class="content">
            <div class="main-content">
                <div class="block justify-between page-header md:flex">
                </div>
           
                @yield('content')
            </div>
        </div>
        
    </div>
    
    <!-- Back To Top -->
    <div class="scrollToTop">
    <span class="arrow"><i class="ri-arrow-up-s-fill text-xl"></i></span>
</div>
    
<div id="responsive-overlay"></div>
         
<!-- Simplebar JS -->
<script src="{{asset('assets/js/popper.min.js')}}"></script>
<script src="{{asset('assets/js/defaultmenu.js')}}"></script>
<script src="{{asset('assets/js/sticky.js')}}"></script>
<script src="{{asset('assets/js/preline.js')}}"></script>
<script src="{{asset('assets/js/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="{{asset('assets/js/sweetalert2.min.js')}}"></script>
<script src="{{asset('assets/js/dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/notifications.js')}}"></script>
<script src="{{asset('assets/js/custom.js?v=2.6')}}"></script>
@stack('js')
<script>
    $('html').on('change','.change_data_status',function(){
    var checked = $(this).is(":checked") ? 'active' : 'inactive';
      $.ajax({
              url: '{{route('admin.change_data_status')}}',
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data: {
                "_token": "{{ csrf_token() }}",
                model : $(this).data('model'),
                id : $(this).data('id'),
                type : checked
              },
              success: function(response) {
              },
              error: function(response) {
              }
          });
    });     
</script>
</body>

</html>

    