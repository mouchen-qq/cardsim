@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/js/Sortable.min.js')}}">
@endpush
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 md:col-span-6">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">شريط الصور</h5>
          <div>
            @can('create', App\Models\Slider::class)
            <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal"  class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة صورة</a>
              @endcan
          </div>
        </div>
        <div class="box-body ">
          <div class="overflow-auto">
            <div class="overflow-auto drag_company">
                @if (count($sliders) > 0) 
                    @foreach ($sliders as $slider)
                        <div  style="cursor: -webkit-grab;" class="relative mb-5  item_drag_company " data-id="{{$slider->id}}">
                            <div class="absolute bg-black opacity-60 top-0 left-0 right-0 bottom-0"></div>
                            <div class="absolute top-5 left-5">
                                <button data-value="{{$slider->id}}" class="delete_item rounded-full w-8 h-8 font-bold text-lg ti-btn m-0 bg-gray-900 text-white hover:bg-gray-600 hover:border-white duration-200 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                                <form id="destroy-form" action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" style="display: none;">
                                  @method('DELETE')
                                  @csrf
                              </form>
                              </div>
                            <div class="absolute top-5 right-5">
                                <input type="checkbox" @checked($slider->status == 'active') data-id="{{$slider->id}}" data-model="App\Models\Slider" name="enable_qty" id="hs-basic-usage" class="ti-switch change_data_status">
                            </div>
                            <img src="{{$slider->image_url}}" alt="{{$slider->name}}">
                        </div>
                    @endforeach
                @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-12 md:col-span-6">
        <div class="box">
          <div class="box-header flex justify-between items-center">
            <h5 class="box-title">شريط النصوص</h5>
            <div>
                @can('create', App\Models\Slider::class)
              <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-text" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة نص</a>
              @endcan
            </div>
          </div>
          <div class="box-body ">
            <div class="overflow-auto">
              <div class="overflow-auto drag_textslide">
                @if (count($textslider) > 0)
                @foreach ($textslider as $item)
                
                    <div style="cursor: -webkit-grab;border-radius:10px" class="relative mb-5 bg-gray-100 p-4 shadow-lg item_drag_textslide" data-id="{{$item->id}}" >
                       <div class="flex justify-between mb-3">
                        
                        <div class=" ">
                          <input type="checkbox" @checked($item->status == 'active') data-id="{{$item->id}}" data-model="App\Models\TextSlider" name="enable_qty" id="hs-basic-usage" class="ti-switch change_data_status">
                        </div>
                        <div class="">
                          <button data-value="{{$item->id}}" class="delete_item_slider rounded-full w-8 h-8 font-bold text-lg ti-btn m-0 bg-gray-900 text-white hover:bg-gray-600 hover:border-white duration-200 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                          <form id="destroy-form" action="{{ route('admin.textslider_destroy', $item->id) }}" method="POST" style="display: none;">
                            @method('DELETE')
                            @csrf
                        </form>
                        </div>
                       </div>
                        <p>{{$item->content}}</p>
                    </div>
                @endforeach
            @endif
              </div>
            </div>
          </div>
        </div>
      </div>
</div>
  <!-- End::row-1 -->


  <!-- add image -->
<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <form class="ti-validation" id="addForm" action="{{route('admin.sliders.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="ti-modal-content">
            <div class="ti-modal-header">
                <h3 class="ti-modal-title">
                صورة جديدة
                </h3>
                <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
                <span class="sr-only">Close</span>
                <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
                </svg>
                </button>
            </div> 
            <div class="ti-modal-body" style="overflow-y: visible !important;">
                <div class="mb-3">
                    <label for="input-label" class="ti-form-label">العنوان </label>
                    <input type="text" required name="name" class="slider_input_name ti-form-input" >
                </div>
                <div class="mb-3">
                    <label for="input-label" class="ti-form-label">الصورة </label>
                    <input required type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                </div>
            </div>
            <div class="ti-modal-footer">
                <button type="button" class="hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
                إلغاء
                </button>
                <button id="saveBtn" class="addNewNote ti-btn ti-btn-primary">
                إنشاء
                </button>
            </div>
        </div>
      </form>
    </div>
</div>
<!-- add image -->
<div id="hs-focus-management-text" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
        <form class="ti-validation" id="addForm2" action="{{route('admin.text_sliders_store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="ti-modal-content">
            <div class="ti-modal-header">
            <h3 class="ti-modal-title">
                نص جديد
            </h3>
            <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-text">
                <span class="sr-only">Close</span>
                <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
                </svg>
            </button>
            </div> 
            <div class="ti-modal-body" style="overflow-y: visible !important;">
                <div class="mb-3">
                    <label for="input-label" class="ti-form-label">النص </label>
                    <textarea name="content" class="slider_input_name ti-form-input" rows="4"></textarea>
                </div>
            </div>
            <div class="ti-modal-footer">
                <button type="button" class="hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
                    إلغاء
                </button>
                <button id="saveBtn2" class="addNewNote ti-btn ti-btn-primary">
                    إنشاء
                </button>
            </div>
        </div>
        </form>
    </div>
</div>
<!-- add image -->
@endsection
@push('js')
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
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
<script src="https://unpkg.com/sortablejs-make/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>
<script>
  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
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
    const pond = FilePond.create(SingleElement, {
          acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
          fileValidateTypeDetectType: (source, type) =>
              new Promise((resolve, reject) => {
                  // Do custom type detection here and return with promise
                  resolve(type);
              }),
      });
      FilePond.setOptions({
          server: {
              process: '{{ route('upload.store') }}',
              revert: '{{ route('upload.destroy',1) }}', 
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
          }
      });
      $("html").on('submit','#addForm', function(e) {
          e.preventDefault();

          $('.errorspan').remove();

        $('.choices').css('border','none');
        $('.choices_label').hide();
        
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
                $('input, select,textarea').removeClass('!border-danger');
                $('.errorspan').remove();
                if (response.msg == 'warning') {
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                }else{
                    setTimeout(function() { 
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إضافة شريط الصور',
                        showConfirmButton: false,
                        timer: 1500
                    }).then((result) => {
                        window.location.href = '{{route('admin.sliders.index')}}';
                    })
                    }, 1000);
                }
            },
            error: function(response) {
                $("#saveBtn").html('إنشاء').removeAttr('disabled');
            }
        });
      });

      $("html").on('submit','#addForm2', function(e) {
          e.preventDefault();

          $('.errorspan').remove();

        $('.choices').css('border','none');
        $('.choices_label').hide();
        
        $("#saveBtn2").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد الإنشاء ...').attr('disabled', 'disabled');
        var link = $("#addForm2").attr('action');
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
                    $("#saveBtn2").html('إنشاء').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'],textarea[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                }else{
                    setTimeout(function() { 
                    $("#saveBtn2").html('إنشاء').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم إضافة النص ',
                        showConfirmButton: false,
                        timer: 1500
                    }).then((result) => {
                        window.location.href = '{{route('admin.sliders.index')}}';
                    })
                    }, 1000);
                }
            },
            error: function(response) {
                $("#saveBtn2").html('إنشاء').removeAttr('disabled');
            }
        });
      });

    $('.delete_item').on('click',function(){
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف الصورة',
        confirmButtonColor: '#ff4e6f',
        cancelButtonText: "تراجع",
        cancelButtonColor: '#ff4e6f !important',
      }).then((result) => {
        if (result.isConfirmed) {
          $(this).next().submit();
        }
      });
    });
    $('.delete_item_slider').on('click',function(){
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف النص',
        confirmButtonColor: '#ff4e6f',
        cancelButtonText: "تراجع",
        cancelButtonColor: '#ff4e6f !important',
      }).then((result) => {
        if (result.isConfirmed) {
          $(this).next().submit();
        }
      });
    });
$('.drag_company').sortable({
    group: 'list',
    animation: 200,
    ghostClass: 'ghost',
    onSort: reportActivity,
});
function reportActivity() {
  var product_list=Array();
      $('.item_drag_company').each(function () {
        product_list.push($(this).attr('data-id'));
      });
      
      $.ajax({
          url: "{{route('admin.slider_sortby')}}",
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          data:{
          "_token": "{{ csrf_token() }}",
          value:product_list,
          },
          success: function(response) {

          }
      });
};
$('.drag_textslide').sortable({
    group: 'list',
    animation: 200,
    ghostClass: 'ghost',
    onSort: reportActivity2,
});
function reportActivity2() {
  var product_list=Array();
      $('.item_drag_textslide').each(function () {
        product_list.push($(this).attr('data-id'));
      });
      
      $.ajax({
          url: "{{route('admin.textsliders_sortby')}}",
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          data:{
          "_token": "{{ csrf_token() }}",
          value:product_list,
          },
          success: function(response) {

          }
      });
};
  })();
</script>
@if(session()->has('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'تم حدف الشريط',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush