@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
    
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">إنشاء مزود خدمة جديد</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.apis-providers.store')}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  <div class="">
                    <div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الإسم <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " required name="name" placeholder="الإسم"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الرابط <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="url" placeholder="الرابط"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">TOKEN <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="token" placeholder="token"  >
                        <div id="editor"></div>
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الفئة </label>
                        <select class="ti-form-select " name="type" >
                            <option value="">إختر</option>
                            <option value="A2zProviders">A2z</option> 
                            <option value="SmmProviders">SMM Panel</option> 
                            <option value="FoxeProviders">Foxegame</option>
                            <option value="YasserProviders">Yasser</option>
                            <option value="SmsProviders">Sms Providers</option>
                            <option value="customApi">customApi</option>
                        </select>
                      </div>
                    </div>

                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" > إنشاء</button>  
                </form>
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
  <script src="{{asset('assets/js/quill.min.js')}}"></script>
  <script>
  (function () {
    "use strict";

      $("html").on('submit','#addForm', function(e) {
          e.preventDefault();
          var descr = $('.ql-editor').html();
          $('.description').text(descr);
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
                  $("#saveBtn").html('إنشاء').removeAttr('disabled');
                  if (response.msg == 'warning') {
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else{
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إنشاء مزود الخدمة بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.apis-providers.index')}}';
                      })
                    
                    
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