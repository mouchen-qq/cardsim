@extends('layouts.users')
@section('title','العمليات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}" />
@endpush
@section('content')
<style>
    @media (min-width: 1024px) {
        .lg\:hidden {
        display: none;
    }

}
</style>
<section>
   <div class="swiper dashboard_static_swiper mySwiper w-full overflow-y-visible mt-8 mb-3" >
                <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-lg relative">
                        <div class="mt-1 mb-5">
                            <img class="w-10 h-10 dark:invert" src="{{asset('assets/images/icons/profit.svg')}}" alt="wallet">
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{num_s($user->dist_profit).currency()}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">الأرباح</span>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-lg relative">
                        <div class="mt-1 mb-5">
                            <img class="w-10 h-10 dark:invert" src="{{asset('assets/images/icons/profit.svg')}}" alt="wallet">
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{num_s($witingwtd).currency()}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">قيد المراجعة</span>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-lg relative">
                       
                        <div class="mt-1 mb-5">
                            <img class="w-10 h-10 dark:invert" src="{{asset('assets/images/icons/orderxl.svg')}}" alt="wallet">
                        </div>
                        <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{$orders->count()}}</h4>
                        <span class="text-xs font-light text-gray-600 dark:text-gray-200">عدد العمليات</span>

                    </div>
                </div>
                
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
    <div class="tabs-btn flex justify-center mt-10 gap-5">
        <a href="{{route('user.dist.profits.index')}}" class="{{ (request()->is('*/profits')) ? 'bg-indigo-500 border border-indigo-500 text-white' : 'text-indigo-500' }} duration-300  outline-none hover:bg-indigo-400 hover:text-white font-medium rounded-lg text-sm px-6 py-1.5">الأرباح</a>
        <a href="{{route('user.dist.operations')}}" class="{{ (request()->is('*/operations')) ? 'bg-indigo-500 border border-indigo-500 text-white' : 'text-indigo-500'}} duration-300 outline-none hover:bg-indigo-400 hover:text-white font-medium rounded-lg text-sm px-6 py-1.5">العمليات</a>
    </div>
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl mt-5">
        <div class="md:flex items-center justify-between">
            <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200"><img class="w-6 h-6 ml-2 dark:invert" src="{{asset('assets/images/icons/orderxl.svg')}}" alt="wallet"> العمليات</h3>
        </div>
        <div class="datatables-content">
            <div class="relative">
                <div class="md:flex md:justify-end py-4  dark:bg-gray-800">
                 
                    <span class="bg-green-600 bg-amber-500 bg-sky-500 bg-rose-500"></span>
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" id="table_search_users" class="table_search_users outline-none block p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg md:w-80 w-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="البحت ...">
                    </div>
                </div> 
                <div class="">
                    <div class="-intro-x mb-1 flex order-header justify-around dark:bg-gray-700 md:px-0 px-2 py-3 bg-indigo-500 text-white rounded-xl">
                        <div class="text-xs md:text-sm md:w-12 w-3"></div>
                        <div class="text-xs md:text-sm md:w-24 w-16">الطلب</div>
                        <div class="text-xs md:text-sm md:w-44 w-24 hidden lg:block">المنتج</div>
                        <div class="text-xs md:text-sm md:w-44 w-24 hidden lg:block">المستخدم</div>
                        <div class="text-xs md:text-sm md:w-24 w-16">الّإجمالي</div>
                        <div class="text-xs md:text-sm md:w-24 w-16">الربح</div>
                        <div class="text-xs md:text-sm md:w-24 w-16 ">الحالة</div>
                        <div class="text-xs md:text-sm md:w-24 w-24 hidden lg:block">بتاريخ</div>
                    </div>
                    <div class="orders-content" data-id="{{$orders->count()}}">
                        @if ($orders->count() > 0) 
                            @include('dist.tables.operations',['orders' => $orders])
                        @else
                        <div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-bluess md:p-6 p-4 rounded-xl">
                            <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span>
                        </div>
                        @endif
                    </div>
                </div>
                
            </div>

        </div>

    </div>
</section>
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
  
var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  }); 

  $('html').on('click','.order-wrapper',function(){
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
        $(this).find('.order-more').toggleClass('rotatex-180');
    });
    $('html').on('keyup','.table_search_users',function(){
        get_full_data(); 
    });

     $('html').on('click','.pagination a',function(e){
        e.preventDefault(); 
        var page = $(this).attr('href').split('page=')[1];
        get_full_data(page);
     });
     function get_full_data(page = 1){
        var search = $('.table_search_users').val();
        $.ajax({
            url: "{{route('user.dist.operations')}}?page="+page,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "GET",
            data:{
            "_token": "{{ csrf_token() }}",
            search:search,
            },
            success: function(response) {
                if (response.msg == 'warning') {
                    $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-bluess md:p-6 p-4 rounded-xl "> <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span> </div>');
                    
                }else{
                    $('.orders-content').html(response.message);
                }
            }
        });
     } 

</script>
@endpush