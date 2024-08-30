@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">إنشاء حساب وكيل جديد</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.distributor.store')}}" method="POST" enctype="multipart/form-data">  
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
                        <label class="ti-form-label mb-0">رقم الهاتف </label>
                        <input type="text" class="my-auto ti-form-input " name="phone" placeholder="رقم الهاتف"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">كلمة السر </label>
                        <input type="text" class="my-auto ti-form-input " name="password" placeholder="كلمة السر"  >
                      </div>
                      
                      <div class="space-y-2 mb-5 col-span-1">
                        <label class="ti-form-label mb-0">العنوان </label>
                        <input type="text" class="my-auto ti-form-input " name="adress" placeholder="العنوان"  >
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
                      <div class="space-y-2 mb-5 hidethisdist">
                        <label class="ti-form-label mb-0">نسبة الربح %</label>
                        <input type="number" class="my-auto ti-form-input " name="commission" step="0.01" value="0"  >
                      </div>
                      <div class="space-y-2 mb-5 col-span-2 grid md:grid-cols-2 grid-cols-1 gap-6">
                        <div>
                            <div class="space-y-2 mb-5">
                                <input type="checkbox" name="earningSystem" id="hs-basic-usage1" class="ti-switch toggleshowdist">
                                <label for="hs-basic-usage1" class="font-semibold">نظام الربح الخاص</label>
                            </div> 
                            <div class="space-y-2 mb-5 hidden" >
                                <label class="ti-form-label mb-0">نسبة ربح الإدارة %</label>
                                <input type="number" name="earning_admin_value" step="0.01" value="0" class="my-auto ti-form-input"  >
                            </div>
                        </div>
                      </div>
                      <div class="space-y-2 mb-5 col-span-2">
                        <label for="input-label" class="ti-form-label mb-0">الملاحظة</label>
                        <textarea name="notes" class="note_input_field ti-form-input" rows="4"></textarea>
                      </div>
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

    $('#choose_cities').select2();

    $('html').on('change','.toggleshowdist',function(){//
        $(this).closest('div').next('div').slideToggle();
        $('.hidethisdist').slideToggle();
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

                  }else{
                    setTimeout(function() { 
                      $("#saveBtn").html('إنشاء').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إضافة الوكيل بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.distributor.index')}}';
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