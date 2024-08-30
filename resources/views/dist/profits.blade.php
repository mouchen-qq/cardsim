@extends('layouts.users')
@section('title','الأرباح')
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
            <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200"><img class="w-6 h-6 ml-2 dark:invert" src="{{asset('assets/images/icons/profit.svg')}}" alt="wallet"> الأرباح</h3>
            <div class="text-left">
                    <a href="# " class="flex mb-2 md:mb-0 show_modal duration-300 md:inline-flex items-center text-white bg-indigo-600 border border-indigo-600 outline-none hover:bg-indigo-500 font-medium rounded-lg text-sm px-2 py-1.5 ">
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                        </svg>
                        سحب الأرباح
                    </a>
            </div>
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
                        <div class="text-xs md:text-sm md:w-28 w-16">رقم العملية  </div>
                        <div class="text-xs md:text-sm md:w-44 w-44 hidden lg:block">ملاحظات</div>
                        <div class="text-xs md:text-sm w-16">المبلغ</div>
                        <div class="text-xs md:text-sm md:w-16 w-16">الحالة</div>
                        <div class="text-xs md:text-sm w-24 hidden lg:block"> بتاريخ</div>
                    </div>
                    <div class="orders-content" data-id="{{$withdrawals->count()}}">
                        @if ($withdrawals->count() > 0) 
                            @include('dist.tables.profits',['withdrawals' => $withdrawals])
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
 <!-- Main modal -->
 <div id="staticModal" class="fixed hidden top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full justify-center items-center flex">
    <div modal-backdrop="" class="close_modal bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-1"></div>
      <div class="relative w-full max-w-2xl max-h-full">
          <!-- Modal content -->
          <div class="buyer_card_content relative bg-white rounded-lg shadow dark:bg-gray-700">
              <!-- Modal header -->
              <div class="rounded-xl modal_loading hidden dark:bg-gray-800" ><div class="lds-ripple"><div></div><div></div></div></div>
              <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-medium text-gray-900 dark:text-white">
                    سحب الأرباح
                </h3>
                <button type="button" class="close_modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 mr-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="staticModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <form class="p-6 space-y-6" id="buying_card_form" action="{{route('user.dist.profits.store')}}" autocomplete="off" autocapitalize="false">
                <div class="grid md:grid-cols-1 gap-4">
                    <div class="mb-3">
                        <label for="amount" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">المبلغ  (أدنى مبلغ للسحب : {{get_setting('min_withdrawals')}}{{currency()}}) <span class="text-red-500">*</span></label>
                        <input type="number" name="amount" id="amount" value="{{get_setting('min_withdrawals')}}" min="1" class="amount shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                    <div class="mb-3">
                        <label for="number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ملاحظات</label>
                        <textarea cols="10" rows="4" name="notes" class="number shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" ></textarea>
                    </div>
                </div>
          
                <div class="text-center">
                    <button type="submit" id="buying_card" class="w-full md:w-2/4 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800">سحب</button>
                </div>
            </form>
            
          </div>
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

    const table = new DataTable('#data_table',{
      oLanguage: {
     
      sSearch: "",
      "oPaginate": {
        "sPrevious": '<svg class="w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path> </svg>',
        "sNext": '<svg class="w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path> </svg>'
      }
    },
      "iDisplayLength": 10,
      "ordering": false,
      "searching": true,
       "info": false,
       
      buttons: [],
    dom: '<"pdflabel"><"printall">Blfrtip',
    });
    
    $('div.dataTables_length').addClass('hidden');
    $('.dataTables_wrapper .dataTables_filter input').hide();
    $('.table_search_users').on( 'keyup', function () {
        table.search(this.value).draw();
    });
    $('html').on('click','.show_modal',function(){
    $('#staticModal').toggleClass('hidden');
    });
    $('html').on('click','.close_modal',function(){
        $('#staticModal').toggleClass('hidden');
    });


})();   
var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  }); 


  function toast(type,msg){
        $('.buyer_card_content').append('<div class="absolute return_success hidden"><img src="{{asset("assets/images/icons/fail.svg")}}" width=""><h4>'+ msg +'</h4><div>');
        $('.return_success').fadeIn('slow');
        $('.return_success').css('top','8%');
        setTimeout(function() {
            $('.return_success').fadeOut('slow',function(){
                $('.return_success h4').text('');
        });
        }, 2500);
    }
    $("html").on('submit','#buying_card_form', function(e) {
          e.preventDefault();
          $("#buying_card").attr('disabled', 'disabled');
          var link = $(this).attr('action');
          $('.modal_loading').fadeIn();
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
                    
                    $("#buying_card").removeAttr('disabled');
                    if (response.msg == 'warning') {

                        $('.modal_loading').fadeOut();
                        toast('fail',response.message)
                  
                    }else{

                        $('.modal_loading').html('<div class="return_good hidden"><img src="{{asset("assets/images/icons/success.svg")}}" width=""><h4 class="dark:text-gray-100">'+ response.message +'</h4><p class="dark:text-gray-200">جاري تحويلك لصفحة الأرباح</p><div>');
                        $('.return_good').fadeIn('slow');
                        $('.return_good').css('top','45%');
                        setTimeout(function() {
                            window.location.href = "{{route('user.dist.profits.index')}}";
                        }, 500);
                        
                    }
                }, 500);
              },
              error: function(response) {
                 
              }
          });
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
            url: "{{route('user.dist.profits.index')}}?page="+page,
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