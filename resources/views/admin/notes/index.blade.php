@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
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
    width: 200px;
  }
  .order-datatable-td > div:nth-child(3){
    width: 800px;
  }


  @media (max-width:1200px){
   
    .order-datatable-td > div:nth-child(1){
      width: 100px;
    }
    .order-datatable-td > div:nth-child(2){
      width: 200px;
    }
    .order-datatable-td > div:nth-child(3){
      width: 800px;
    }
  
  
   
 }
 @media (max-width:750px){
  
   .order-datatable-th > div{
    font-size: 10px
   }
   .order-datatable-td > div{
      padding: 3px
    }
   .order-datatable-td > div:nth-child(4){
      display: none;
    }
    .order-datatable-td > div:nth-child(1){
      width: 40px;
    }
    .order-datatable-td > div:nth-child(2){
      width: 60px;
    }
    .order-datatable-td > div:nth-child(3){
      width: 300px;
    }
   
 }
</style>
<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
    <form class="ti-validation" id="addForm" action="{{route('admin.notes.store')}}" method="POST">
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
          <div class="mb-3">
            <label for="input-label" class="ti-form-label">الملاحظة </label>
            <textarea name="text" class="note_input_field ti-form-input" rows="4"></textarea>
          </div>
          <div class="mb-3">
              <label for="input-label" class="ti-form-label">الشكل</label>
              <div class="grid md:grid-cols-3 grid-cols-1 gap-2">
                  <label class="bg-warning/10 border-warning/10 text-yellow-700 font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                    <input checked type="radio" name="type" class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="warning" data-value="تنبيه">
                    <span class="text-sm ltr:ml-2 rtl:mr-2">
                      <svg class="w-4 h-4 align-middle inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"></path>
                        </svg> تنبيه</span>
                  </label>
                  <label class="bg-danger/10 border-danger/10 text-danger font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                      <input type="radio" name="type" class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="danger" data-value="تحدير">
                      <span class="text-sm ltr:ml-2 rtl:mr-2">
                        <svg class="w-4 h-4 align-middle inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg> تحدير</span>
                  </label>
                  <label class="bg-info/10 border-info/10 text-info font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                      <input type="radio" name="type" class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="primary" data-value="هام">
                      <span class="text-sm ltr:ml-2 rtl:mr-2">
                        <svg class="w-4 h-4 align-middle inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                        </svg> هام</span>
                  </label>
                </div>
          </div>
          <div class="mb-3">
            <label class="ti-form-select-label">أضف الشركات <span class="choices_label text-danger errorspan" style="display: none">يرجى تحديد شركة على الأقل</span></label>
                    <select  class="ti-form-select" name="companies_id[]" data-trigger id="choices-multiple-remove-button" multiple>
                      @if (!empty($companies))
                          @foreach ($companies as $company)
                              <option value="{{$company->id}}">{{$company->name}}</option>
                          @endforeach
                      @endif
                    </select>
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
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">جميع الملاحظات</h5>
          <div>
            @can('create', App\Models\CompanyNotes::class)
            <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> <span>إضافة ملاحظة</span></a>
            @endcan
            
          </div>
        </div>
        <div class="box-body ">
          <div class="relative">
            <div class="flex justify-between mb-1 mt-1 " >
              
              <div>
                <select name="selct_bycheck" class="my-auto ti-form-input" id="selct_bycheck" disabled=""> 
                  <option value="">إختر ...</option>
                  <option value="active">إضهار</option>
                  <option value="inactive">إخفاء</option>
                  <option value="delete">حدف</option>
                </select>
              </div>
              <div class="flex mb-2">
                <input autocomplete="off"  type="text" class="table_search_users pt-2 pb-2 md:w-72 w-100 ti-form-input pt-2 pb-2" name="filer_search" placeholder="بحت" >
                
              </div>
            </div>
            <div class="order_loader" style="display: none">
              <div class="loader"></div>
            </div>
            <div class=" mb-2 flex order-header text-md font-semibold justify-around p-2  text-gray-600 uppercase  dark:text-gray-400 order-datatable-td order-datatable-th">
                <div><th scope="col"><input type="checkbox" class="ti-form-checkbox mt-0.5" id="check_all"></th></div>
                <div>الحالة</div>
                <div>الملاحظة</div>
            </div>
            <div class="table-content" data-id="{{$notes->count()}}">
            @if ($notes->count() > 0)
              {!! App\Helpers\AdminPanel::companiesNotes_table($notes) !!}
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

<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script>
  /* multi select with remove button */
  const multipleCancelButton = new Choices(
    '#choices-multiple-remove-button',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  );  
</script>
<script>
  var url = '{{route('admin.notes.index')}}'; 
    function get_parm(){
      const searchtext = $('.table_search_users').val();
      return {
              "_token": "{{ csrf_token() }}",
              search:searchtext
              };
    } 
  (function () {
    "use strict";
      $('#check_all').on('click',function(){
          if(this.checked){
              $(".note_checkbox").prop("checked", true);
          } else{
              $(".note_checkbox").prop("checked", false);
              }
      });
      $("html").on('click','#check_all,.note_checkbox',function(){
               if($(".note_checkbox").is(":checked")){
                 $('#selct_bycheck').prop("disabled", false);
             } else { //prop('disabled',false)
                  $('#selct_bycheck').prop("disabled", true);
             }
           });
    $("div.actions").html("<select name='selct_bycheck' class='my-auto ti-form-input' id='selct_bycheck' disabled> <option value=''>إختر ...</option><option value='active'>إضهار</option><option value='inactive'>إخفاء</option><option value='delete'>حدف</option></select>");
    $('.delete_item').on('click',function(){
      
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف الملاحضة',
        confirmButtonColor: '#ff4e6f',
        cancelButtonText: "تراجع",
        cancelButtonColor: '#ff4e6f !important',
      }).then((result) => {
        if (result.isConfirmed) {
          $(this).next().submit();
        }
      });
    });
 
    $('#selct_bycheck').on('change',function(){
      var value = $(this).val(),
          action = $('#selct_bycheck').val();
      
      if (value != '') {
        if(confirm("متأكد من الخيار ؟")){
          var ch_list = Array();
          $(".note_checkbox:checked").each(function(){
            ch_list.push($(this).val());
          });
     
          $.ajax({
            url: "{{route('admin.notes_actions')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:ch_list,
            action:action,
            },
            success: function(response) {
              
              Swal.fire(
                response.message,
                '',
                response.msg
              ).then((result) => {
                window.location.href = "{{route('admin.notes.index')}}";
              })
            },
            error: function(response) {
                
            }
          });


        }
      }
      
    });
    $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();

          $('textarea,.choices').removeClass('!border-danger');
          $('.errorspan').remove();

          if($('textarea').val() == ''){
            $('textarea').addClass('!border-danger');
            $('textarea').prev('label').append('<span class="errorspan text-red-500">يرجى إدخال الملاحظة</span>');
          }else if($('#choices-multiple-remove-button').val() == '') {
            $('.choices').css('border','1px solid red');
            $('.choices_label').show();
          }else{
            $('.choices').css('border','none');
            $('.choices_label').hide();
            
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
                    
                    $('input, select,textarea').removeClass('!border-danger');
                    $('.errorspan').remove();
                    if (response.msg == 'warning') {
                      $("#saveBtn").html('إنشاء').removeAttr('disabled');
                      $.each(response.message, function(index, item) {
                          $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                          $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                      });

                    }else{
                      setTimeout(function() { 
                        $("#saveBtn").html('إنشاء').removeAttr('disabled');
                          Swal.fire({
                          icon: 'success',
                          title: 'تم إضافة الملاحظة بنجاح',
                          showConfirmButton: false,
                          timer: 1500
                        }).then((result) => {
                          window.location.href = '{{route('admin.notes.index')}}';
                        })
                      }, 2000);
                      
                      
                    }
                },
                error: function(response) {
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                }
            });
          }
      });

      $('html').on('click','.order-wrapper',function(e){
      if (e.target.classList[0] == 'ti-form-checkbox' || e.target.classList[0] == 'ti-switch') {
          return;
      }
      e.preventDefault();
      
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
    });
  })();
</script>
@if(session()->has('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'تم حدف الملاحظة بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush