@extends('layouts.admin')
@push('css')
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
    width: 100px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 300px;
  }
  .order-datatable-td > div:nth-child(4){
    width: 500px;
  }
  .order-datatable-td > div:nth-child(5){
    width: 150px;
  }

 @media (max-width:450px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div:nth-child(1){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(2){
    width: 60px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 200px;
  }
  .order-datatable-td > div:nth-child(4){
    display: none;
  }
  .order-datatable-td > div:nth-child(5){
    width: 50px;
  }
   
 }
 </style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">طرق الدفع</h5>
          <div>
            @can('create', App\Models\PaymentMethods::class)
            <a href="{{route('admin.payments.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> <span>إضافة وسيلة دفع</span></a>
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
              <div>الحالة</div>
              <div>الصورة</div>
              <div>إسم البنك</div>
              <div>معلومات الدفع</div>
              <div>العمولة</div>
            </div>
            <div class="table-content" data-id="{{$payments->count()}}">
            @if ($payments->count() > 0)
              {!! App\Helpers\AdminPanel::payment_methods_table($payments) !!}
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

<script>


  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
  var url = '{{route('admin.payments.index')}}'; 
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

    $('html').on('click','.delete_item',function(){
      
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف وسيلة الدفع',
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
    title: 'تم حدف وسيلة الدفع بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush