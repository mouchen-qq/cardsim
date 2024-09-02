<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{(App::isLocale('ar') ? 'rtl' : 'ltr')}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | @endif {{get_setting('website_title')}}</title>
    <link rel="shortcut icon" href="{{asset('assets/images/'.get_setting('logo'))}}">
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
 
     <link href="{{ asset('build/assets/app-f1e63994.css') }}" rel="stylesheet">
    <script>
     (function(){let onpageLoad=localStorage.getItem("theme")||"";if(onpageLoad!=''){let element=document.querySelector("html");element.classList.add(onpageLoad)}})();function themeToggle(){document.querySelector(".darkmode-button").classList.toggle("dark");let element=document.querySelector("html");element.classList.toggle("dark");let theme=localStorage.getItem("theme");if(theme&&theme==="dark"){localStorage.setItem("theme","")}else{localStorage.setItem("theme","dark")}}
     
     tailwind.config = {
        darkMode: 'class',
        theme: {
            container: {
                center: true,
                padding: {
                DEFAULT: '1rem',
                sm: '2rem',
                lg: '4rem',
                xl: '5rem',
                '2xl': '6rem',
                },
            },
            fontFamily: {
                'tajawal': ['Tajawal'],
                'poppins': ['Poppins'],
            },
        },
    }
    </script>
</head>
<body class="bg-white dark:bg-gray-800 font-tajawal">
    <style>
        .bg-indigo-500{
            background-color: {{get_setting('website_color')}}
        }
        .text-indigo-500{
            color: {{get_setting('website_color')}}
        }
        .border-indigo-500{
            border-color: {{get_setting('website_color')}} !important;
        }
     
        .show {
            display: block;
        }
        
    </style>
    <div id="app">
        <main class="">
            @yield('content')
        </main>
    </div>
@stack('js')
<script src="{{asset('assets/app.js?v=1.06')}}"></script>
@if (get_setting('enable_google_sign_in') == 'active')
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <div id="g_id_onload" 
    data-client_id="{{config('services.google.client_id')}}" 
    data-login_uri="{{route('logins.post')}}" 
    data-_token="{{csrf_token()}}" 
    data-method="post"
    data-ux_mode="redirect"
    data-auto_prompt="true">      
    </div>
@endif
<script src="//code.tidio.co/t2knshb5mxwbslzbzgf7pe1bhejymjas.js" async></script>
</body>
</html>
