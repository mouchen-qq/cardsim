@extends('layouts.admin')
@push('css')
    <!-- filepond File Upload  Css -->
    <link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/quill.snow.css')}}">
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل وسيلة الدفع : {{$payment->name}}</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.payments.update',$payment->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  @method('PUT')

                  <div class="">
                    <div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">إسم البنك <span class="text-danger">*</span></label>
                        <input type="text" value="{{$payment->name}}" class="my-auto ti-form-input " required name="name" placeholder="إسم البنك"  >
                    </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">بيانات البنك</label>
                        <input type="text" value="{{$payment->value}}" class="my-auto ti-form-input " name="value" placeholder="بيانات البنك"  >
                      </div>
                      <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">العمولة %</label>
                          <input type="number"  name="comission" step="0.01" value="{{$payment->comission}}" class="my-auto ti-form-input "    >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">ملاحضات </label>
                        <textarea name="description" class="description hidden my-auto ti-form-input" rows="3">{{$payment->description}}</textarea>
                        <div id="editor">{!! $payment->description !!}</div>
                      </div>
                      
                      <div class="space-y-2 mb-2">
                        <label class="ti-form-label mb-0">الصورة <span class="text-danger">*</span></label>
                        <input required type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                    </div>
                    </div>
                    <div class="col-span-2"></div>

                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" > تعديل</button>  
                </form>
            </div>
        </div>
    </div>
    
</div>
@endsection
@push('js')
  <!-- filepond File Upload  Css -->
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-preview.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-encode.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-size.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-type.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-edit.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-exif-orientation.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-crop.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-resize.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-transform.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond.min.js')}}"></script>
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

  //-------upload image
  FilePond.registerPlugin(
    FilePondPluginImagePreview,
    FilePondPluginImageExifOrientation,
    FilePondPluginFileValidateSize,
    FilePondPluginFileValidateType,
    FilePondPluginImageTransform
  );

  const SingleElement = document.querySelector('.basic-filepond');
    /* default input */
  
      FilePond.setOptions({
          server: {
              url: "{{ config('filepond.server.url') }}",
              load: (source, load, error, progress, abort, headers) => {
                    // now load it using XMLHttpRequest as a blob then load it.
                    let request = new XMLHttpRequest();
                    request.open('GET', source);
                    request.responseType = "blob";
                    request.onreadystatechange = () => request.readyState === 4 && load(request.response);
                    request.send();
                },
              process: '{{ route('upload.store') }}',
              revert: '{{ route('upload.destroy',1) }}', 
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
          }
      });
      const pond = FilePond.create(SingleElement, {
          acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
          maxFileSize: '2MB',
          files: [{
                source: '{{ $payment->image_url }}',
                options: {
                type: 'local',
                 },
            }],
      });
      $("html").on('submit','#addForm ', function(e) {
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
                        title: 'تم تعديل وسيلة الدفع بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.payments.index')}}';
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