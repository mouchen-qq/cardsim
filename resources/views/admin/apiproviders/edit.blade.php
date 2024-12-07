@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
    
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل مزود الخدمة</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.apis-providers.update',$provider->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  @method("PUT")
                  <div class="">
                    <div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الإسم <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " required name="name" placeholder="الإسم" value="{{$provider->name}}"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الرابط <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="url" placeholder="الرابط"  value="{{$provider->url}}" >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">TOKEN <span class="text-danger">*</span> </label>
                        <input type="text" class="my-auto ti-form-input " name="token" placeholder="token" value="{{$provider->token}}">
                        <div id="editor"></div>
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الفئة </label>
                        <select class="ti-form-select" name="type" >
                            <option @selected($provider->type == 'A2zProviders') value="A2zProviders">A2z</option> 
                            <option @selected($provider->type == 'SmmProviders') value="SmmProviders">SMM Panel</option> 
                            <option @selected($provider->type == 'FoxeProviders') value="FoxeProviders">Foxegame</option>
                            <option @selected($provider->type == 'YasserProviders') value="YasserProviders">Yasser</option>
                            <option @selected($provider->type == 'SmsProviders') value="SmsProviders">Sms Providers</option>
                            <option @selected($provider->type == 'customApi') value="customApi">customApi</option>
                        </select>
                      </div>
                      <div class="space-y-2 mb-3 col-span-2">
                        <input type="hidden" name="status" value="inactive">
                        <input type="checkbox" @checked($provider->status == 'active') value="active" name="status" id="hs-basic-usage5" class="ti-switch">
                        <label for="hs-basic-usage5" class="font-semibold">الحالة</label>
                      </div>
                      <div class="space-y-2 mb-3 col-span-2">
                        <input type="hidden" name="sync_price_status" value="inactive">
                        <input type="checkbox" @checked($provider->sync_price_status == 'active') value="active" name="sync_price_status" id="hs-basic-usage5" class="ti-switch">
                        <label for="hs-basic-usage5" class="font-semibold">تفعيل مزامنة الاسعار والحالة</label>
                      </div>
                      <div class="space-y-2 mb-3 col-span-2">
                        <input type="hidden" name="log_status" value="inactive">
                        <input type="checkbox" @checked($provider->log_status == 'active') value="active" name="log_status" id="hs-basic-usage5" class="ti-switch">
                        <label for="hs-basic-usage5" class="font-semibold">سجل العمليات</label>
                      </div>
                    </div>

                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" > تعديل</button>  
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
          $("#saveBtn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد التعديل ...').attr('disabled', 'disabled');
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
                  $("#saveBtn").html('تعديل').removeAttr('disabled');
                  if (response.msg == 'warning') {
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else{
                      $("#saveBtn").html('تعديل').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم تعديل الصفحة بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.apis-providers.index')}}';
                      })
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('تعديل').removeAttr('disabled');
              }
          });
      });


  })();
  </script>
@endpush