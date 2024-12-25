<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{(App::isLocale('ar') ? 'rtl' : 'ltr')}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="no index,no follow">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | @endif {{get_setting('website_title')}}</title>
    <link rel="shortcut icon" href="{{asset('assets/images/'.get_setting('logo'))}}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
  @stack('css')
   
   <link href="{{ asset('build/assets/app-5a9d4089.css') }}" rel="stylesheet">
   <script>
     (function(){let onpageLoad=localStorage.getItem("theme")||"";if(onpageLoad!=''){let element=document.querySelector("html");element.classList.add(onpageLoad)}})();function themeToggle(){document.querySelector(".darkmode-button").classList.toggle("dark");let element=document.querySelector("html");element.classList.toggle("dark");let theme=localStorage.getItem("theme");if(theme&&theme==="dark"){localStorage.setItem("theme","")}else{localStorage.setItem("theme","dark")}}     
  </script>
</head>
<body class="bg-gray-50 font-tajawal dark:bg-gray-900 ">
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
        .status-tabs .active, 
        .status-tabs > div:hover {
            background: {{get_setting('website_color')}} !important;
        }
        .show {
            display: block;
        }
    </style>
    <!-- Navbar -->
    <nav class="fixed z-10 w-full top-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-600">
        <div class="container mx-auto">
            <div class="flex flex-wrap items-center justify-between mx-auto py-3">
                <a href="{{url('/')}}" class="flex items-center">
                    <img src="{{asset('assets/images/'.get_setting('logo'))}}" class="h-8 block dark:hidden" alt=" Logo">
                    <img src="{{asset('assets/images/'.get_setting('darklogo'))}}" class="h-8 hidden dark:block" alt=" Logo">
                </a>    
                <div class="items-center justify-between">
                    <ul class="flex flex-row items-center" >
                        <li class="relative mr-3 md:mr-5">
                            <div class="dropdown flex duration-500 group cursor-pointer"> 
                                <img class="w-8 relative bottom-0 duration-500 group-hover:bottom-1 group-hover:duration-500" src="{{user_level()['current']->image_url}}" alt="level icon">
                            </div>
                            <div class="hidden absolute w-52 right-0 md:left-2/4 md:right-auto md:-translate-x-2/4 bg-white dark:bg-gray-700 top-11 p-1 shadow-lg rounded-2xl">
                                <div class="progressbar relative" style="--num:{{user_level()['progress']}};--num2:{{user_level()['safetly']}};--clr:red">
                                   
                                    <div class="safety-target"></div>
                                    <div class="content">
                                        <img src="{{user_level()['current']->image_url}}" alt="level icon">
                                    </div>
                                    <div class="dot"></div>
                                    <svg>
                                        <linearGradient id="GradientColor">
                                            @if (user_level()['progress'] >= user_level()['safetly'])
                                                <stop offset="0%" stop-color="#38e13f" />
                                                <stop offset="100%" stop-color="#38e13f" />
                                            @else
                                                <stop offset="0%" stop-color="#ff4f21" />
                                                <stop offset="100%" stop-color="#ff016b" />
                                            @endif
                                            
                                        </linearGradient>
                                        <circle cx="70" cy="70" r="70" stroke-linecap="round"/> 
                                     
                                        <circle cx="70" cy="70" r="70" stroke-linecap="round" />
                                        
                                    </svg>
                                </div>
                                <h4 class="text-center text-2xl font-semibold dark:text-gray-300 text-red-500">{{user_level()['current']->name}}</h4>
                                <div class="mb-3 text-center flex items-center justify-center">
                                    <span class="ml-1 text-sm font-medium text-green-700 dark:text-gray-300"  >({{user_level()['current']->low_target}})</span>
                                    <span class="text-lg font-medium text-gray-600 dark:text-gray-300">{{num_s(auth()->user()->level_score) . '/' . user_level()['current']->target}} </span>
                                </div>
                                <a href="#" class="show_level_info block md:m-3 text-white bg-gray-900 hover:bg-gray-800 focus:ring-gray-300 font-medium rounded-full text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">المزيد من التفاصيل</a>
                            </div>
                        </li>
                        @if (get_all_currencies()->count() > 0)
                            <li class=" mr-3 md:mr-5 relative">
                                <button class="dropdown p-2 border border-gray-300 rounded-md flex items-center">
                                    <svg class="w-4 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                    </svg>
                                    <span class="font-medium dark:text-gray-300">{{auth()->user()->becurrency->short ?? 'USD'}}</span>
                                    
                                </button>
                                <div class="this_dropdown hidden md:absolute fixed md:w-20 md:mx-0 mx-3 left-0 md:top-11 top-16 md:right-auto right-0 bg-white dark:bg-gray-700 shadow-lg rounded-md">
                                    <ul class="text-center">
                                        @foreach (get_all_currencies() as $currency)
                                            <li class="p-2 cursor-pointer hover:bg-slate-50 dark:text-gray-300"><a href="{{route('user.set_currency',$currency->short)}}">{{$currency->short}}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif
                        <li class="mr-3 md:mr-5 darkmode-button">
                            <button id="switch" onclick="themeToggle()">
                                <div class="mode"></div>
                            </button>
                        </li>
                        <li class="mr-3 md:mr-5 relative">
                            <a href="#" class="dropdown make_all_read block rounded-md relative bottom-0 duration-500 hover:bottom-1 hover:duration-500"  > 
                                @if (auth()->user()->unReadNotifications()->count() > 0)
                                    <span class="block w-2 h-2 rounded-full absolute top-0 right-1 bg-rose-500"></span>
                                @endif
                                
                                <svg  class="w-7 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path>
                                  </svg>
                            </a>
                            <div class="this_dropdown hidden md:absolute fixed md:w-80 md:mx-0 mx-3 left-0 md:top-9 top-16 md:right-auto right-0 bg-white dark:bg-gray-700  p-1 shadow-lg rounded-2xl">
                                <div class="flex items-center p-2">
                                    <span class="mb-1 text-sm font-semibold text-gray-900 dark:text-white">الإشعارات</span>
                                    <button type="button" class="close_this mr-auto -my-1.5  justify-center items-center flex-shrink-0 text-gray-400 hover:text-gray-900 rounded-lg  p-1.5 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white " data-dismiss-target="#toast-notification" aria-label="Close">
                                        <span class="sr-only">Close</span>
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                        </svg>
                                    </button>
                                </div>
                                <ul class="">
                         
                                    @if (count(get_user_notification()) > 0)
                                        @foreach (get_user_notification() as $notif)
                                            <li class="p-2 border-b  border-gray-300 dark:border-gray-500 last:border-b-0 @if ($notif->read_at == null) bg-gray-50 dark:bg-gray-600 @endif">
                                                <div class="flex items-center">
                                                    <div class="relative inline-block shrink-0">
                                                        <img class="w-12 h-12 rounded-full" src="{{ $notif->data['image'] }}" alt="Jese Leos image"/>
                                                        @if ($notif->data['status'] == 'completed')
                                                            <span class="absolute bottom-0 right-0 inline-flex items-center justify-center w-6 h-6 bg-green-500 rounded-full">
                                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                                    <path d="M7.493 18.75c-.425 0-.82-.236-.975-.632A7.48 7.48 0 016 15.375c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 012.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 00.322-1.672V3a.75.75 0 01.75-.75 2.25 2.25 0 012.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 01-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 00-1.423-.23h-.777zM2.331 10.977a11.969 11.969 0 00-.831 4.398 12 12 0 00.52 3.507c.26.85 1.084 1.368 1.973 1.368H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 01-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227z"></path>
                                                                </svg>
                                                                <span class="sr-only">Message icon</span>
                                                            </span>
                                                        @else
                                                            <span class="absolute bottom-0 right-0 inline-flex items-center justify-center w-6 h-6 bg-red-600 rounded-full">
                                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                                    <path d="M15.73 5.25h1.035A7.465 7.465 0 0118 9.375a7.465 7.465 0 01-1.235 4.125h-.148c-.806 0-1.534.446-2.031 1.08a9.04 9.04 0 01-2.861 2.4c-.723.384-1.35.956-1.653 1.715a4.498 4.498 0 00-.322 1.672V21a.75.75 0 01-.75.75 2.25 2.25 0 01-2.25-2.25c0-1.152.26-2.243.723-3.218C7.74 15.724 7.366 15 6.748 15H3.622c-1.026 0-1.945-.694-2.054-1.715A12.134 12.134 0 011.5 12c0-2.848.992-5.464 2.649-7.521.388-.482.987-.729 1.605-.729H9.77a4.5 4.5 0 011.423.23l3.114 1.04a4.5 4.5 0 001.423.23zM21.669 13.773c.536-1.362.831-2.845.831-4.398 0-1.22-.182-2.398-.52-3.507-.26-.85-1.084-1.368-1.973-1.368H19.1c-.445 0-.72.498-.523.898.591 1.2.924 2.55.924 3.977a8.959 8.959 0 01-1.302 4.666c-.245.403.028.959.5.959h1.053c.832 0 1.612-.453 1.918-1.227z"></path>
                                                                </svg>
                                                                <span class="sr-only">Message icon</span>
                                                            </span>   
                                                        @endif
                                                        
                                                    </div>
                                                    <div class="mr-3 text-sm font-normal">
                                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $notif->data['title'] }}</div>
                                                        <div class="text-xs font-normal dark:text-white">{{ $notif->data['data'] }}</div> 
                                                        <span class="text-xs font-medium text-blue-600 dark:text-gray-200">{{ $notif->created_at->diffForHumans() }}</span>   
                                                    </div>
                                                </div>
                                            </li> 
                                        @endforeach
                                    @else
                                        <li>
                                            <div class="flex items-center justify-center">
                                                <p class=" text-md font-semibold text-gray-500 dark:text-white">لايوجد إشعارات</p>
                                            </div>
                                        </li>
                                    @endif
                                  
                                </ul>
                                @if (count(get_user_notification()) > 0)
                                <div class="flex items-center justify-end py-2 px-2">
                                    <a href="{{route('user.notifications')}}"  class="text-xs font-semibold text-blue-600 dark:text-white"> <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path>
                                      </svg> جميع الإشعارات</a>
                                </div>
                                @endif
                               
                            </div>
                            
                        </li>
                        <li class="relative mr-3 md:mr-5">
                            <div class="dropdown flex duration-500 group cursor-pointer"> 
                                <img class="w-10 h-10 rounded-full relative bottom-0 duration-500 group-hover:bottom-1 group-hover:duration-500" src="{{ auth()->user()->image_url }}">
                                <svg class="w-4 mr-1 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                </svg>
                            </div>
                            <div class="hidden absolute w-48 left-0 bg-white dark:bg-gray-700 top-11 p-1 shadow-lg rounded-2xl">
                                <ul>
                                    <li>
                                        <a href="#" class="flex py-2 px-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-xl duration-300">
                                            <svg class="w-5 h-5 text-indigo-500 dark:text-gray-100 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                                              </svg>
                                            <span class="dark:text-gray-300">الرصيد : <b class="{{ get_balance() < 0 ? 'text-red-500' : 'text-sky-500' }} dark:text-gray-100">{{num_s(get_balance()).currency()}}</b></span>
                                        </a>
                                    </li> 
                                    <li>
                                        <a href="#" onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();" class="flex py-2 px-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-xl duration-300">
                                            <svg class="w-5 h-5 text-indigo-500 dark:text-gray-100 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"></path>
                                              </svg>
                                            <span class="dark:text-gray-300">تسجيل الخروج</span>
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                    </ul>
                </div>
                </div>
        </div>
    </nav>
    <!-- END Navbar -->
    <!-- satrt content -->
<div class="container mx-auto sm:mt-[90px] mt-[74px]">
<div class='dashboard flex flex-wrap relative'>
    <div class="mobile-overlows"></div>
    <div class="home-menu w-[190px] h-5/6 fixed bg-indigo-500 dark:bg-gray-800 rounded-2xl duration-500">
        <div id="slide_menu" class="group z-10 bg-white rounded-full w-7 h-7 absolute top-6 -left-3 hover:bg-gray-100 hover:duration-300 cursor-pointer flex justify-center items-center" style="box-shadow: -2px 4px 15px #0000002b;">
            <img class="w-5 h-5 text-gray-500" src="{{asset('assets/images/icons/right.png')}}" alt="">
        </div>
        <ul class="p-2 py-5 relative h-full pt-16">
            <li>
                <a href="{{route('user.home')}}" class="{{ (request()->is('panel')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/home.svg')}}" alt="Home icon">
                    <span class="mr-2">الرئيسية</span>
                </a>
            </li>
            <li>
                <a href="{{route('user.orders.index')}}" class="{{ (request()->is('*/orders')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/order.svg')}}" alt="Home icon">
                    <span class="mr-2">الطلبات</span>
                </a>
            </li>
            <li>
                <a href="{{route('user.invoices.index')}}" class="{{ (request()->is('*/invoices')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/wallet_menu.svg')}}" alt="Home icon">
                    <span class="mr-2">الرصيد</span>
                </a>
            </li>
            @if (auth()->user()->role_as == "distributor")
            <li>
                <a href="{{route('user.dist.customers.index')}}" class="{{ (request()->is('*/customers')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/distributor.svg')}}" alt="Home icon">
                    <span class="mr-2">العملاء</span>
                </a>
            </li> 
            <li>
                <a href="{{route('user.dist.profits.index')}}" class="{{ (request()->is('*/profits') || request()->is('*/operations')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/money.svg')}}" alt="Home icon">
                    <span class="mr-2">الأرباح</span>
                </a>
            </li>
            
            <li>
                <a href="{{route('user.dist.vouchers.index')}}" class="{{ (request()->is('*/vouchers')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5 invert"  src="{{asset('assets/images/icons/coupon1.svg')}}" alt="Home icon">
                    <span class="mr-2">القسائم</span>
                </a>
            </li>
            @endif
            <li>
                <a href="{{route('user.transactions')}}" class="{{ (request()->is('*/transactions')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5" src="{{asset('assets/images/icons/money.svg')}}" alt="Home icon">
                    <span class="mr-2">سجل العمليات</span>
                </a>
            </li>
            <li>
                <a href="{{route('user.distributors')}}" class="{{ (request()->is('*/our-distrubitor')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/distributor.svg')}}" alt="Home icon">
                    <span class="mr-2">وكلاؤنا</span>
                </a>
            </li>
            <li>
                <a href="{{route('user.support')}}" class="{{ (request()->is('*/support')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <img class="w-5 h-5"  src="{{asset('assets/images/icons/support.svg')}}" alt="Home icon">
                    <span class="mr-2">الدعم الفني</span>
                </a>
            </li>
            <li class="absolute bottom-2 right-0 p-2 w-full ">
                <a href="{{route('user.settings.index')}}" class="{{ (request()->is('*/settings')) ? 'active' : '' }} flex items-center p-2 mb-2 text-white text-md duration-500 rounded-xl dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      </svg>
                    <span class="mr-2">الإعدادات</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="home-content w-full pr-[210px] duration-500" >
        @yield('content')

<!-- mobile part -->
<div class="fixed w-full left-0 right-0 p-2 bg-white dark:bg-slate-950 bottom-0 mobile-navigation" style="display: none">
    <div class="grid grid-cols-5">
        <div class="text-center">
           <a href="javascript:void(0)" class="get-menu">
            <img class="w-5 h-5 m-auto dark:invert" src="{{asset('assets/images/icons/menu-navigation.png')}}" alt="Home icon">
            <span class="block text-xs dark:text-white font-medium mt-1">القائمة</span>
           </a>
        </div>
        <div class="text-center">
           <a href="{{route('user.orders.index')}}" class="hover:opacity-100 active:opacity-100 {{ (request()->is('*/orders')) ? 'opacity-100' : 'opacity-60' }}">
            <img class="w-5 h-5 invert m-auto dark:invert-0" src="{{asset('assets/images/icons/order.svg')}}" alt="Home icon">
            <span class="block text-xs dark:text-white font-medium mt-1">الطلبات</span>
           </a>
        </div>
        <div class="text-center relative flex justify-center items-end">
            <a href="{{route('user.home')}}" class="absolute -top-9 bg-indigo-500 !outline !outline-4 !outline-indigo-300 rounded-full p-5">
                <img class="w-5 h-5 m-auto dark:invert-1" src="{{asset('assets/images/icons/home.svg')}}" alt="Home icon">
            </a>
        </div>
        <div class="text-center">
            <a href="{{route('user.invoices.index')}}" class="hover:opacity-100 active:opacity-100 {{ (request()->is('*/invoices')) ? 'opacity-100' : 'opacity-60' }}">
                <img class="w-5 h-5 invert m-auto dark:invert-0" src="{{asset('assets/images/icons/wallet_menu.svg')}}" alt="Home icon">
               <span class="block text-xs font-medium mt-1 dark:text-white">الرصيد</span>
            </a>
        </div>
        <div class="text-center">
            <a href="{{route('user.settings.index')}}" class="hover:opacity-100 active:opacity-100 {{ (request()->is('*/settings')) ? 'opacity-100' : 'opacity-60' }}">
                <svg class="w-5 h-5 m-auto dark:invert" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                <span class="block text-xs font-medium mt-1 dark:text-white">الإعدادات</span>
               </a>
        </div>
    </div>
</div>
  <!-- Main modal -->
  <div id="levelsinfos" class="fixed hidden top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full justify-center items-center flex">
    <div modal-backdrop="" class="close_level_info bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-1"></div>
      <div class="relative w-full max-w-2xl max-h-full">
          <!-- Modal content -->
          <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
              <!-- Modal header -->
              
            <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-medium text-gray-900 dark:text-white">
                    نظام المستويات
                </h3>
                <button type="button" class="close_level_info text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 mr-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="staticModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <div class="md:p-4 p-2">
                <ul class="mb-5 mr-5 dark:text-gray-300" style="list-style: auto;">
                    <li class="text-sm md:text-md font-medium mb-2">يتضمن النظام عدة مستويات لكل مستوى خصومات مميزة</li>
                    <li class="text-sm md:text-md font-medium mb-2">يتم اضافة الرصيد عند تحديت الطلب الى مكتمل</li>
                    <li class="text-sm md:text-md font-medium mb-2">يتم تحديت النظام نهاية كل شهر في حال لم تصل إلى الهدف ستبدأ من الصفر مجددا</li>
                    <li class="text-sm md:text-md font-medium mb-2">يمكنك الحفاظ على مستوى تقدمك في حال وصلت إلى نقطة الامان</li>
                </ul>
                <div class="relative overflow-x-auto rounded-lg">
                    <table class="w-full text-sm text-right rtl:text-right text-gray-500 dark:text-gray-400 rounded-lg">
                        <thead class="text-xs uppercase bg-indigo-500 dark:bg-gray-700 dark:text-gray-400 text-white">
                            <tr>
                                <th scope="col" class="md:px-6 md:py-3 p-2">
                                    المستوى
                                </th>
                                <th scope="col" class="md:px-6 md:py-3 p-2">
                                    الهدف
                                </th>
                                <th scope="col" class="md:px-6 md:py-3 p-2">
                                    نقطة الامان
                                </th>
                                <th scope="col" class="md:px-6 md:py-3 p-2">
                                    الخصم بنسبة %
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $levels = App\Models\Levels::all();
                            @endphp
                            @if ($levels)
                                @foreach ($levels as $level)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="md:px-6 md:py-4 p-2 font-semibold text-center">
                                            <img src="{{$level->image_url}}" class="w-12 h-12 m-auto" alt="">
                                            <span class="mt-1 block">{{$level->name}}</span>
                                        </td>
                                        <td class="md:px-6 md:py-4 p-2 font-semibold">
                                            {{$level->target}}
                                        </td>
                                        <td class="md:px-6 md:py-4 p-2 font-semibold">
                                            {{$level->low_target}}
                                        </td>
                                        <td class="md:px-6 md:py-4 p-2 font-semibold">
                                            {{$level->text}}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
            
          </div>
      </div>
  </div>


<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" ></script>

<script src="{{asset('assets/app.js?v=3.5565')}}"></script>
@stack('js')

<script>
    (function() {
        let onpageLoad = localStorage.getItem("theme") || "";
        if (onpageLoad != '') {
            let elementz = document.querySelector(".darkmode-button");
            elementz.classList.add(onpageLoad);
        }
    })();
      $('html').on('click','.show_level_info',function(){
        $('#levelsinfos').toggleClass('hidden');
    });
    $('html').on('click','.close_level_info',function(){
        $('#levelsinfos').toggleClass('hidden');
    });
    $('html').on('click','.make_all_read',function(){
 
        $(this).find('span').hide();
         $.ajax({
              url: "{{route('user.make_all_read')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data:{
              "_token": "{{ csrf_token() }}",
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