@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">

@endpush

@section('content')
<style>
  .select2{
    width: 100% !important;
  }
  .order-datatable-th{
    display: flex;
   }
   table tr td{
    word-wrap: break-word;
   }
  .order-datatable-td > div:nth-child(1){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 200px;
  }
@media (max-width:1400px){
  .order-datatable-td > div:nth-child(1){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 200px;
  }
  
}
 @media (max-width:450px){
  
  .order-datatable-td > div:nth-child(1){
    width: 50px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 140px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 70px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 70px;
  }
  .order-datatable-td > div:nth-child(4),
  .order-datatable-td > div:nth-child(6){
    display: none;
  }
   
 }
 </style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">سجل المعاملات</h5>
          </div>
        <div class="box-body "> 
          <div class="relative">
            <div class="md:flex justify-end mb-2 mt-2 gap-3" >
              <div class="space-y-2 mb-3">
                <div class="flex rounded-sm shadow-sm">
                  <div
                      class="px-4 inline-flex items-center min-w-fit ltr:rounded-l-sm rtl:rounded-r-sm border ltr:border-r-0 rtl:border-l-0 border-gray-200 bg-gray-50 dark:bg-black/20 dark:border-white/10">
                      <span class="text-sm text-gray-500 dark:text-white/70"><i
                              class="ri ri-calendar-line"></i></span>
                  </div>
                  <input type="text" value="{{request()->filer_date}}"
                      class="ti-form-input ltr:rounded-l-none rtl:rounded-r-none focus:z-10 flatpickr-input"
                      id="daterange" placeholder="إختر التاريخ" readonly name="filer_date">
                </div>
              </div>
              <div class="space-y-2  mb-3" >
                <select name="filer_status" class="ti-form-select" id="action">
                  <option value="">إختر العملية (الكل)</option>
                  <option value="neworder">طلب جديد</option>
                  <option value="rejectedorder">تعويض على طلبية</option>
                  <option value="byvoucher">الشحن بقسيمة</option>
                  <option value="addsolde">إضافة رصيد</option>
                  <option value="substractsolde">سحب رصيد</option>
                  <option value="newdeposit">إيداع جديد</option>
                  <option value="canceldeposit">إيداع ملغى تم قبوله مسبقا</option>
                  <option value="complteRorder">طلب مكتمل تم رفضه مسبقا</option>
                </select>
              </div>
              <div class="flex mb-3">
                <input autocomplete="off"  type="text" class="table_search_users pt-3 pb-3 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" >
              </div>
            </div>
            <div class="order_loader" style="display: none">
              <div class="loader"></div>
            </div>
            <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
              <div>#</div>
              <div>المستخدم</div>
              <div>القيمة</div>
              <div>الرصيد</div>
              <div>العملية</div>
              <div>التاريخ</div>
            </div>
            <div class="table-content" data-id="{{$userlogs->count()}}">
            @if ($userlogs->count() > 0)
              {!! App\Helpers\AdminPanel::userlogs_table($userlogs) !!}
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
@endsection 
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script>
     var url = '{{route('admin.userslogs.index')}}'; 
  function get_parm(){
    const searchtext = $('.table_search_users').val();
        var datetime = $('#daterange').val();
        var action = $('#action').val();
    return {
            "_token": "{{ csrf_token() }}",
            search:searchtext,
            datetime:datetime,
            action:action
            };
  } 
  $('html').on('change','#action,#daterange' , function () {
    var parms = get_parm();
    get_full_data(1,parms,url);
    });
  $('html').on('click','.order-wrapper',function(e){
      e.preventDefault();
      
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
    });
    
  flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

</script>
@endpush