@extends('layouts.users')
@section('title','الطلبات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}" />
@endpush
@section('content')
<style>
   @media (max-width: 1026px) {
    .order-status span span:first-child{
           width: 12px;
           height: 12px;
        }
        .order-status span span:last-child{
            display: none;
        }
    }
    th, td {
    white-space: normal;
    }
    .order-details-stts td{
        font-size: 13px;
        padding: 5px 0px 5px 8px;
    }
    .order-details-stts td:first-child{
        white-space: nowrap;
    }
 
    ul.pagination {
 
   justify-content: inherit; 
}
    ul.pagination li.page-item.active span {
        background: #5a66f1;
        color: #fff;
        width: 35px;
        height: 35px;
        line-height: 35px !important;
        border-radius: 10px;
        text-align: center;
        margin: 0 5px;
        transition: .2s;
        display: block;
    }
</style>
<section>
   
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200 "><img class="w-6 h-6 ml-2 dark:invert"src="{{asset('assets/images/icons/orderxl.svg')}}" alt="wallet"> الطلبات</h3>
        <div class="datatables-content">
            <div class="relative">
                <div class="flex items-center justify-between py-4 dark:bg-gray-800">
                    <div>
                        <button class="dropdown inline-flex items-center text-sm px-3 py-1.5 font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" type="button">

                            <span class="selected_options" data-value="">الكل</span>
                            <svg class="w-2.5 h-2.5 mr-2.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <!-- Dropdown menu -->
                        <div  class="z-10 hidden absolute border border-gray-100 dark:border-gray-600  bg-white divide-y divide-gray-100 rounded-2xl overflow-hidden shadow-xl w-44 dark:bg-gray-700 dark:divide-gray-600">
                            <ul class=" text-sm text-gray-700 dark:text-gray-200 " aria-labelledby="dropdownActionButton">
                                <li class="selected_option cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" data-value="">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200" >الكل</span>
                                </li>
                                <li class="selected_option cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" data-value="pending">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200" > قيد التنفيذ</span>
                                </li>
                                <li class="selected_option cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" data-value="processing">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200" > قيد الإنتظار</span>
                                </li>
                                <li class="selected_option cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" data-value="completed">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200" > مكتمل</span>
                                </li>
                                <li class="selected_option cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" data-value="reject">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200" > مرفوض</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <span class="bg-green-600 bg-amber-500 bg-sky-500 bg-rose-500 text-[10px] rotatex-180 md:w-10 md:h-10 hidden"></span>
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="relative">  
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" id="table_search_users" class="table_search_users outline-none block p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg md:w-80 w-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="البحث ...">
                    </div>
                </div> 
                
                <div class="">
                    <div class="-intro-x mb-1 flex order-header  justify-around md:px-0 px-2 md:py-3 py-2 text-xs text-white uppercase bg-indigo-500 dark:bg-gray-700 dark:text-gray-400 md:rounded-xl rounded-md">
                        <div class="text-xs md:text-sm md:w-12 w-6 text-center">
                        </div>
                        <div class="text-xs md:text-sm md:w-28 w-20 hidden md:block text-center ">رقم الطلب</div>
                        <div class="text-xs md:text-sm md:w-44 w-14 hidden md:block text-center">المنتج</div>
                        <div class="text-xs md:text-sm w-14 md:hidden block text-center">الطلب</div>
                        <div class="text-xs md:text-sm md:w-44 w-24">اللاعب/المشترك</div>
                        <div class="text-xs md:text-sm md:w-36 w-28 text-center ">السعر</div>
                        <div class="text-xs md:text-sm md:w-16 hidden md:block">الحالة</div>
                        <div class="text-xs md:text-sm w-44 hidden lg:block text-center">تاريخ الشراء</div>
                        <div class="text-xs md:text-sm w-5 md:hidden block text-center"></div>
                    </div>
                    <div class="orders-content" data-id="{{$orders->count()}}">
                    @if ($orders->count() > 0)
                        {!! App\Helpers\UserPanel::order_details($orders) !!}
                    @else
                    <div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-gray-800 md:p-6 p-4 rounded-xl">
                        <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span>
                    </div>
                    @endif
                    
                    </div>
                    
                </div>
        
            </div>

        </div>
    </div>
</section>
<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
@endsection
@push('js')
<script src="{{asset('assets/js/dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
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
          slidesPerView: 3,
          spaceBetween: 10
          }
      }
  });

   (function () {
        "use strict";

        $('html').on('click','.order-wrapper',function(){
            $('.order-more-details').not($(this).next()).slideUp('fast');
            $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
            $(this).next().slideToggle('fast');
            $(this).find('.order-more').toggleClass('rotatex-180');
        });

        $('html').on('keyup','.table_search_users',function(){
            get_full_data(); 
        });
        $('html').on('click','.selected_option',function(){
            var data = $(this).text().trim();
            $('.selected_option').removeClass('active');
            $(this).addClass('active');
            $(this).closest('div').addClass('hidden');
            $('.selected_options').text(data);
            get_full_data();
        } );
     
        $('html').on('click','.pagination a',function(e){
                e.preventDefault(); 
                var page = $(this).attr('href').split('page=')[1];
                get_more_data(page);
        });
        function get_full_data(){
            var options =  $('.selected_option.active').data('value');
            var search = $('.table_search_users').val();
            
            $.ajax({
                url: "{{route('user.orders_search')}}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data:{
                "_token": "{{ csrf_token() }}",
                options:options,
                search:search,
                },
                success: function(response) {
                    if (response.msg == 'warning') {
                        $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-100 dark:bg-gray-800 md:p-6 p-4 rounded-xl "> <span class="md:text-base text-sm">لايوجد بيانات لعرضها</span> </div>');
                        
                    }else{
                        $('.orders-content').html(response.message);
                    }
                }
            });
        }
        function get_more_data(page){
            var options = $('.selected_option.active').data('value');
            var search = $('.table_search_users').val();
            $.ajax({
                url: "{{route('user.orders_search')}}?page="+page,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data:{
                "_token": "{{ csrf_token() }}",
                options:options,
                search:search,
                page:page,
                },
                success: function(response) {
                    if (response.msg == 'warning') {
                        $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-gray-800 md:p-6 p-4 rounded-xl "> <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span> </div>');
                        
                    }else{
                        $('.orders-content').html(response.message);
                    }
                    
                }
            });
        }
    $('html').on('click','.show_details',function(){
        console.log('ddede');
        $('.order_details').removeClass('hidden');
        $('.order_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });

        var id = $(this).data('id');
        $('.order_details_content').html('<div class="lds-ripple"><div style="border: 4px solid #7a59dd;"></div><div style="border: 4px solid #7a59dd;"></div></div>');
        $.ajax({
            url: "{{route('user.order_details')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:id,
            },
            success: function(response) {
            if (response.msg == 'success') {
                setTimeout(function() { 
                    $('.order_details_content').html(response.message);
                 
                }, 1000);
            }else{
                setTimeout(function() { 
                    $('.order_details_content').html(response.message);
                 
                }, 1000);
            }
                
            },
            error: function(response) {
                
            }
        });
    });
    $('html').on('click','.close_order_details',function(){
      
      $('.order_details_content').css('transform','translateX(-100%)');
      $('.order_details').delay(200).queue(function(next){
          $(this).addClass('hidden').dequeue();
          $('.order_details_content').html('');
      });

  });
  
  })(); 
  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
</script>
@endpush