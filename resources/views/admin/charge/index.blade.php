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

  <div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <form class="ti-validation" id="addForm" action="{{route('admin.charge.store')}}" method="POST">
        @csrf
        <div class="ti-modal-content">
          <div class="ti-modal-header">
            <h3 class="ti-modal-title">
              ملاحظة جديدة
            </h3>
            <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
              <span class="sr-only">Close</span>
              <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
              </svg>
            </button>
          </div> 
          <div class="ti-modal-body" style="overflow-y: visible !important;">
         
            <div class="space-y-2 mb-3">
              <label class="ti-form-label mb-0">إختر المستخدم </label>
              <select class="ti-form-select " id="choose_dist" name="user_id" >
                <option value="">إختر</option>
                @if (count($users) > 0)
                    @foreach ($users as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>  
                    @endforeach
                @endif
              </select>
            </div>
            <div class="space-y-2 mb-5">
              <label class="ti-form-label mb-0">المبلغ </label>
              <input type="number" class="my-auto ti-form-input " name="amount" step="0.01" min="0"   >
            </div>
            <div class="space-y-2 mb-3">
              <label class="ti-form-label mb-0">نوع العملية </label>
              <select class="ti-form-select" name="type">
                <option value="">إختر</option>
                <option value="add">إضافة</option>
                <option value="withdraw">سحب</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="input-label" class="ti-form-label">الملاحظة </label>
              <textarea name="notes" class="note_input_field ti-form-input" rows="4"></textarea>
            </div>
          </div>
          <div class="ti-modal-footer">
            <button type="button" class="hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
              إلغاء
            </button>
            <button id="saveBtn" class="addNewNote ti-btn ti-btn-primary">
              إنشاء
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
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
  


    $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
          $("#saveBtn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد الإنشاء ...').attr('disabled', 'disabled');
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
                  
                  $('input, select').removeClass('!border-danger');
                  $('.errorspan').remove();
                  if (response.msg == 'warning') {
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else if(response.msg == 'danger'){
                    $('.ti-modal-body').append('<span class="errorspan text-danger">'+response.message+'</span>');
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                  }else{
                    setTimeout(function() { 
                      $("#saveBtn").html('إنشاء').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إنشاء العملية بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.charge.index')}}';
                      })
                    }, 2000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('إنشاء').removeAttr('disabled');
              }
          });
      });

 
  })();
</script>

  

@endpush