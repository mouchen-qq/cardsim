@extends('layouts.admin')
@push('css')
    <!-- filepond File Upload  Css -->
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">
 
@endpush
@section('content')

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">إنشاء شركة</h5>
            </div>
            <div class="box-body">
              <div id="errors">

              </div>
                <form class="ti-validation" id="addForm" action="{{route('admin.companies.store')}}" method="POST" enctype="multipart/form-data">  
                  @csrf  
                  <div class="">
                    <div class="border-b-2 border-gray-200 dark:border-white/10">
                      <nav class="-mb-0.5 space-x-6 ">
                        <!-- fixing css margin--><a href=""></a><!-- fixing css margin-->
                          <a
                              class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary active"
                              href="javascript:void(0);"
                              id="underline-item-1"
                              data-hs-tab="#underline-1"
                              aria-controls="underline-1"
                          >
                             إعدادات الشركة
                          </a>
                          <a
                              class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                              href="javascript:void(0);"
                              id="underline-item-4"
                              data-hs-tab="#underline-4"
                              aria-controls="underline-4"
                          >
                              إعدادات متقدمة
                          </a>
                      </nav>
                    </div>
                    <div class="mt-3">
                      <div id="underline-1" role="tabpanel" aria-labelledby="underline-item-1">
                          <div class="grid md:grid-cols-2 gap-4">
                            <div>
                              <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">الإسم <span class="text-danger">*</span></label>
                                <input type="text" class="my-auto ti-form-input " name="name" placeholder="الإسم"  >
                              </div>
                              <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">التصنيف <span class="text-danger">*</span></label>
                                <select class="ti-form-select " name="category_id" >
                                    <option value="">إختر</option>
                                    @if ($categories->count() > 0)
                                        @foreach ($categories as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                              </div>
                              <div class="space-y-2 mb-5">
                                  <label class="ti-form-label mb-0">الفئة <span class="text-danger">*</span></label>
                                  <select class="ti-form-select " name="type" >
                                      <option value="">إختر</option>
                                      <option value="manually">تعامل يدوي</option>
                                      <option value="apis">apis</option>
                                      <option value="numbers">أرقام</option>
                                      <option value="cards">قسائم</option>
                                  </select>
                              </div>
                              
                              <div class="space-y-2 mb-2">
                                <label class="ti-form-label mb-0">الصورة <span class="text-danger">*</span></label>
                                <input required type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                              </div>
                            </div>
                            <div>
                              <div class="space-y-2 mb-5">
                                  <input type="hidden" value="off" name="enable_qty">
                                  <input type="checkbox" name="enable_qty" id="hs-basic-usage" checked class="ti-switch toggleshow">
                                  <label for="hs-basic-usage" class="font-semibold" >تفعيل الكمية</label>
                              </div>
                              <div class="space-y-2 mb-5 ">
                                  <div class="grid grid-cols-2 gap-4">
                                      <div>
                                          <label class="ti-form-label mb-0">اقل كمية </label>
                                          <input type="number" name="minimum" class="my-auto ti-form-input"  value="1" >
                                      </div>
                                      <div>
                                          <label class="ti-form-label mb-0">اقصى كمية </label>
                                          <input type="number" name="maximum" class="my-auto ti-form-input "  value="1" >
                                      </div>
                                  </div>
                              </div> 
                              <div class="space-y-2 mb-5">
                                <input type="hidden" value="off" name="enable_field">
                                  <input  type="checkbox" name="enable_field" checked id="hs-basic-usage1"  class="ti-switch toggleshow">
                                  <label for="hs-basic-usage1" class="font-semibold ">حقل إضافي</label>
                              </div> 
                              <div>
                                <div class="space-y-2 mb-5 " >
                                    <label class="ti-form-label mb-0">إسم الحقل <span class="text-danger">*</span></label>
                                    <input type="text" name="custom_field" class="my-auto ti-form-input" placeholder="رقم اللاعب" >
                                </div>
                                <div class="space-y-2 mb-5">
                                  <input type="checkbox" name="check_player_enable" id="hs-basic-usage1"  class="ti-switch toggleshow">
                                  <label for="hs-basic-usage1" class="font-semibold ">التحقق من البيانات</label>
                              </div> 
                                <div class="grid md:grid-cols-2 gap-2" style="display: none">
                                  <div class="space-y-2 mb-5 col-span-2">
                                    <label class="ti-form-label mb-0">استخدام api للتحقق </label>
                                    <select class="ti-form-select check_player_bots" name="check_player_api" >
                                        <option value="bots" data-value="pubg,freefire,likee,bigolive,hiya">Custom Bot</option>
                                        <option value="xpcard" data-value="ahlan,pubg,freefire,likee,bigolive,oohla">Xpcard Api</option>
                                    </select>
                                  </div>
                                  <div class="space-y-2 mb-5">
                                    <label class="ti-form-label mb-0">إختيار الفئة</label>
                                    <select class="ti-form-select check_player_type" name="check_player_type" >
                                      <option value="pubg">pubg</option>
                                      <option value="freefire">freefire</option>
                                      <option value="likee">likee</option>
                                      <option value="bigolive">bigolive</option>
                                      <option value="hiya">hiya</option>
                                    </select>
                                  </div>
                                  <div class="space-y-2 mb-5">
                                    <label class="ti-form-label mb-0">إجباري</label>
                                    <select class="ti-form-select " name="check_player_required">
                                      <option value="yes">نعم</option>
                                      <option value="no">لا</option>
                                    </select>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                      </div>
                      <div id="underline-4" class="hidden" role="tabpanel" aria-labelledby="underline-item-4">
                        <div class="grid md:grid-cols-2 gap-4">
                          <div class="col-span-2">
                            <div class="space-y-2 mb-5">
                              <label class="ti-form-label mb-0">عرض الشركة او إخفائها</label>
                              <div class="flex">
                                <div class="relative flex items-start"> 
                                    <div class="flex items-center h-5 mt-1"> 
                                        <input value="customer" checked id="hs-checkbox-delete" name="visibility[]" type="checkbox" class="ti-form-checkbox" aria-describedby="hs-checkbox-delete-description" checked=""> 
                                    </div> 
                                    <label for="hs-checkbox-delete" class="ltr:ml-2 rtl:mr-2">  <span class="block text-sm font-medium text-gray-800 dark:text-white">المستخدمين</span> </label>    
                                </div> 
                                <div class="relative flex items-start mr-3"> 
                                    <div class="flex items-center h-5 mt-1"> 
                                        <input value="distributor" checked id="hs-checkbox-archive" name="visibility[]" type="checkbox" class="ti-form-checkbox" aria-describedby="hs-checkbox-archive-description"> 
                                    </div> 
                                    <label for="hs-checkbox-archive" class="ltr:ml-2 rtl:mr-2">  <span class="block text-sm font-medium text-gray-800 dark:text-white">الوكلاء</span>  </label> 
                                </div> 
                              </div>
                            
                              
                            </div>
                            <div class="col-span-2 grid md:grid-cols-2 gap-5">
                              <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">العرض حسب المناطق </label>
                                <select name="cities_visibility" class="ti-form-select cities_visibility" >
                                  <option value="all">المنتج متاح لجميع المناطق</option>
                                  <option value="only_for">المنتج متاح للمناطق المحددة</option>
                                  <option value="all_except">المنتج غير متاح للمناطق المحددة</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-span-2 grid md:grid-cols-2 gap-5 select_city"  style="display: none">
                              <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">إختيار المناطق </label>
                                <select  class="ti-form-select selected_cities" name="selected_cities[]" data-trigger id="choices-multiple-remove-button" multiple>
                                  @if (count($cities) > 0)
                                      @foreach ($cities as $city)
                                          <option value="{{$city->id}}">{{$city->name}}</option>
                                      @endforeach
                                  @endif
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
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
    <!-- filepond File Upload  Css -->
    <script src="{{asset('assets/js/choices.min.js')}}"></script>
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
     const multipleCancelButton = new Choices(
    '#choices-multiple-remove-button',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  );  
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
      $('.check_player_bots').on('change',function(index,value){
        var selected = $('option:selected', this).data('value');
        var array = selected.split(',');
        var data = '';
        $.each(array,function(index,value){
            data += '<option value="'+value+'">'+value+'</option>';
        });
       
        $('.check_player_type').fadeOut(function(){
          $(this).fadeIn();
          $('.check_player_type').html(data);
        });
      });
      $("html").on('change','.cities_visibility', function() {
        var type = $('option:selected', this).val();
          if (type != 'all') {
            $('.select_city').slideDown();
          }else{
            $('.select_city').slideUp();
          }
      });   
      $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();

          if($('.cities_visibility').val() != 'all' && $('.selected_cities').val() == ''){
          Swal.fire({
            icon: 'warning',
            title: 'يرجى إختيار المناطق',
            showConfirmButton: false,
          })
        }else{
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
                        title: 'تم إضافة الشركة بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        pond.removeFiles();
                        window.location.href = '{{route('admin.companies.index')}}';
                      })
                    }, 2000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('إنشاء').removeAttr('disabled');
              }
          });
        }

          
      });

    



  })();
  </script>
@endpush