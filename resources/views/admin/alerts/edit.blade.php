@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
@endpush
@section('content')
<style>
  .ql-tooltip.ql-editing {
    right: 0;
    white-space: normal;
    width: 203px;
}
</style>
<div class="grid grid-cols-12 gap-6">
 
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل التنبيه</h5>
            </div>
            <div class="box-body">
                <form class="ti-validation" id="addForm" action="{{route('admin.alerts.update',$alert->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf 
                  @method('PUT')
                  <div class="ti-modal-body" style="overflow-y: visible !important;">
                      <div class="mb-3">
                        <label for="input-label" class="ti-form-label">النص </label>
                       
                      <textarea name="content" class="description hidden my-auto ti-form-input" rows="2">{{$alert->content}}</textarea>
                      <div id="editor">{!! $alert->content !!}</div>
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
<script src="{{asset('assets/js/quill.min.js')}}"></script>
  <script>
  (function () {
    "use strict";
    var icons = Quill.import('ui/icons');
      icons['bold'] = '<i class="ri ri-bold" aria-hidden="true"><\/i>';
      icons['italic'] = '<i class="ri ri-italic" aria-hidden="true"><\/i>';
      icons['underline'] = '<i class="ri ri-underline" aria-hidden="true"><\/i>';
      icons['strike'] = '<i class="ri ri-strikethrough" aria-hidden="true"><\/i>';
      icons['list']['ordered'] = '<i class="ri ri-list-ordered" aria-hidden="true"><\/i>';
      icons['list']['bullet'] = '<i class="ri ri-list-unordered" aria-hidden="true"><\/i>';
      icons['link'] = '<i class="ri ri-links-line" aria-hidden="true"><\/i>';
      icons['image'] = '<i class="ri ri-image-line" aria-hidden="true"><\/i>';
      icons['video'] = '<i class="ri ri-film-line" aria-hidden="true"><\/i>';
      icons['code-block'] = '<i class="ri ri-code-line" aria-hidden="true"><\/i>';
      var toolbarOptions = [
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        [{ 'font': [] }],
        ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
        ['blockquote', 'code-block'],

        [{ 'header': 1 }, { 'header': 2 }],               // custom button values
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        [{ 'script': 'sub' }, { 'script': 'super' }],      // superscript/subscript
        [{ 'indent': '-1' }, { 'indent': '+1' }],          // outdent/indent 
        [{ 'direction': 'rtl' }],                         // text direction

        [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown

        [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
        [{ 'align': [] }],

        ['link','image', 'video'],
        ['clean']                                         // remove formatting button
    ];
      var quill = new Quill('#editor', {
        modules: {
          toolbar: toolbarOptions
        },
        theme: 'snow'
      });
    $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
          var descr = $('.ql-editor').html();
          $('.description').text(descr);

          $('textarea,.choices').removeClass('!border-danger');
          $('.errorspan').remove();

          if($('textarea').val() == ''){
            $('textarea').addClass('!border-danger');
            $('textarea').prev('label').append('<span class="errorspan text-red-500">يرجى إدخال التنبيه</span>');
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
                          title: 'تم تعديل التنبيه بنجاح',
                          showConfirmButton: false,
                          timer: 1500
                        }).then((result) => {
                          window.location.href = '{{route('admin.alerts.index')}}';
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