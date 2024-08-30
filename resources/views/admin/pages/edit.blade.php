@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
    
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">إنشاء صفحة جديدة</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.pages.update',$page->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  @method("PUT")
                  <div class="">
                    <div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">إسم الصفحة <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " required name="title" placeholder="إسم الصفحة" value="{{$page->title}}" >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">slug - الرابط <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="slug" placeholder="الرابط" value="{{$page->slug}}" >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">المحتوى </label>
                        <textarea name="description" class="description hidden my-auto ti-form-input" rows="3" >{{$page->description}}</textarea>
                        <div id="editor">
                            {!! $page->description !!}
                        </div>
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

        ['image', 'video'],
        ['clean']                                         // remove formatting button
    ];
      var quill = new Quill('#editor', {
        modules: {
          toolbar: toolbarOptions
        },
        theme: 'snow'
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
                        window.location.href = '{{route('admin.pages.index')}}';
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