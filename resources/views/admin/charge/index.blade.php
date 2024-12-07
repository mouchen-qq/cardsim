@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 130px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 100px;
  }
@media (max-width:1400px){
  .order-datatable-td > div:nth-child(1){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 130px;
  }
  .order-datatable-td > div:nth-child(7){
    display: none;
  }
  .order-datatable-td > div:nth-child(8){
    width: 100px;
  }
  
}
 @media (max-width:750px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div:nth-child(1){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 250px;
  }
  
  .order-datatable-td > div:nth-child(5){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(6),
  .order-datatable-td > div:nth-child(3),
  .order-datatable-td > div:nth-child(4),
  .order-datatable-td > div:nth-child(7),
  .order-datatable-td > div:nth-child(8){
    display: none;
  }
   
 }
 </style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">عمليات التعبئة</h5>
          <div>
            @can('create', App\Models\ChargeBalance::class)
              <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> <span>إرسال دفعة</span></a>
              @endcan
          </div>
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
              <div>النوع</div>
              <div>العملية</div>
              <div>المبلغ</div>
              <div>الرصيد</div>
              <div>ملاحظات</div>
              <div>تاريخ الإنشاء</div>
            </div>
            <div class="table-content" data-id="{{$charge->count()}}">
            @if ($charge->count() > 0)
              {!! App\Helpers\AdminPanel::charge_table($charge) !!}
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

  
@include('admin.charge.template.addCharge')
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
 var url = '{{route('admin.charge.index')}}'; 
  function get_parm(){
    const searchtext = $('.table_search_users').val();
    return {
            "_token": "{{ csrf_token() }}",
            search:searchtext
            };
  } 
  $('#choose_dist').select2();

  (function () {
    "use strict";


    $('html').on('click','.order-wrapper',function(e){
      e.preventDefault();
      
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
    });
  

  })();
</script>

  

@endpush