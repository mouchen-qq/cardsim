@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}" />

@endpush
@section('content')
<style>
  
  .order-datatable-td div{
    text-align: center
  }
  .order-datatable-th{
    display: flex;
    align-items: center
   }
   table tr td{
    word-wrap: break-word;
   }
  .order-datatable-td > div:nth-child(1){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 150px;
    line-height: 14px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 500px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(6) p{
    font-size: 20px
  }
  .order-datatable-td > div:nth-child(7){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 150px;
  }
  @media (max-width:1200px){
   
   .order-datatable-td > div:nth-child(1){
     width: 60px;
   }
   .order-datatable-td > div:nth-child(2){
     width: 100px;
   }
   .order-datatable-td > div:nth-child(3){
     width: 150px;
   }
   .order-datatable-td > div:nth-child(4){
     width: 150px;
   }
   .order-datatable-td > div:nth-child(5){
     width: 350px;
   }
   .order-datatable-td > div:nth-child(6){
     width: 90px;
   }
   .order-datatable-td > div:nth-child(7){
    display: none;
   }
   .order-datatable-td > div:nth-child(8){
    width: 100px; 
    line-height: 10px
   }
   .order-datatable-td > div:nth-child(8) div{
    font-size: 9px;
   }
 }
 @media (max-width:750px){
  .main-content,
   .box-body{
    padding: 0
   }
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div:nth-child(3),
   .order-datatable-td > div:nth-child(4) > span,
   .order-datatable-td > div:nth-child(7),
   .order-datatable-td > div:nth-child(5) span:first-child{
     display: none;
   }
   .order-datatable-td > div:nth-child(1){
     width: 30px;
   }
   .order-datatable-td > div:nth-child(2){
     width: 80px;
     font-size: 8px;
   }
  
   .order-datatable-td > div:nth-child(4){
     width:50px;
   }
   .order-datatable-td > div:nth-child(4) img{
    width: 30px;
    height: 30px;
   }
   .order-datatable-td > div:nth-child(5){
     width: 350px;
   }
  .order-datatable-td > div:nth-child(6) p{
    font-size: 12px
  }
   .order-datatable-td > div:nth-child(6){
     width: 90px;
   }
   
 }
 @media (max-width:500px){
   .order-datatable-td > div:nth-child(5){
     width: 150px;
     font-size: 10px
   }
 }
 .order-status-search a{
  color: white;
  background:#1e293b42;
  transition: .3s
 }
 .order-status-search a:hover{
  background:#1e293b61;
 }
 .order-status-search a:nth-child(1).active{
  background:#172c4e;
 }
 .order-status-search a:nth-child(2).active{
  background:#498dfa;
 }
 .order-status-search a:nth-child(3).active{
  background:#ffa32a;
 }
 .order-status-search a:nth-child(4).active{
  background:#06a70e;
 }
 .order-status-search a:nth-child(5).active{
  background:#ff0000;
 }
 .cancel_filter_data{
  display: none;
  transition: .3s
 }
.cancel_filter_data:hover{
  opacity: .7;
}
.order_loader {
    position: absolute;
    inset: 0;
    /*background: #00000024;*/
}
.order_loader .loader {
  width: 45px;
  aspect-ratio: 1;
  --c:no-repeat linear-gradient(#3125a0 0 0);
  background: var(--c), var(--c), var(--c);
  animation: 
    l18-1 1s infinite,
    l18-2 1s infinite;
    top: 42px;
    left: 50%;
    transform: translate(-50%, -50%);
    position: absolute;
}
@keyframes l18-1 {
 0%,100% {background-size:20% 100%}
 33%,66% {background-size:20% 20%}
}
@keyframes l18-2 {
 0%,33%   {background-position: 0    0,50% 50%,100% 100%}
 66%,100% {background-position: 100% 0,50% 50%,0    100%}
}
 .pagination_orders nav ul{
  padding: 10px 0;
 }
</style>
<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
    <form class="ti-validation" id="addForm" action="{{route('admin.orders_setting')}}" method="POST">
      @csrf
      <div class="ti-modal-content">
        <div class="ti-modal-header">
          <h3 class="ti-modal-title">
            إعدادات خاصة
          </h3>
          <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
            <span class="sr-only">Close</span>
            <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
            </svg>
          </button>
        </div> 
        <div class="ti-modal-body" style="overflow-y: visible !important;">
          <div class="space-y-2 mb-5">
            <input type="checkbox" id="hs-basic-usage" @checked(get_setting('order_refresh') == 'on') onchange="$(this).submit();" name="order_refresh" class="ti-switch toggleshow order_refresh">
            <label for="hs-basic-usage" class="font-semibold">تحديت مستمر للبيانات</label>
          </div>
          <div class="space-y-2 mb-5" {{get_setting('order_refresh') == 'off' ? 'style=display:none' : ''}} >
            <label class="ti-form-label mb-0">تحديت كل </label>
            <select class="ti-form-select order_refresh_every" name="order_refresh_every" onchange="$(this).submit();">
                <option @selected(get_setting('order_refresh_every') == '1') value="1">دقيقة</option>
                <option @selected(get_setting('order_refresh_every') == '5') value="5">5 دقائق</option>
                <option @selected(get_setting('order_refresh_every') == '15') value="15">15 دقيقة</option>
                <option @selected(get_setting('order_refresh_every') == '30') value="30">نصف ساعة</option>
                <option @selected(get_setting('order_refresh_every') == '60') value="60">ساعة</option>
            </select>
          </div>
          <div class="text-left">
            <button type="submit" name="" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri ri-refresh-line"></i> تحديت البيانات </button>
          </div>
          
        </div>
      </div>
    </form>
  </div>
</div>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">جميع الطلبات</h5>
          <div>
            <button disabled class="opacity-70 confirm_by_checbox confirm_order_checkbox w-9 h-9 font-bold text-xl rounded-md mr-2 bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>
            <button disabled class="opacity-70 confirm_by_checbox reject_order_checkbox w-9 h-9 font-bold text-xl rounded-md mr-2 bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
            
            <button type="button" style="border-radius: 6px" class="focus_refresh text-lg w-9 h-9 mr-2 bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10">
              <i class="ri-restart-line"></i></button>
            <button type="button" data-hs-overlay="#hs-focus-management-modal" style="border-radius: 6px" class="text-lg w-9 h-9 mr-2 bg-gray-500 text-white hover:bg-gray-600 focus:ring-gray-500 dark:focus:ring-offset-white/10">
              <i class="ri-settings-2-line"></i></button>
              
          </div>
        </div>
        <div class="box-body">
          <div class="mySwiper overflow-hidden my-6 px-3">
            <div class="swiper-wrapper order-status-search md:justify-center">
              <a href="javascript:void(0)" class="active all-status swiper-slide rounded-full py-1 text-xs text-center" data-value="all" style="width:110px">الكل <span class="status_all">{{$all}}</span></a>
              <a href="javascript:void(0)" class="swiper-slide rounded-full py-1 text-xs text-center" data-value="processing" style="width:110px">قيد الإنتضار <span class="status_processing">{{$processing}}</span></a>
              <a href="javascript:void(0)" class="swiper-slide rounded-full py-1 text-xs text-center" data-value="pending" style="width:110px">قيد التنفيد <span class="status_pending">{{$pending}}</span></a>
              <a href="javascript:void(0)" class="swiper-slide rounded-full py-1 text-xs text-center" data-value="completed" style="width:110px">مكتملة <span class="status_completed">{{$completed}}</span></a>
              <a href="javascript:void(0)" class="swiper-slide rounded-full py-1 text-xs text-center" data-value="reject" style="width:110px">مرفوضة <span class="status_reject">{{$reject}}</span></a>
            </div>
          </div>
          <div class="grid grid-cols-6 gap-6">
            <div class="lg:col-span-6 col-span-6">
            <div class="md:flex justify-between mb-2 mt-2 " style="flex-direction: row-reverse;padding: 0 9px;">
              <div class="flex mb-2">
                <input autocomplete="off"  type="text" class="table_search_orders pt-2 pb-2 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" >
                <div class="flex relative">
                  <button style="top: -7px;" class="cancel_filter_data w-5 h-5 bg-danger absolute rounded-full text-white"><i class="ri-close-line"></i></button>
                  <button type="button" style="border-radius: 6px" class="dropdown w-10 mr-2 bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-filter-2-line"></i></button>
                  <div class="hidden absolute px-4 py-3 md:w-80 w-100 bg-white dark:bg-gray-900 shadow-xl border border-gray-600 dark:border-white/10" style="border-radius: 10px; top: 45px; left: -46px; width: 280px; z-index: 1;">
                
                    <div class="space-y-2 mb-3">
                      <h3 class="text-sm font-semibold mb-2 ">تحديد التاريخ</h3>
                      <div class="flex rounded-sm shadow-sm">
                        <div
                            class="px-4 inline-flex items-center min-w-fit ltr:rounded-l-sm rtl:rounded-r-sm border ltr:border-r-0 rtl:border-l-0 border-gray-200 bg-gray-50 dark:bg-black/20 dark:border-white/10">
                            <span class="text-sm text-gray-500 dark:text-white/70"><i
                                    class="ri ri-calendar-line"></i></span>
                        </div>
                        <input type="text"
                            class="ti-form-input ltr:rounded-l-none rtl:rounded-r-none focus:z-10 flatpickr-input"
                            id="daterange" placeholder="إختر التاريخ" readonly name="filer_date">
                    </div>
                    </div>
                    <div class="space-y-2 mb-3" >
                      <h3 class="text-sm font-semibold mb-2 ">إختر المنتج</h3> 
                      <select name="" class="ti-form-select choices-products" id="choices-products">
                        <option value="">إختر المنتج</option>
                        @if ($products->count() > 0)
                            @foreach ($products as $product)
                                <option value="{{$product->id}}">{{$product->name}}</option>
                            @endforeach
                        @endif
                      </select>
                    </div>
                    <div class="space-y-2" >
                      <h3 class="text-sm font-semibold mb-2 ">إختر المستخدم</h3> 
                      <select name="" class="ti-form-select choices-users" id="choices-users">
                        <option value="">إختر المستخدم</option>
                        @if ($users->count() > 0)
                            @foreach ($users as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @endforeach
                        @endif
                      </select>
                    </div>
                  </div> 
                </div>
                <div>
                  <button type="button" style="border-radius: 6px" class="excel_download text-lg w-10 h-10 mr-2 bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-file-excel-2-line"></i></button>
                </div>
              </div>
            </div>
            <div class="relative">
              <div class="order_loader" style="display: none">
                <div class="loader"></div>
              </div>
              <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
                  <div>
                    <input style="border: 1px solid #6366f1" type="checkbox" class="ti-form-checkbox mt-0.5" id="check_all">
                  </div>
                  <div>#</div>
                  <div>إسم المستخدم</div>
                  <div>المنتج</div>
                  <div>اللاعب/المشترك</div>
                  <div>السعر</div>
                  <div>الحالة</div>
                  <div>بتاريخ</div>
                  <div></div>
              </div>
              <div class="orders-content" data-id="{{$orders->count()}}">
              @if ($orders->count() > 0)
                  {!! App\Helpers\AdminPanel::order_details($orders) !!}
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
      </div>
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script src="{{asset('assets/js/swiper.min.js')}}"></script>
<script>
   const products = new Choices(
    '#choices-products',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  ); 
  const users = new Choices(
    '#choices-users',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  ); 
  const swiper = new Swiper(".mySwiper", {
        slidesPerView: "auto",
        spaceBetween: 10,
        freeMode: true,
  }); 
  var lightbox1 = GLightbox({
    selector: ".gallery",
    skin: "single",
    draggable: false,
    keyboardNavigation: false,
    touchNavigation: false,
  });
  const $flatpickr = flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

  $('.pagination a').addClass('orders_pagination');
  $('#check_all').on('click',function(){
      if(this.checked){
          $(".note_checkbox").prop("checked", true);
      } else{
          $(".note_checkbox").prop("checked", false);
      }
  });
  $("html").on('click','#check_all,.note_checkbox',function(){
      if($(".note_checkbox").is(":checked")){
        $('.confirm_by_checbox').prop("disabled", false);
          $(".confirm_by_checbox").removeClass("opacity-70");
    } else { 
        $('.confirm_by_checbox').prop("disabled", true);
          $(".confirm_by_checbox").addClass("opacity-70");
    }
  });
  $('.order-status-search a').on('click',function(){
    var value = $(this).data('value');
    if (value == 'all') {
      $('.order-status-search a').removeClass('active');
      $(this).addClass('active');
    }else if (value != 'all'){
      $('.order-status-search a.all-status').removeClass('active');
      $(this).toggleClass('active');
    }
    $('.order_loader').fadeIn();
    debouncedGetData(); 
  });
  $('.focus_refresh').on('click',function(){
    $('.order_loader').fadeIn();
    debouncedGetData(); 
  });
  $('html').on('click','.search_by_icon',function(){
    var id = $(this).data('id');
    products.setChoiceByValue('');
    users.setChoiceByValue('');
    if ($(this).data('value') == 'user') {
      users.setChoiceByValue(String(id));
    }else if($(this).data('value') == 'product'){
      products.setChoiceByValue(String(id));
    }else if($(this).data('value') == 'field'){
      $('.table_search_orders').val(String(id));
    }
    $('.order_loader').fadeIn();
    debouncedGetData();
  });
  /* ------- order search filter export --- */
       $('html').on('click','.order-wrapper',function(e){
            if (e.target.classList[0] == 'ti-form-checkbox') {
                return;
            }
            $('.order-more-details').not($(this).next()).slideUp('fast');
            $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
            $(this).next().slideToggle('fast');
        });

        $('html').on('keyup','.table_search_orders',function(){
          $('.order_loader').fadeIn();
          debouncedGetData(); 
        });
        $('html').on('change','.flatpickr-input',function(){
            var str = $(this).val();
            if (str.indexOf("to") >= 0){
              $('.order_loader').fadeIn();
              debouncedGetData(); 
            } 
        });
        $('html').on('change','.choices-products,.choices-users',function(){
         $('.order_loader').fadeIn();
         debouncedGetData(); 
            
        });
        $('html').on('click','.pagination a',function(e){
                e.preventDefault(); 
                var page = $(this).attr('href').split('page=')[1];
                $('.order_loader').fadeIn();
                get_full_data_order(page);
        });
        $('html').on('click','.cancel_filter_data',function(){
          $flatpickr.clear();
         products.setChoiceByValue('');
         users.setChoiceByValue('');
          $('.table_search_orders').val('');

         $('.order_loader').fadeIn();
         debouncedGetData(); 
        });
        function debounce(func, wait) {
          let timeout;
          return function() {
              const context = this, args = arguments;
              clearTimeout(timeout);
              timeout = setTimeout(() => func.apply(context, args), wait);
          };
        }
        const debouncedGetData = debounce(get_full_data_order, 300);

        function get_full_data_order(page = 1){
            var search = $('.table_search_orders').val();
            var datetime = $('.flatpickr-input').val();
            var user = $('.choices-users').val();
            var product = $('.choices-products').val();
            
            var ch_list = Array();
            $('.order-status-search a').each(function () {
              if ($(this).hasClass('active') && $(this).attr('data-value') != 'all') {
                ch_list.push($(this).attr('data-value'));
              }
            });
            if (datetime != '' || user != '' || product != '' || search != '') {
              $('.cancel_filter_data').show();
            }else{
              $('.cancel_filter_data').hide();
            }
            $.ajax({
                url: "{{route('admin.orders_search')}}?page="+page,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data:{
                "_token": "{{ csrf_token() }}",
                search:search,
                datetime:datetime,
                product:product,
                user:user,
                status:ch_list,
                page:page,
                },
                success: function(response) {
                    
                    setTimeout(function() { 
                      $('.order_loader').fadeOut();
                      if (response.msg == 'warning') {
                          $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-100 dark:bg-gray-800 md:p-6 p-4 rounded-xl "> <span class="md:text-base text-sm">لايوجد بيانات لعرضها</span> </div>');
                          
                      }else{
                          
                        
                        $.each(response.status, function(index, element) {
                          $('.status_'+index).text(element);
                        });
                          $('.orders-content').html(response.message);
                           $('.pagination a').addClass('orders_pagination');
                      }
                      
                    }, 500);
                }
            });
        }
        /*---------end -----*/
 
  $("html").on('click','.confirm_order', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'هل أنت متأكد',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ff4e6f',
      cancelButtonColor: '#ff4e6f',
      confirmButtonText: 'تأكيد الطلب',
      cancelButtonText: 'تراجع',
      input: 'textarea',
      inputPlaceholder: 'بيانات إضافية ...'
    }).then((result) => {
      if (result.isConfirmed) {
        var this_value = $(this).data('value');
        $.ajax({
            url: "{{route('admin.complete_order')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:this_value,
            reason:result.value,
            },
            success: function(response) {
                Swal.fire(
                  response.message,
                  '',
                  response.msg
                ).then((result) => {
                  $('.order_loader').fadeIn();
                  debouncedGetData(); 
                })
            },
            error: function(response) {
            }
        });
      }
    });
  });
 
  $("html").on('click','.reject_order', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'سبب رفض الطلب',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'رفض الطلب',
      cancelButtonText: 'إلغاء',
      input: 'textarea',
      inputPlaceholder: 'سبب الرفض ...'
    }).then((result) => {
      if (result.isConfirmed) {
      var this_value = $(this).data('value');
      $.ajax({
          url: "{{route('admin.reject_order')}}",
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          data:{
          "_token": "{{ csrf_token() }}",
          value:this_value,
          reason:result.value,
          },
          success: function(response) {
            
              Swal.fire(
                response.message,
                '',
                response.msg
              ).then((result) => {
                $('.order_loader').fadeIn();
                debouncedGetData(); 
              })
            
          },
          error: function(response) {
              
          }
      });
    }
    });
  });
  $("html").on('click','.confirm_order_checkbox', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'هل أنت متأكد',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ff4e6f',
      cancelButtonColor: '#ff4e6f',
      confirmButtonText: 'تأكيد الطلب',
      cancelButtonText: 'تراجع',
      input: 'textarea',
      inputPlaceholder: 'بيانات إضافية ...'
    }).then((result) => {
      if (result.isConfirmed) {
        var values = Array();
        $(".note_checkbox:checked").each(function(){
          values.push($(this).val());
        });
        $.ajax({
            url: "{{route('admin.complete_order_checkbox')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            values:values,
            reason:result.value,
            },
            success: function(response) {
                Swal.fire({
                  icon : response.msg,
                  html : response.message,
                }).then((result) => {
                  $('.order_loader').fadeIn();
                  debouncedGetData();
                  $('#check_all').prop("checked", false);
                })
            },
            error: function(response) {
            }
        });
      }
    });
  });
  $("html").on('click','.reject_order_checkbox', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'سبب رفض الطلب',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'رفض الطلب',
      cancelButtonText: 'إلغاء',
      input: 'textarea',
      inputPlaceholder: 'سبب الرفض ...'
    }).then((result) => {
      if (result.isConfirmed) {
        var values = Array();
        $(".note_checkbox:checked").each(function(){
          values.push($(this).val());
        });
        $.ajax({
            url: "{{route('admin.reject_order_checkbox')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            values:values,
            reason:result.value,
            },
            success: function(response) {
                Swal.fire({
                  icon : response.msg,
                  html : response.message,
                }).then((result) => {
                  $('.order_loader').fadeIn();
                  debouncedGetData();
                  $('#check_all').prop("checked", false);
                })
            },
            error: function(response) {
            }
        });
      }
    });
  });
  
  //************--------custom refresh script ---------------------------


  
if ($('.order_refresh').is(":checked")) {
  var time = $('.order_refresh_every').val();
  var second = (time * 60) * 1000;
  
  const order_refresh = setInterval(refresh_table, second);//debouncedGetData
}
function refresh_table(){
  $('.order_loader').fadeIn();
  debouncedGetData();
}

//end ************--------custom refresh script ---------------------------
$("html").on('click','.excel_download', function(e) {
    e.preventDefault();
    var search = $('.table_search_orders').val();
    var datetime = $('.flatpickr-input').val();
    var user = $('.choices-users').val();
    var product = $('.choices-products').val();
    
    var ch_list = Array();
    $('.order-status-search a').each(function () {
      if ($(this).hasClass('active') && $(this).attr('data-value') != 'all') {
        ch_list.push($(this).attr('data-value'));
      }
    });
    if (datetime != '' || user != '' || product != '') {
      $('.cancel_filter_data').show();
    }else{
      $('.cancel_filter_data').hide();
    }

    Swal.fire({
      title: 'هل أنت متأكد',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ff4e6f',
      cancelButtonColor: '#ff4e6f',
      confirmButtonText: 'تحميل البيانات',
      cancelButtonText: 'تراجع',
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
            url: "{{route('admin.order_excel_export')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            search:search,
            datetime:datetime,
            product:product,
            user:user,
            status:ch_list,
            },
            success: function(response) {
              var blob = new Blob([response]);
              var link = document.createElement('a');
              link.href = window.URL.createObjectURL(blob);
              link.download = 'orders.xls';
              link.click();
            },
            error: function(response) {
            }
        });
      }
    });
  });

</script>
@endpush