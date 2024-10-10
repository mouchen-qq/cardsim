@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
    
@endpush
@section('content')

<div class="grid grid-cols-12">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل مزود الخدمة</h5>
            </div>
            <div class="box-body">
              <div id="errors"> 

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.custom-apis.update',$smmprovider->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  @method("PUT")
                  <div class="grid grid-cols-2 ">
                    <div class="md:col-span-1 col-span-2">
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الرابط <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="url" placeholder="الرابط"  value="{{$smmprovider->url}}" >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">TOKEN <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="token" placeholder="token"  value="{{$smmprovider->token}}" >
                        <div id="editor"></div>
                      </div>
                      @if (!in_array($smmprovider->name,$provider_array))
                       <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">المزامنة التلقائية كل </label>
                        <select name="automatic_every" class="my-auto ti-form-select automatic_every" id="">
                          <option @selected($smmprovider->automatic_every == 'none') value="none">بدون</option>
                          <option @selected($smmprovider->automatic_every == '5') value="5">5 دقائق</option>
                          <option @selected($smmprovider->automatic_every == '10') value="10">10 دقائق</option>
                          <option @selected($smmprovider->automatic_every == '30') value="30">نصف ساعة</option>
                          <option @selected($smmprovider->automatic_every == '60') value="60">ساعة</option>
                          <option @selected($smmprovider->automatic_every == '180') value="180">3 ساعات</option>
                          <option @selected($smmprovider->automatic_every == '360') value="360">6 ساعات</option>
                          <option @selected($smmprovider->automatic_every == '720') value="720">12 ساعة</option>
                          <option @selected($smmprovider->automatic_every == '1440') value="1440">24 ساعة</option>
                        </select>
                      </div>
                      <div class="space-y-2 mb-5" {{($smmprovider->automatic_every == 'none' ? 'style=display:none' : '')}}>
                        <label class="ti-form-label mb-0">مزامنة الاسعار </label>
                        <select name="automatic_price_update" class="my-auto ti-form-select" id="">
                          <option @selected($smmprovider->automatic_price_update == 'yes') value="yes">تشغيل</option>
                          <option @selected($smmprovider->automatic_price_update == 'no') value="no">إيقاف</option>
                        </select>
                      </div>
                      <div class="space-y-2 mb-5" {{($smmprovider->automatic_every == 'none' ? 'style=display:none' : '')}}>
                        <label class="ti-form-label mb-0">مزامنة حالة المنتجات </label>
                        <select name="automatic_status_update" class="my-auto ti-form-select" id="">
                          <option @selected($smmprovider->automatic_status_update == 'yes') value="yes">تشغيل</option>
                          <option @selected($smmprovider->automatic_status_update == 'no') value="no">إيقاف</option>
                        </select>
                      </div>
                      @else
                      <p class="mb-5">هدا المزود لايحتوي على بيانات كافية لمزامنة الاسعار </p>
                      
                      <input type="text" class="hidden" name="automatic_price_update" value="none">
                      <input type="text" class="hidden" name="automatic_status_update" value="no">
                      @endif
                      
                    </div>

                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" > تعديل</button>  
                </form>
            </div>
        </div>
    </div>
    @if ($smmprovider->name == 'bot_pubg')
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">إعدادات بوت ببجي</h5>
        </div>
        <div class="box-body">
          <form class="ti-validation" id="pubg_setting_Form" action="{{route('admin.bot_pubg_setting')}}" method="POST">
            @csrf  
            <div class="grid grid-cols-2 ">
              <div class="md:col-span-1 col-span-2">
                <div class="space-y-2 mb-5">
                  <label class="ti-form-label mb-0">البريد الالكتروني: <span class="text-danger">*</span></label>
                  <input type="text" class="my-auto ti-form-input " name="bot_pubg_email" placeholder=""  value="{{get_setting('bot_pubg_email')}}" >
                </div>
                <div class="space-y-2 mb-5">
                  <label class="ti-form-label mb-0">كلمة السر: <span class="text-danger">*</span></label>
                  <input type="text" class="my-auto ti-form-input " name="bot_pubg_password" placeholder=""  value="{{get_setting('bot_pubg_password')}}" >
                  <div id="editor"></div>
                </div>
              </div>

            </div> 
            <button type="submit" id="save_pubg_Btn" class="ti-btn ti-btn-primary" > تعديل</button>  
          </form>
        </div>
      </div>
    </div>
    @endif
</div>
@endsection
@push('js')
  <script src="{{asset('assets/js/quill.min.js')}}"></script>
  <script>
  (function () {
    "use strict";

  $('.automatic_every').on('change',function(){
      var selected = $(this).val();
      if (selected == 'none') {
        $(this).closest('div').nextAll('div').slideUp();
      }else{
        $(this).closest('div').nextAll('div').slideDown();
      }
    });
    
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
                  if (response.msg == 'warning') {
                    $("#saveBtn").html('تعديل').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else{
                    setTimeout(function() { 
                      $("#saveBtn").html('تعديل').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم تعديل مزود الخدمة بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.custom-apis.index')}}';
                      })
                    }, 2000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('تعديل').removeAttr('disabled');
              }
          });
      });

      $("html").on('submit','#pubg_setting_Form', function(e) {
          e.preventDefault();
          var descr = $('.ql-editor').html();
      
          $('.description').text(descr);
          $("#save_pubg_Btn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد التعديل ...').attr('disabled', 'disabled');
          var link = $("#pubg_setting_Form").attr('action');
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
                    $("#save_pubg_Btn").html('تعديل').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else{
                   
                    $("#save_pubg_Btn").html('تعديل').removeAttr('disabled');
                        Swal.fire({
                        icon: response.msg,
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.custom-apis.edit',$smmprovider->id )}}';
                      })
                    
                  }
              },
              error: function(response) {
                  $("#save_pubg_Btn").html('تعديل').removeAttr('disabled');
              }
          });
      });
  })();
  </script>
@endpush