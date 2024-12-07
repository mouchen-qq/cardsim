@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/table-mobile-style.css')}}">
@endpush
@section('content')

<style>
  .order-datatable-td div{
  }
  .order-datatable-th{
    display: flex;
    align-items: center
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
    width: 250px;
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
      width: 250px;
    }
    .order-datatable-td > div:nth-child(6){
      width: 200px;
    }
    .order-datatable-td > div:nth-child(7){
      width: 200px;
    }
 }
 @media (max-width:750px){
  .main-content,
   .box-body{
    padding: 5px
   }
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div{
      padding: 3px
    }
   .order-datatable-td > div:nth-child(2),
    .order-datatable-td > div:nth-child(4),
    .order-datatable-td > div:nth-child(5),
    .order-datatable-td > div:nth-child(7){
      display: none;
    }
    .order-datatable-td > div:nth-child(1){
      width: 100px;
    }
    .order-datatable-td > div:nth-child(3){
      width: 300px;
    }
    .order-datatable-td > div:nth-child(6){
      width: 200px;
    }
   
 }
 .sortable .sort_button{
  background: #4bcb50;
 }
 .sortable .item_drag_company{
  border: 1px solid #6f6f6f;
 }
</style>

<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
    <form class="ti-validation" id="addForm" action="{{route('admin.product_edit_custom_price')}}" method="POST"><!--  -->
      @csrf
      <div class="ti-modal-content">
        <div class="ti-modal-header">
          <h3 class="ti-modal-title">
            تعديل السعر
          </h3>
          <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
            <span class="sr-only">Close</span>
            <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
            </svg>
          </button>
        </div> 
        <div class="ti-modal-body" style="overflow-y: visible !important;">
          <div class="mb-3">
            <label for="input-label" class="ti-form-label">تكلفة المنتج </label>
            <input type="text" name="value" class="note_input_field ti-form-input edited_product_price" >
            <input type="text" name="id" class="hidden note_input_field ti-form-input edited_product_id" >
          </div>
        </div>
        <div class="ti-modal-footer">
          <button type="button" class="hideNewNote hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
            إلغاء
          </button>
          <button type="submit" id="saveBtn" class="addNewNote ti-btn ti-btn-primary hover:bg-info">
            تعديل
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
  <div class="grid grid-cols-12 gap-x-5">
    <div class="col-span-12 md:col-span-4 xxl:col-span-4">
        <div class="box">
            <div class="box-body relative">
                <a aria-label="anchor" href="javascript:void(0);" class="absolute w-full h-full inset-0"></a>
                <div class="flex items-center">
                    <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                        <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium "><i class="ri-shopping-bag-line"></i></span>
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
            <h5 class="box-title">جميع المنتجات</h5>
            <div>
              <a href="{{route('admin.products.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-line"></i> <span>إضافة منتج</span></a>
            </div>
          </div>
          <div class="box-body ">
            <div class="relative">
              <div class="grid md:grid-cols-4 grid-cols-2 gap-2 mb-5">
                <div class="space-y-2">
                  <input style="" type="checkbox" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" id="product_status" value="active">
                  <label for="product_status" class="">مخفي</label>
                </div>
                <div class="space-y-2">
                  <input style="" type="checkbox" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" id="product_visibility" value="active">
                  <label for="product_visibility" class="">غير متوفر</label>
                </div>
                <div class="space-y-2 col-span-2">
                  <input style="" type="checkbox" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" id="out_of_stock" value="active">
                  <label for="out_of_stock" class="">نفد من المخزون (أقل من 5 قطع)</label>
                </div>
              </div>
              <div class="md:flex justify-between" style="flex-direction: row-reverse;">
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
                  
                </div>
              </div>
              <div class="order_loader" style="display: none">
                <div class="loader"></div>
              </div>
              <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
                  <div>#</div>
                  <div>متوفر</div>
                  <div>إسم المنتج</div>
                  <div>الشركة</div>
                  <div>نوع المنتج</div>
                  <div>تكلفة المنتج</div>
                  <div>سعر البيع</div>
              </div>
              <div class="table-content drag_company" data-id="{{$products->count()}}">
              @if ($products->count() > 0)
                {!! App\Helpers\AdminPanel::products_table($products) !!}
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
$('.actions').html('<button type="button" class="ti-btn ti-btn-light ti-btn-primary sort_button"><svg class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12"></path> </svg> ترتيب</button>')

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
      modal:"App\\Models\\Products",
      },
      success: function(response) {

      }
  });

}
   var url = '{{route('admin.products.index')}}'; 
  function get_parm(){
    var searchtext = $('.table_search_users').val();
    var status = $('#product_status:checked').val() || '';
    var visibility = $('#product_visibility:checked').val() || '';
    var outofstock = $('#out_of_stock:checked').val() || '';
    const perPage = $('.table_per_page').val();
    return {
            "_token": "{{ csrf_token() }}",
            search:searchtext,
            status:status,
            visibility:visibility,
            outofstock:outofstock,
            perPage:perPage
            };
  }     
  $('html').on('change','.change_data_visibility',function(){
   if ($(this).is(':checked')) {
    $(this).closest('.order-wrapper').next().find('.change_data_visibility').prop("checked", true);
  
   }else{
    $(this).closest('.order-wrapper').next().find('.change_data_visibility').prop("checked", false);
   }
  });
  $('html').on('click','.edit_product_price',function(){
    var price = $.trim($(this).closest('span').prev().text());
    var id = $(this).data('id');
    $('.edited_product_price').val(price);
    $('.edited_product_id').val(id);
    
  });
    //slideup details
    $('html').on('click','.order-wrapper',function(e){
      if (e.target.classList[0] == 'edit_product_price' || e.target.classList[0] == 'ti-switch'  || e.target.classList[0] == 'show_img_company') {
          return;
      }
      e.preventDefault();
      
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
    });
    $('html').on('change','#product_status,#product_visibility,#out_of_stock,.table_per_page' , function () {
        var parms = get_parm();
        get_full_data(1,parms,url); 
    });
    
        $('html').on('submit','#addForm',function(e){
          e.preventDefault();
          if (!$.isNumeric($('.edited_product_price').val())) {
            Swal.fire({
                  icon: 'warning',
                  title: 'مسموح بالارقام فقط',
                  showConfirmButton: false,
                  timer: 1500
                });
          }else{
            var link = $("#addForm").attr('action');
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
                  Swal.fire({
                    icon: 'success',
                    title: 'تم التعديل بنجاح',
                    showConfirmButton: false,
                    timer: 1500
                  });
                  var id = $('.edited_product_id').val();
                  var value = $('.edited_product_price').val();
                  $(".edit_product_price[data-id='"+id+"']").closest('span').prev().text(value);
                  $('.hideNewNote').click();

                },
                error: function(response) {
                    
                }
            });
          }
          
        });
    //-------------------------------------
   /*Basic Gallery */
   var lightbox = GLightbox({
    selector: '.glightbox'
  });
  lightbox.on('slide_changed', ({ prev, current }) => {
    const { slideIndex, slideNode, slideConfig, player } = current;
  });
  var lightbox1 = GLightbox({
    selector: ".gallery"
  });
  (function () {
    "use strict";

    //
    $('html').on('change','.change_data_visibility',function(){
    var checked = $(this).is(":checked") ? 'active' : 'inactive';
      $.ajax({
              url: '{{route('admin.change_data_visibility')}}',
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data: {
                "_token": "{{ csrf_token() }}",
                id : $(this).data('id'),
                type : checked
              },
              success: function(response) {
                
              },
              error: function(response) {
              }
          });
    });
    $('html').on('click','.delete_item',function(){

      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف المنتج',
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
    title: 'تم حدف المنتج بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif


@endpush