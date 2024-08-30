@extends('layouts.admin')
@push('css')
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
    width: 50px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 70px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 100px;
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
  .order-datatable-td > div:nth-child(7){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 120px;
  }
  .order-datatable-td > div:nth-child(9){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(10){
    width: 110px;
  }
  .order-datatable-td > div:nth-child(11){
    width: 110px;
  }
  @media (max-width:1400px){
    .order-datatable-td > div:nth-child(1){
    width: 50px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(7){
    width: 100px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 120px;
  }
  .order-datatable-td > div:nth-child(9){
    width: 150px;
  }
  .order-datatable-td > div:nth-child(10){
    width: 110px;
  }
  .order-datatable-td > div:nth-child(5),
  .order-datatable-td > div:nth-child(6),
  .order-datatable-td > div:nth-child(11){
    display: none;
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
    width: 40px;
  }
  
  .order-datatable-td > div:nth-child(2){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(8){
    width: 50px;
  }
  .order-datatable-td > div:nth-child(3),
  .order-datatable-td > div:nth-child(10),
  .order-datatable-td > div:nth-child(7),
  .order-datatable-td > div:nth-child(5),
  .order-datatable-td > div:nth-child(6),
  .order-datatable-td > div:nth-child(9){
    display: none;
  }
   
 }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">جميع الوكلاء</h5>
          <div>
            <a href="{{route('admin.distributor.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> <span>إضافة وكيل</span></a>
          </div>
        </div>
        <div class="box-body ">
        <div class="relative">
            <div class="md:flex justify-end mb-2 mt-2 ">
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
                <div>الصورة</div>
                <div>الإسم</div>
                <div>الإيميل</div>
                <div>الهاتف</div>
                <div>الرصيد</div>
                <div>الأرباح</div>
                <div>عدد المستخدمين</div>
                <div>نسبة الربح</div>
                <div>أخر إتصال</div>
            </div>
            <div class="table-content" data-id="{{$users->count()}}">
            @if ($users->count() > 0)
              {!! App\Helpers\AdminPanel::dist_table($users) !!}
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
<script> 

var url = '{{route('admin.distributor.index')}}'; 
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
    if (e.target.classList[0] == 'ti-form-checkbox' || e.target.classList[0] == 'ti-switch') {
        return;
    }
      e.preventDefault();
    
      $('.order-more-details').not($(this).next()).slideUp('fast');
      $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
      $(this).next().slideToggle('fast');
  });

$("html").on('click','.delete_item',function(){       
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف الوكيل',
        confirmButtonColor: '#ff4e6f',
        cancelButtonText: "تراجع",
        cancelButtonColor: '#ff4e6f !important',
      }).then((result) => {
        if (result.isConfirmed) {
          $(this).next().submit();
        }
      });
    });

 
  })();
</script>
@if(session()->has('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'تم حدف الوكيل بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush