@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')
<style>
  .order-datatable-th{
    display: flex;
   }
   table tr td{
    word-wrap: break-word;
   }
  .order-datatable-td > div:nth-child(1){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 250px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 70px;
  }
  .order-datatable-td > div:nth-child(9){
    width: 150px;
  }

  @media (max-width:1400px){
   
 .order-datatable-td > div:nth-child(1){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 250px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 80px;
  }
  .order-datatable-td > div:nth-child(9),
  .order-datatable-td > div:nth-child(4),
  .order-datatable-td > div:nth-child(5),
  .order-datatable-td > div:nth-child(6){
    display: none;
  }
   
 }
 @media (max-width:750px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div:nth-child(3){
    display: none;
  }
   
 }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-x-5">
  <div class="col-span-12 md:col-span-4 xxl:col-span-4">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="javascript:void(0);" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                      <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium "><i class="ri-check-line"></i></span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">${{$completed}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">المكتملة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 md:col-span-4 xxl:col-span-4">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="javascript:void(0);" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-warning/20 text-warning text-xl font-medium "><i class="ri-time-line"></i></span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">${{$pending}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">قيد الإنتضار</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 md:col-span-4 xxl:col-span-4">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="javascript:void(0);" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-danger/20 text-danger text-xl font-medium "><i class="ri-forbid-2-line"></i></span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">${{$reject}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">المرفوضة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">طلبات شحن الرصيد</h5>
        </div>
        <div class="box-body ">
          <div class="relative">
            <div class="md:flex justify-between mb-2 mt-2 " style="flex-direction: row-reverse;padding: 0 9px;">
              <div class="flex mb-2">
                <input autocomplete="off"  type="text" class="table_search_users pt-2 pb-2 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" >
              </div>
            </div>
            <div class="order_loader" style="display: none">
              <div class="loader"></div>
            </div>
            <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
              <div>رقم العملية</div>
              <div>المستخدم</div>
              <div>وسيلة الدفع</div>
              <div>المبلغ المدفوع</div>
              <div>العمولة</div>
              <div>المجموع</div>
              <div>المبلغ المستلم</div>
              <div>الحالة</div>
              <div>تاريخ الطلب</div>
            </div>
            <div class="table-content" data-id="{{$transactions->count()}}">
            @if ($transactions->count() > 0)
              {!! App\Helpers\AdminPanel::deposit_requests_table($transactions) !!}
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
  <!-- End::row-1 -->
@endsection
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>

<script>
var url = '{{route('admin.recharge_request')}}'; 
  function get_parm(){
    const searchtext = $('.table_search_users').val();
    return {
            "_token": "{{ csrf_token() }}",
            search:searchtext
            };
  } 
$('html').on('click','.order-wrapper',function(e){
    e.preventDefault();
    
      $('.order-more-details').not($(this).next()).slideUp('fast');
      $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
      $(this).next().slideToggle('fast');
  });
  

  var lightbox1 = GLightbox({
    selector: ".gallery",
    skin: "single",
    draggable: false,
    keyboardNavigation: false,
    touchNavigation: false,
  });
  flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

  $("html").on('click','.confirm_order', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'هل انت متأكد',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'تأكيد العميلة',
      confirmButtonColor: '#ff4e6f',
      cancelButtonText: "تراجع",
      cancelButtonColor: '#ff4e6f !important',
    }).then((result) => {
      if (result.isConfirmed) {
        var this_value = $(this).data('value');
        $.ajax({
            url: "{{route('admin.complete_transaction')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:this_value,
            },
            success: function(response) {
                Swal.fire(
                  response.message,
                  '',
                  response.msg
                ).then((result) => {
                  window.location.href = "{{route('admin.recharge_request')}}";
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
      title: 'سبب رفض العملية',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'رفض العملية',
      cancelButtonText: 'إلغاء',
      input: 'textarea',
      inputPlaceholder: 'سبب الرفض ...'
    }).then((result) => {
      if (result.isConfirmed) {
      var this_value = $(this).data('value');
      $.ajax({
          url: "{{route('admin.reject_transaction')}}",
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
                window.location.href = "{{route('admin.recharge_request')}}";
              })
            
          },
          error: function(response) {
              
          }
      });
    }
    });
  });
</script>
@endpush