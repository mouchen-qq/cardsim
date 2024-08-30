@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
 
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل الملاحضة</h5>
            </div>
            <div class="box-body">
                <form class="ti-validation" id="addForm" action="{{route('admin.notes.update',$note->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf 
                  @method('PUT')
                  <div class="ti-modal-body" style="overflow-y: visible !important;">
                    <div class="mb-3">
                      <label for="input-label" class="ti-form-label">الملاحظة </label>
                      <textarea name="text" class="note_input_field ti-form-input" rows="4">{{$note->text}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="input-label" class="ti-form-label">الشكل</label>
                        <div class="grid md:grid-cols-3 grid-cols-1 gap-2">
                            <label class="bg-warning/10 border-warning/10 text-yellow-700 font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                              <input checked type="radio" name="type" @checked($note->type == 'warning') class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="warning" data-value="تنبيه">
                              <span class="text-sm ltr:ml-2 rtl:mr-2">
                                <svg class="w-4 h-4 align-middle inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"></path>
                                  </svg> تنبيه</span>
                            </label>
                            <label class="bg-danger/10 border-danger/10 text-danger font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                                <input type="radio" name="type" @checked($note->type == 'danger') class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="danger" data-value="تحدير">
                                <span class="text-sm ltr:ml-2 rtl:mr-2">
                                  <svg class="w-4 h-4 align-middle inline-block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                  </svg> تحدير</span>
                            </label>
                            <label class="bg-info/10 border-info/10 text-info font-semibold max-w-xs flex p-3 w-full bg-white border border-gray-200 rounded-sm text-sm focus:border-primary focus:ring-primary">
                                <input type="radio" name="type" @checked($note->type == 'primary') class="type_checkbox ti-form-radio pointer-events-none" id="hs-vertical-radio-in-form" value="primary" data-value="هام">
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
                                        <option {{ in_array($company->id, $note->companies_id) ? 'selected' : '' }} value="{{$company->id}}">{{$company->name}}</option>
                                    @endforeach
                                @endif
                              </select>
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
                          title: 'تم تعديل الملاحظة بنجاح',
                          showConfirmButton: false,
                          timer: 1500
                        }).then((result) => {
                          window.location.href = '{{route('admin.notes.index')}}';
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