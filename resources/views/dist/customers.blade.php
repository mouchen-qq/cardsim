@extends('layouts.users')
@section('title','القسائم')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}" />


@endpush
@section('content')
<section>
   <div class="swiper dashboard_static_swiper mySwiper w-full overflow-y-visible mt-8 mb-3" >
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-lg relative">
                            <div class="mt-1 mb-5">
                                <img class="w-10 h-10 dark:invert" src="{{asset('assets/images/icons/users.svg')}}" alt="customer">
                            </div>
                            <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{$customers->count()}}</h4>
                            <span class="text-xs font-light text-gray-600 dark:text-gray-200">عدد العملاء</span>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-lg relative">
                            <div class="mt-1 mb-5">
                                <img class="w-10 h-10 dark:invert " src="{{asset('assets/images/icons/wallet.svg')}}" alt="balance">
                            </div>
                            <h4 class="font-poppins font-semibold text-2xl leading-3 dark:text-gray-300">{{num_s($customers->sum('balance'))}}</h4>
                            <span class="text-xs font-light text-gray-600 dark:text-gray-200">مجموع الرصيد</span>
                        </div>
                    </div>
                
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <div class="md:flex items-center justify-between">
            <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200"><img class="w-6 h-6 ml-2 invert dark:invert-0" src="{{asset('assets/images/icons/distributor.svg')}}" alt="customers"> العملاء</h3>
            <div class="text-left">
                    <a href="# " class="show_modal flex mb-2 md:mb-0 duration-300 md:inline-flex items-center text-white bg-indigo-600 border border-indigo-600 outline-none hover:bg-indigo-500 font-medium rounded-lg text-sm px-2 py-1.5 ">
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"></path>
                          </svg>
                      إنشاء عميل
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
                        <div class="text-xs md:text-sm md:w-44 w-24 ">الإسم</div>
                        <div class="text-xs md:text-sm md:w-44 hidden lg:block ">الإيميل</div>
                        <div class="text-xs md:text-sm md:w-20 hidden lg:block">الهاتف</div>
                        <div class="text-xs md:text-sm md:w-16 w-16">الرصيد</div>
                        @if (auth()->user()->earningSystem == "on") <div class="text-xs md:text-sm md:w-16 w-16">نسبة الربح	</div> @endif
                        <div class="text-xs md:text-sm w-44 hidden lg:block">تاريخ الإنشاء</div>
                    </div>
                    <div class="orders-content" data-id="{{$customers->count()}}">
                        @if ($customers->count() > 0) 
                            @include('dist.tables.customers',['customers' => $customers])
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
                    إنشاء عميل جديد
                </h3>
                <button type="button" class="close_modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 mr-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="staticModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <form class="p-6 space-y-6" id="buying_card_form" action="{{route('user.dist.customers.store')}}" autocomplete="off" autocapitalize="false">
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="mb-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإسم <span class="text-rose-700">*</span></label>
                        <input type="text" name="name" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                    <div class="mb-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإيميل <span class="text-rose-700">*</span></label>
                        <input type="email" name="email" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                    
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="mb-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الهاتف <span class="text-rose-700">*</span></label>
                        <input type="number" name="phone" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                    <div class="mb-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">كلمة السر <span class="text-rose-700">*</span></label>
                        <input type="text" name="password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                    
                </div>
                @if (auth()->user()->earningSystem == "on")
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="mb-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">إضافة نسبة الربح % </label>
                        <input required type="number" step="0.01" name="earning_dist_value" value="0" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                    </div>
                </div>
                @endif
                
                <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">العنوان (إختياري)</label>
                    <input type="text" name="adress" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                </div>
                <div class="text-center">
                    <button type="submit" id="buying_card" class="w-full md:w-2/4 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800">إنشاء الحساب</button>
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
      slidesPerView: 3,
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
          slidesPerView: 2,
          spaceBetween: 10
          },
          1280: {
          slidesPerView: 2,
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
  (function () { 
    "use strict";

    $('html').on('click','.show_modal',function(){
    $('#staticModal').toggleClass('hidden');
    });
    $('html').on('click','.close_modal',function(){
        $('#staticModal').toggleClass('hidden');
    });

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
                    $('input, select').removeClass('border-red-500').addClass('border-gray-300');
                    $('.errorspan').remove();
                    $("#buying_card").removeAttr('disabled');
                    if (response.msg == 'warning') {
                        $('.modal_loading').fadeOut();
                        $("#buying_card").removeAttr('disabled');
                        $.each(response.message, function(index, item) {
                            $('input[name='+ index +'], select[name='+ index +']').removeClass('border-gray-300').addClass('border-red-500');
                            $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                        });

         
                    }else{

                        $('.modal_loading').html('<div class="return_good hidden"><img src="{{asset("assets/images/icons/success.svg")}}" width=""><h4 class="dark:text-gray-100">'+ response.message +'</h4><p class="dark:text-gray-200">جاري تحديت الصفحة</p><div>');
                        $('.return_good').fadeIn('slow');
                        $('.return_good').css('top','45%');
                        setTimeout(function() {
                            window.location.href = "{{route('user.dist.customers.index')}}";
                        }, 1500);
                        
                    }
                }, 1500);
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
            url: "{{route('user.dist.customers.index')}}?page="+page,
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

})();  
</script>
@endpush