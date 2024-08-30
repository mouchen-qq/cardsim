@extends('layouts.admin')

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
    width: 100px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 200px;
  }
  @media (max-width:1200px){
   .order-datatable-td > div:nth-child(1){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 200px;
  }
 }
 @media (max-width:750px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div{
      padding: 3px
    }
    .order-datatable-td > div:nth-child(1){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4),
  .order-datatable-td > div:nth-child(5),
  .order-datatable-td > div:nth-child(6),
  .order-datatable-td > div:nth-child(7){
    display: none
  }
   
 }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">بيانات جميع المنتجات</h5>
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
                <div>#</div>
                <div>الحالة</div>
                <div>الرمز</div>
                <div>المنتج</div>
                <div>تاريخ رفعها</div>
                <div>المستخدم</div>
                <div>تاريخ الشراء</div>
            </div>
            <div class="table-content" data-id="{{$pins->count()}}">
            @if ($pins->count() > 0)
              {!! App\Helpers\AdminPanel::productData_table($pins) !!}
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

<script>
 
 var url = '{{route('admin.productsdata.index')}}'; 
    function get_parm(){
      const searchtext = $('.table_search_users').val();
      return {
              "_token": "{{ csrf_token() }}",
              search:searchtext
              };
    }  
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