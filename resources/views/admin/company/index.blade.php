@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
@endpush
@section('content') 
<style>
  .order-datatable-td div{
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
    width: 250px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 250px;
  }
  .order-datatable-td > div:nth-child(6){
    width: 200px;
  }

  @media (max-width:1200px){
   
    .order-datatable-td > div:nth-child(1){
      width: 100px;
    }
    .order-datatable-td > div:nth-child(2){
      width: 200px;
    }
    .order-datatable-td > div:nth-child(3){
      width: 200px;
    }
    .order-datatable-td > div:nth-child(4){
      width: 150px;
    }
    .order-datatable-td > div:nth-child(5){
      width: 100px;
    }
    .order-datatable-td > div:nth-child(6){
      width: 120px;
    }
   
 }
 @media (max-width:750px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div{
      padding: 3px
    }
   .order-datatable-td > div:nth-child(2),
    .order-datatable-td > div:nth-child(4),
    .order-datatable-td > div:nth-child(5),
    .order-datatable-td > div:nth-child(6){
      display: none;
    }
    .order-datatable-td > div:nth-child(1){
      width: 100px;
    }
    .order-datatable-td > div:nth-child(3){
      width: 300px;
    }
   
 }
 .sortable .sort_button{
  background: #4bcb50;
 }
 .sortable .item_drag_company{
  border: 1px solid #6f6f6f;
 }
</style>
<div class="grid grid-cols-12 gap-x-5">
  <div class="col-span-12 md:col-span-4 xxl:col-span-4">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="javascript:void(0);" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                      <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium "><i class="ri-link"></i></span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$all}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">الكل</span>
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
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium "><i class="ri-check-line"></i></span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$active}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">النشطة</span>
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
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$inactive}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">الغير نشطة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">الشركات</h5>
          <div>
            <a href="{{route('admin.companies.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> 
            <span>إضافة شركة</span>
            </a>
          </div>
        </div>
        <div class="box-body ">
          <div class="relative">
            <div class="md:flex justify-between mb-2 mt-2 " style="flex-direction: row-reverse;padding: 0 9px;">
              <div class="flex mb-2">
                <input autocomplete="off"  type="text" class="table_search_users pt-2 pb-2 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" >
                <select name="show_all" id="" class="table_per_page ti-form-select md:w-28 w-24 text-xs mr-2">
                  <option value="15">عرض 15</option>
                  <option value="50">عرض 50</option>
                  <option value="100">عرض 100</option>
                  <option value="200">عرض 200</option>
                  <option value="500">عرض 500</option>
                </select>
              </div>
              <div class="actions">
                <button type="button" class="ti-btn ti-btn-danger sort_button"><svg class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12"></path> </svg></button>
              </div>
            </div>
            <div class="order_loader" style="display: none">
              <div class="loader"></div>
            </div>
            <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
                <div>#</div>
                <div>الحالة</div>
                <div>الإسم</div>
                <div>الفئة</div>
                <div>الكمية</div>
                <div>الفئة</div>
            </div>
            <div class="table-content drag_company" data-id="{{$companies->count()}}">
            @if ($companies->count() > 0)
              {!! App\Helpers\AdminPanel::companies_table($companies) !!}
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
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>

<script src="https://unpkg.com/sortablejs-make/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>

<script>

let isSortableEnabled = false;

$('.drag_company').sortable({
    group: 'list',
    animation: 200,
    ghostClass: 'ghost',
    onSort: reportActivity,
    disabled: !isSortableEnabled
}); 
$('html').on('click','.sort_button',function () {
  isSortableEnabled = !isSortableEnabled;
  $('.drag_company').sortable('option', 'disabled', !isSortableEnabled);

  if (isSortableEnabled) {
    $('.box-body').addClass('sortable');
  }else{
    $('.box-body').removeClass('sortable');
  }
  
})
function reportActivity() {
  var product_list=Array();
  $('.item_drag_company').each(function () {
    product_list.push($(this).attr('data-id'));
  });
  
  $.ajax({
      url: "{{route('admin.sort_items')}}",
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      data:{
      "_token": "{{ csrf_token() }}",
      value:product_list,
      modal:"App\\Models\\Company",
      },
      success: function(response) {
       
      }
  });

}
  var lightbox1 = GLightbox({
      selector: ".gallery",
      skin: "single",
      draggable: false,
      keyboardNavigation: false,
      touchNavigation: false,
  });

  var url = '{{route('admin.companies.index')}}'; 
  function get_parm(){
    const searchtext = $('.table_search_users').val();
    const perPage = $('.table_per_page').val();
    return {
            "_token": "{{ csrf_token() }}",
            search:searchtext,
            perPage:perPage
            };
  } 
  $('html').on('change','.table_per_page' , function () {
        var parms = get_parm();
        get_full_data(1,parms,url); 
    });
    
  (function () {
    "use strict";

    $('html').on('click','.order-wrapper',function(e){
      if (e.target.classList[0] == 'edit_product_price' || e.target.classList[0] == 'ti-switch'  || e.target.classList[0] == 'show_img_company') {
          return;
      }
      e.preventDefault();
      
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
    });
    
    $('html').on('click','.delete_item',function(){
      
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف الشركة',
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
    title: 'تم حدف الشركة بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush