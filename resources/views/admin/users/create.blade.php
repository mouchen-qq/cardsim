@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">إنشاء حساب مستخدم جديد</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.users.store')}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  <div class="grid md:grid-cols-3 gap-4">
                    <div class="col-span-2 grid md:grid-cols-2 gap-4">
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الإسم </label>
                          <input type="text" class="my-auto ti-form-input " name="name" placeholder="الإسم الكامل"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الإيميل </label>
                        <input type="text" class="my-auto ti-form-input " name="email" placeholder="الإيميل"  >
                      </div>
                      
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الهاتف </label>
                        <input type="text" class="my-auto ti-form-input " name="phone" placeholder="الهاتف"  >
                      </div>
                      
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">العنوان </label>
                        <input type="text" class="my-auto ti-form-input " name="adress" placeholder="العنوان"  >
                      </div>
                      <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الوكيل </label>
                          <select class="ti-form-select w-full" id="choose_dist" name="distributor" >
                              <option value="">إختر</option>
                              @if (count($dist) > 0)
                                  @foreach ($dist as $distributor)
                                  <option value="{{$distributor->id}}">{{$distributor->name}}</option>  
                                  @endforeach
                              @endif
                          </select>
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">كلمة السر </label>
                        <input type="text" class="my-auto ti-form-input " name="password" placeholder="كلمة السر"  >
                      </div>
                      @if ($cities->count() > 0)
                     <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">المنطقة </label>
                        <select class="ti-form-select " id="choose_cities" name="city" >
                            <option value="">إختر</option>
                            @if (count($cities) > 0)
                                @foreach ($cities as $city)
                                <option value="{{$city->id}}">{{$city->name}}</option>  
                                @endforeach
                            @endif
                        </select>
                    </div>
                     @endif
                    </div>
                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >  إنشاء</button>  
                </form>
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
  (function () {
    "use strict";

    $('#choose_dist').select2();
    $('#choose_cities').select2();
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

                  }else{
                    setTimeout(function() { 
                      $("#saveBtn").html('إنشاء').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إضافة المستخدم بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.users.index')}}';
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