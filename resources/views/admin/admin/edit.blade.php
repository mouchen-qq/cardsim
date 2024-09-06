@extends('layouts.admin')
@push('css')
    <!-- filepond File Upload  Css -->
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">

@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
 
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل حساب الأدمن : {{$admin->name}}</h5>
            </div>
            <div class="box-body">
                <form class="ti-validation" id="addForm" action="{{route('admin.admins.update',$admin->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf 
                  @method('PUT')
                  <div class="grid md:grid-cols-3 gap-4">
                    <div class="col-span-3 grid md:grid-cols-2 gap-4">
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الإسم </label>
                          <input type="text" class="my-auto ti-form-input" value="{{$admin->name}}" name="name" placeholder="الإسم الكامل"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الإيميل </label>
                        <input type="text" class="my-auto ti-form-input " value="{{$admin->email}}" name="email" placeholder="الإيميل"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">كلمة السر الجديدة </label>
                        <input type="text" class="my-auto ti-form-input " name="password" placeholder="كلمة السر"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الهاتف </label>
                        <input type="text" class="my-auto ti-form-input" name="phone" min="0" value="{{$admin->phone}}"  placeholder="الهاتف" >
                      </div> 
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الحساب </label>
                        <select class="ti-form-select" name="status" >
                            <option @selected($admin->status == 'active') value="active">شغال</option>
                            <option @selected($admin->status == 'inactive') value="inactive">متوقف</option>
                        </select>
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الصلاحية </label>
                        <select class="ti-form-select" name="permission">
                            @if (count($permissions) > 0)
                                @foreach ($permissions as $permission)
                                    <option @selected($permission->id == $admin->permission) value="{{$permission->id}}">{{$permission->name}}</option>
                                @endforeach
                            @endif
                        </select>
                      </div>
                      
                      <div class="space-y-2 mb-3 col-span-2">
                        <input type="hidden" name="email_auth" value="off">
                        <input type="checkbox" @checked($admin->email_auth == 'on') value="on" name="email_auth" id="hs-basic-usage5" class="ti-switch">
                        <label for="hs-basic-usage5" class="font-semibold">المصادقة التنائية</label>
                      </div>
                      <div class="space-y-2 mb-3 col-span-2">
                          <input type="hidden" name="googlefactor" value="0">
                          <input type="checkbox" name="googlefactor" @checked($admin->googlefactor == '1') value="1" id="googlefactor" class="ti-switch google_witch">
                          <label for="googlefactor" class="font-semibold">Google Authenticator</label>
                          <button type="button"  data-hs-overlay="#hs-focus-management-modal" class="reactivity-add hidden" id="reactivity-add">show</button>
                      </div>
                    
                    </div>
                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >تعديل</button>  
                </form>
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
 
  <script>
  (function () {
    "use strict";


 
    $('html').on('click','.remove_this_note',function(){
      $(this).closest('.specialnote').hide();
    });

      $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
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
                        title: 'تم تعديل الأدمن بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.admins.index')}}';
                      })
                    }, 2000);
                    
                    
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