@extends('layouts.admin')
@push('css')

<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">
    
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل المستوى</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.levels.update',$level->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  @method("PUT")
                  <div class="">
                    <div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">إسم المستوى  <span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " required name="name"  value="{{$level->name}}">
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الهدف <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="my-auto ti-form-input " name="target" value="{{$level->target}}">
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">قيمة حفظ الرصيد <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="my-auto ti-form-input " name="low_target"  value="{{$level->low_target}}">
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">النسبة %<span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="ratio"    value="{{$level->ratio}}">
                      </div>
                      
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">للعرض<span class="text-danger">*</span></label>
                        <input type="text" class="my-auto ti-form-input " name="text" value="{{$level->text}}"
                      </div>
                      <div class="space-y-2 mb-2">
                        <label class="ti-form-label mb-0">الصورة</label>
                        <input required type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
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
  <script>
  (function () {
    "use strict";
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
                source: '{{ $level->image_url }}',
                options: {
                type: 'local',
                 },
            }],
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
                        title: 'تم تعديل المستوى بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.levels.index')}}';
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