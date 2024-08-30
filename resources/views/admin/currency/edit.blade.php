@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
 
    <div class="col-span-6">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل العملة</h5>
            </div>
            <div class="box-body">
                <form class="ti-validation" id="addForm" action="{{route('admin.currency.update',$currency->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf 
                  @method('PUT')
                  <div class="ti-modal-body" style="overflow-y: visible !important;">
                      <div class="mb-3">
                        <label for="input-label" class="ti-form-label">العملة </label>
                        <input type="text" class="ti-form-input" name="name" value="{{$currency->name}}">
                      </div>
                      <div class="mb-3">
                        <label for="input-label" class="ti-form-label">الإختصار </label>
                        <input type="text" class="ti-form-input" name="short" value="{{$currency->short}}">
                      </div>
                      <div class="mb-3">
                        <label for="input-label" class="ti-form-label">الرمز </label>
                        <input type="text" class="ti-form-input" name="code" value="{{$currency->code}}">
                      </div>
                      <div class="mb-3">
                        <label for="input-label" class="ti-form-label">سعر الصرف / دولار </label>
                        <input type="text" class="ti-form-input" name="exchange_rate" step="0.01" value="{{$currency->exchange_rate}}">
                      </div>
                    </div>
                    <button id="saveBtn" class="addNewNote ti-btn ti-btn-primary">
                      تعديل
                    </button>
                </form>
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
<script src="{{asset('assets/js/choices.min.js')}}"></script>
  <script>
  (function () {
    "use strict";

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
                    
                    $('input, select,textarea').removeClass('!border-danger');
                    $('.errorspan').remove();
                    if (response.msg == 'warning') {
                      $("#saveBtn").html('تعديل').removeAttr('disabled');
                      $.each(response.message, function(index, item) {
                          $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                          $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                      });

                    }else{
                      setTimeout(function() { 
                        $("#saveBtn").html('تعديل').removeAttr('disabled');
                          Swal.fire({
                          icon: 'success',
                          title: 'تم تعديل العملة بنجاح',
                          showConfirmButton: false,
                          timer: 1500
                        }).then((result) => {
                          window.location.href = '{{route('admin.currency.index')}}';
                        })
                      }, 2000);
                    }
                },
                error: function(response) {
                    $("#saveBtn").html('تعديل').removeAttr('disabled');
                }
            });
          }
      });

    



  })();
  </script>
@endpush