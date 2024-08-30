@extends('layouts.users')
@section('title','الرئيسية')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}" />
@endpush
@section('content')

            <div class="mb-4">
                <h2 class="font-bold md:text-2xl text-lg dark:text-gray-300">{{greetings()}}، {{$user->name}}!</h2>
            </div>
            <div class="swiper dashboard_static_swiper mySwiper w-full overflow-y-visible" >
                <div class="swiper-wrapper">
                <div class="swiper-slide swiper-margin">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 relative" style="border: 1px solid #0000001f;">
                        <div class="cursor-pointer group" >
                            <button class="dropdown w-8 absolute left-0 focus:opacity-50 group-hover:opacity-50 duration-300" id="">
                                <svg class="dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"></path>
                                </svg>
                            </button>
                            <div class="hidden absolute left-4 top-10">
                                <ul class="bg-white dark:bg-gray-700 shadow-lg border-solid border-2 border-gray-100 dark:border-gray-600 rounded-2xl overflow-hidden">
                                    <li>
                                        <a href="{{route('user.invoices.index')}}?open_deposit=true" class="flex items-center py-3 pr-3 pl-7 hover:bg-slate-100 dark:hover:bg-gray-500">
                                            <svg class="w-4 h-4 ml-2 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <h4 class="font-medium text-sm dark:text-gray-300">شحن الرصيد</h4>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{route('user.invoices.index')}}?open_voucher=true" class="flex items-center py-3 pr-3 pl-7 hover:bg-slate-100 dark:hover:bg-gray-500">
                                            <svg class="w-4 h-4 ml-2 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <h4 class="font-medium text-sm dark:text-gray-300">إضافة قسيمة</h4>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{route('user.invoices.index')}}" class="flex items-center py-3 pr-3 pl-7 hover:bg-slate-100 dark:hover:bg-gray-500">
                                            <svg class="w-4 h-4 ml-2 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                                            </svg>
                                            <h4 class="font-medium text-sm dark:text-gray-300">مراجعة العمليات</h4>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{num_s(get_balance()).currency()}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">الرصيد</span>
                    </div>
                </div>
                <div class="swiper-slide swiper-margin">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 relative" style="border: 1px solid #0000001f;">
                        <div class="cursor-pointer group">
                            <button class=" w-8 absolute left-0 focus:opacity-50 group-hover:opacity-50 duration-300">
                                <svg class="dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"></path>
                                </svg>
                            </button>
                            
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{$waiting}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">طلبات قيد الإنتظار</span>
                    </div>
                </div>
                <div class="swiper-slide swiper-margin">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 relative" style="border: 1px solid #0000001f;">
                        <div class="cursor-pointer group">
                            <button class="w-8 absolute left-0 focus:opacity-50 group-hover:opacity-50 duration-300">
                                <svg class="dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"></path>
                                </svg>
                            </button>
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{num_s($pendingpayment) . currency()}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">عمليات قيد الإنتظار</span>

                    </div>
                </div>
                <div class="swiper-slide swiper-margin">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 relative" style="border: 1px solid #0000001f;">
                        <div class="cursor-pointer group">
                            <button class="w-8 absolute left-0 focus:opacity-50 group-hover:opacity-50 duration-300">
                                <svg class="dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"></path>
                                </svg>
                            </button>
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{$rejected}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">طلبات مرفوضة</span>
                    </div>
                </div> 
                <div class="swiper-slide swiper-margin">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 relative" style="border: 1px solid #0000001f;">
                        <div class="cursor-pointer group">
                            <button class="w-8 absolute left-0 focus:opacity-50 group-hover:opacity-50 duration-300">
                                <svg class="dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"></path>
                                </svg>
                            </button>
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{$allorders}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">جميع الطلبات</span>

                    </div>
                </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
            <!-- END SWIPER -->
             <!--Start IMAGE SLIDER -->
            @if (count($sliders) > 0 )
            <div class="SliderSwiper overflow-hidden rounded-2xl my-3">
                <div class="swiper-wrapper rounded-2xl">
                    @foreach ($sliders as $slider)
                        <div class="swiper-slide">
                            <img src="{{$slider->image_url}}" width="100%" alt="{{$slider->name}}" class="rounded-2xl">
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
            <!-- END IMAGE SLIDER -->
              <style>
                @-webkit-keyframes ticker {
                    0% {
                        -webkit-transform: translate3d(0, 0, 0);
                        transform: translate3d(0, 0, 0);
                        visibility: visible;
                    }
                    100% {
                        -webkit-transform: translate3d(-100%, 0, 0);
                        transform: translate3d(100%, 0, 0);
                    }
                    }
                    @keyframes ticker {
                    0% {
                        -webkit-transform: translate3d(0, 0, 0);
                        transform: translate3d(0, 0, 0);
                        visibility: visible;
                    }
                    100% {
                        -webkit-transform: translate3d(-100%, 0, 0);
                        transform: translate3d(100%, 0, 0);
                    }
                    }
                    .ticker {
                    display: inline-block;
                    white-space: nowrap;
                    padding-right: 100%;
                    -webkit-animation-iteration-count: infinite;
                    animation-iteration-count: infinite;
                    -webkit-animation-timing-function: linear;
                    animation-timing-function: linear;
                    -webkit-animation-name: ticker;
                    animation-name: ticker;
                    -webkit-animation-duration: 15s;
                    animation-duration: 15s;
                    &:hover {
                        animation-play-state: paused;
                    }
                    }
            </style>
             <!--Start marquee -->
             @if (count($textsliders) > 0 )
                <div class="ticker-wrap text-white bg-indigo-500 dark:bg-gray-800 dark:text-gray-300 md:p-3 p-2 rounded-lg overflow-hidden mb-3">
                        <div class="ticker ">
                        @foreach ($textsliders as $textslider)
                        <div class="inline-block md:text-base text-sm" style="margin-left:250px">{{$textslider->content}} </div>
                        @endforeach
                        </div>
                    </div>
            @endif
            @if(get_setting('enable_categories') == 'active')
             <div class="categories md:my-5 my-3" style="margin-bottom: 50px;">
                <div class="grid 2xl:grid-cols-5 xl:grid-cols-4 lg:grid-cols-3 grid-cols-2 md:gap-5 gap-2">
                    @if ($categories->count() > 0)
                        @foreach ($categories as $item)
                        <a href="{{route('user.category',$item->slug)}}" class="intro-y hover:-mt-1 duration-200">
                            <div class="super-glass-effect1">
                                <img class="w-full rounded-t-xl" src="{{$item->image_url}}" alt="{{$item->name}}">
                                <div class="bg-indigo-500 dark:bg-gray-800 rounded-b-xl py-1 text-white text-center text-sm">{{$item->name}}</div>
                            </div>
                        </a>
                        @endforeach
                    @endif
                </div>
            </div>
            @else
             <!-- Start all offers -->
            <div class="md:my-5 mb-4">
                <div class="sm:flex justify-between items-center">
                    <h4 class="text-xl font-semibold sm:text-right text-center mb-3 sm:mb-0 dark:text-gray-300">جميع العروض</h4>
                    <div>
                        
                            <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-white " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                    </svg>
                                </div>
                                <input type="search" id="default-search" class="search_company block px-5 w-full md:w-80 sm:w-full p-2 outline-none rounded-full pl-10 text-sm text-white border bg-indigo-500 dark:bg-gray-800 focus:ring-white dark:border-gray-600 dark:focus:border-gray-500 focus:border-gray-600  " placeholder="البحث ..." required>
                            </div>
                      
                    </div>
                </div>
                <!-- Start Products -->
                <div class="all-products grid 2xl:grid-cols-7 xl:grid-cols-6 lg:grid-cols-5 md:grid-cols-4 grid-cols-3 sm:gap-3 gap-2 mt-6">
                    @if (count($companies) > 0)
                    @php
                        $usercity = auth()->user()->city;
                    @endphp
                        @foreach ($companies as $company)
                            @if ($company->cities_visibility == 'all' || ($company->cities_visibility == 'only_for' && in_array($usercity,$company->selected_cities)) || ($company->cities_visibility == 'all_except' && !in_array($usercity,$company->selected_cities)) )
                            <div class="relative px-1 lg:px-2 md:pt-3 pt-2 pb-1 {{ $company->status == 'active' ? 'get_products' : 'grayscale'}} " data-value="{{$company->id}}">
                                <a href="javascript:void(0)" class="product group">
                                    <div class="z-[-1] bg-white dark:bg-gray-800 shadow-xl top-1/4 left-0 right-0 bottom-0 rounded-2xl absolute"></div>
                                    <div class="flex items-center ">
                                        <img class="relative w-100 bottom-0 rounded-2xl group-hover:bottom-2 duration-500" src="{{$company->image_url}}" alt="">
                                    </div>
                                    <div class="text-center">
                                        <h2 class="font-semibold sm:text-base text-xs dark:text-gray-300">{{$company->name}}</h2>
                                    </div>
                                </a>
                            </div>
                            @endif
                        @endforeach
                    @else
                    <div class="col-span-7 flex justify-center md:p-4 p-2 text-gray-600 dark:text-gray-200">
                        <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                          </svg>
                        <span class="block">لايوجد نتائج لعرضها</span>
                    </div>
                    @endif
                    
                </div>
            </div>
            @endif
           
            <!-- End all offers -->
        </div>
        <!-- END col -->
    </div>
    <!-- END grid -->
</div>
<!-- END content -->
<!-- start of products details -->
<div class="order_details hidden" >
    <button>
        <svg class="close_order_details text-white" style="position: absolute; top: 2%; left: 9px; width: 50px; height: 50px; z-index: 50;" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
          </svg>
    </button>
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateY(100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:py-10 py-4 fixed w-full left-0 top-20 bottom-0 z-50 rounded-tr-3xl rounded-tl-3xl">
       <div class="container mx-auto">
            <div class="allproducts">
                <div class="lg:w-2/5 md:w-3/5 w-full m-auto">
                    <div class="w-full">
                        <div class="quantity my-5">
                            <div class="md:flex justify-between">
                                <div class="md:ml-5">
                                    <label for="quantity" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-gray-900"></label>
                                    <span class="flex">
                                        <button class=" px-2" type="button" >
                                            <svg class="w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6"></path>
                                            </svg>
                                        </button>
                                        <input name="" type="number" class=" md:w-28 w-full outline-none bg-indigo-500 text-center text-white text-md block p-2.5 " name="quantity" inputmode="numeric" autocomplete="off">
                                        <button class="plus px-2" type="button">
                                            <svg class="w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"></path>
                                            </svg>
                                        </button>
                                    </span>
                                </div>
                                <div class="">
                                    <label for="total" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-gray-900 "></label>
                                    <input type="text" disabled class=" outline-none bg-indigo-500    text-white text-md focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " value="0.00" >
                                </div>
                            </div>
                        </div>
                        <div class="custom_fileds">
                            <label for="total_price" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-gray-900 "></label>
                            <input type="text" name="custom_field" id="" class="dark:text-gray-200 dark:bg-gray-700 dark:border-gray-600 outline-none bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "  >
                        </div>  
                        <button type="submit" id="saveBtn" class="px-5 py-2.5 my-7 w-full text-white bg-indigo-500 hover:bg-indigo-600 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center "> 
                            <svg class="inline w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                            </svg> 
                        إنشاء الطلب
                        </button> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end of products details -->

@if (count($alerts) > 0)
<div id="staticModal" class="fixed top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full justify-center items-center flex">
    <div modal-backdrop="" class="close_modal bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-1"></div>
      <div class="relative w-full max-w-2xl max-h-full">
          <!-- Modal content -->
          <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
              <!-- Modal header -->
              <div class="modal_loading hidden dark:bg-gray-800" style="height:200% !important;" ><div class="lds-ripple"><div></div><div></div></div></div>
              <div class="absolute" style="left: 50%; transform: translate(-50%, -50%);"><img src="{{asset('assets/images/icons/danger.png')}}" alt=""></div>
                <div class="p-6 space-y-6">
                    <div class="mt-6">
                        <p class="dark:text-gray-300">{!! $alerts[0]->content !!}</p>
                    </div>
                    <div class="text-center">
                        <button type="submit" data-id="{{$alerts[0]->id}}" id="readed" class="w-full md:w-2/4 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800">مقروء</button>
                    </div>
                </div>
          </div>
      </div>
  </div>
@endif
@endsection
@push('js')

<script src="{{asset('assets/js/swiper.min.js')}}"></script>
<script>
  const swiper = new Swiper(".mySwiper", {
      slidesPerView: 4,
      spaceBetween: 10,
      navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
      },
      breakpoints: {
          280: {
          slidesPerView: 'auto',
          spaceBetween: 10
          },
          800: {
          slidesPerView: 3,
          spaceBetween: 10
          },
          1280: {
          slidesPerView: 4,
          spaceBetween: 10
          }
      }
  });
  const swiper2 = new Swiper(".SliderSwiper", {
      slidesPerView: 1,
      spaceBetween: 10,
      autoplay: {
        delay: 2000,
        disableOnInteraction: false
      },
  });
  (function () {
    "use strict";
    
    $('html').on('click','.close_modal',function(){
        $('#staticModal').toggleClass('hidden');
    });
    $('html').on('click','#readed',function(){
        $('#staticModal').toggleClass('hidden');
        var this_value = $(this).data('id');
          $.ajax({
              url: "{{route('user.read_alert')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST", 
              data:{
              "_token": "{{ csrf_token() }}",
              value:this_value,
              },
              success: function(response) {
              //  console.log(response);
              },
              error: function(response) {
                  
              }
        });
    });
    
    $('html').on('keyup change','.search_company',function(){
        
  
        var this_value = $(this).val();
          $.ajax({
              url: "{{route('user.search_companies')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST", 
              data:{
              "_token": "{{ csrf_token() }}",
              value:this_value,
              },
              success: function(response) {
                 $('.all-products').html(response.message);
              },
              error: function(response) {
                  
              }
        });
    
    });    
    $('html').on('click','.close_order_details',function(){
        $('.order_details_content').css('transform','translateY(100%)');
        $('.order_details').delay(200).queue(function(next){
            $(this).addClass('hidden').dequeue();
            $('.order_details_content').html('');
        });
      });

    $('html').on('click','.get_products',function(){
        $('.order_details').removeClass('hidden');
        $('.order_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });
        $('.order_details_content').html('<div class="lds-ripple"><div style="border: 4px solid #7a59dd;"></div><div style="border: 4px solid #7a59dd;"></div></div>');
     
        var this_value = $(this).data('value');
          $.ajax({
              url: "{{route('user.get_products')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST", 
              data:{
              "_token": "{{ csrf_token() }}",
              value:this_value,
              },
              success: function(response) {
                if (response.msg == 'success') {
                    setTimeout(function() { 
                        $('.order_details_content').html(response.message);
                    }, 500);
                }
                  
              },
              error: function(response) {
                  
              }
        });
    
    });
     function toast(type,msg){
        $('.return_success').remove();
        $('.order_details').append('<div class="return_success hidden" style="z-index:9999"><img src="{{asset("assets/images/icons/fail.svg")}}" width=""><h4 >'+ msg +'</h4><div>');
        $('.return_success').fadeIn('slow');
        $('.return_success').css('top','6%');
        setTimeout(function() {
           $('.return_success').fadeOut('slow');
        }, 2500);
    }
    $('html').on('click','.search_for_player',function(){
        $('.search_player_icon').addClass('loading');
        var this_value = $(this).next().val();
          $.ajax({
              url: "{{route('user.search_for_player')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST", 
              data:{
              "_token": "{{ csrf_token() }}",
              value:this_value,
              product:$(this).data('value'),
              },
              success: function(response) {
                if (response.msg == 'success' && response.message != '') {
                        $('#field_result').val(response.message);
                        $('.search_player_icon').removeClass('loading');
                }else{
                    setTimeout(function() { 
                        toast('fail','يرجى التحقق من البيانات');
                        $('.search_player_icon').removeClass('loading');
                    }, 500);
               
                }
              },
              error: function(response) {
                  
              }
        }); 
    });
    
    $("html").on('submit','#addForm', function(e) {
          e.preventDefault();
          $("#saveBtn").attr('disabled', 'disabled');
          var link = $("#addForm").attr('action');
          $('.modal_loading').fadeIn();
          $('#addForm').addClass('opacity-0');
          $('.return_success').remove();
          $.ajax({
              url: link,
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data: new FormData(this),
              processData: false,
              contentType: false,
              success: function(response) {
                setTimeout(function() { 
                    
                    $("#saveBtn").removeAttr('disabled');
                    if (response.msg == 'warning') {

                        $('.modal_loading').fadeOut();
                        $('#addForm').removeClass('opacity-0');
                        toast('fail',response.message)
                    }else{

                        $('.modal_loading').html('<div class="return_good hidden"><img src="{{asset("assets/images/icons/success.svg")}}" width=""><h4 class="dark:text-gray-100">'+ response.message +'</h4><p class="dark:text-gray-200">جاري تحويلك لصفحة الطلب</p><div>');
                        $('.return_good').fadeIn('slow');
                        $('.return_good').css('top','40%');
                        setTimeout(function() {
                            window.location.href = "{{route('user.orders.index')}}";
                        }, 500);
                        
                    }
                }, 1500);
              },
              error: function(response) {
                 
              }
          });
      });    
    
  })();
</script> 
@endpush