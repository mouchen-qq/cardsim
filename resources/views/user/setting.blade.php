@extends('layouts.users')
@section('title','الإعدادات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/sweetalert2.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">

@endpush
@section('content')
<style>
.swal2-backdrop-show {
    padding: 25px;
}
.swal2-icon-show {
    margin: 14px auto;
}
h2#swal2-title {
    padding:0;
}
.swal2-icon.swal2-warning {
    border-color: #ffa04e;
    color: #ffa04e;
}
.swal2-show {
    border-radius: 34px;
}
button.swal2-confirm.swal2-styled.swal2-default-outline,
button.swal2-cancel.swal2-styled.swal2-default-outline {
    border-radius: 11px;
}
.filepond--root {
	width:170px;
	margin: 0 auto;
}
.filepond--drop-label {
	color: #4c4e53;
}

.filepond--label-action {
	text-decoration-color: #babdc0;
}

.filepond--panel-root {
	background-color: #edf0f4;
}
.filepond--file button{
    -webkit-appearance: button;
    background-color: #00000075;
    background-image: none;
}

.lds-ellipsis,
.lds-ellipsis div {
    box-sizing: border-box;
}
.lds-ellipsis {
    display: inline-block;
    position: relative;
    width: 71px;
    height: 32px;
    transform: scale(0.7);
}
.lds-ellipsis div {
    position: absolute;
    top: 11px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: currentColor;
    animation-timing-function: cubic-bezier(0, 1, 1, 0);
}
.lds-ellipsis div:nth-child(1) {
    left: 8px;
    animation: lds-ellipsis1 0.6s infinite;
}
.lds-ellipsis div:nth-child(2) {
    left: 8px;
    animation: lds-ellipsis2 0.6s infinite;
}
.lds-ellipsis div:nth-child(3) {
    left: 32px;
    animation: lds-ellipsis2 0.6s infinite;
}
.lds-ellipsis div:nth-child(4) {
    left: 56px;
    animation: lds-ellipsis3 0.6s infinite;
}
@keyframes lds-ellipsis1 {
    0% {
        transform: scale(0);
    }
    100% {
        transform: scale(1);
    }
    }
    @keyframes lds-ellipsis3 {
    0% {
        transform: scale(1);
    }
    100% {
        transform: scale(0);
    }
    }
    @keyframes lds-ellipsis2 {
    0% {
        transform: translate(0, 0);
    }
    100% {
        transform: translate(24px, 0);
    }
}


</style>
<section>
    
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <div class="datatables-content">
            <div class="relative">
               <div class="py-3"></div>
               
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-5 mb-5">
                        <div class="md:col-span-2">
                            <div class="mb-6 mt-4">
                                <input style="opacity: 0" required accept="image/png, image/jpeg, image/gif" type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                                <p class="text-red-500 text-sm text-center mt-1">(أقصى حجم 200KB)</p>
                            </div>
                        </div>
                        <div>
                        <form autocapitalize="false" autocomplete="off" action="{{route('user.settings.store')}}" id="addForm1" method="POST">
                            @csrf
                            <h3 class="text-md font-medium mb-6 dark:text-white">البيانات الشخصية</h3>
                                <div class="mb-6">
                                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإسم الكامل</label>
                                    <input type="text" value="{{auth()->user()->name}}" id="name" disabled class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" placeholder="الإسم الكامل" >
                                </div>
                                <div class="mb-6">
                                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإيميل</label>
                                    <input type="text" value="{{auth()->user()->email}}" disabled id="email" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" placeholder="الإيميل" >
                                </div>
                                <div class="mb-6">
                                    <label for="phone" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الهاتف</label>
                                    <input type="number" value="{{auth()->user()->phone}}" id="phone" name="phone" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" placeholder="الهاتف" >
                                </div>
                                @if (auth()->user()->enable_api == 'on')
                                    <div class="mb-6">
                                        <h3 class="text-md font-medium dark:text-gray-300 mb-1">رمز الوصول (API Token)  <a class="mb-3 text-blue-500  text-sm" target="_blank" href="{{get_setting('api_documentation')}}"> Api Documentaion</a></h3>
                                        <div class="relative md:col-span-2 col-span-4">
                                            <input type="search" readonly value="{{auth()->user()->api_key}}" class="block pl-20 generate-access-token w-full p-4 md:text-sm text-xs text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <button style="width: 75px;height: 33px;" type="button" id="generate_access_token" class="text-white absolute end-2.5 bottom-2.5 bg-indigo-600 hover:bg-indigo-700 font-medium rounded-lg text-sm">توليد</button>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mb-6">
                                    <div class="custom_checkbox inline-block" >
                                        <input @checked(auth()->user()->email_auth == 'on') type="checkbox" name="email_auth" class="hidden" id="switch_custom" /><label for="switch_custom">Toggle</label>
                                    </div>
                                    <label for="name" class="text-sm font-medium text-gray-900 dark:text-white">المصادقة التنائية</label>
                                </div>
                                <button type="submit" id="saveBtn1" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">حفظ البيانات</button>
                                
                            </form>
                        </div>
                        <div>
                            <h3 class="text-md font-medium mb-6 dark:text-white">تغيير كلمة السر</h3>
                            <form autocapitalize="false" id="addForm" autocomplete="off" action="{{route('user.change_password')}}" method="POST">
                                @csrf
                                <div class="mb-6">
                                    <label for="passwordss" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">كلمة السر القديمة</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                                            </svg>
                                        </div>
                                        <input type="password" name="old_password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-9 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"  required>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <label for="newpassword" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">كلمة السر الجديدة</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                                            </svg>
                                        </div>
                                        <input type="password" name="new_password" id="newpassword" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-9 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"  required>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <label for="oldpass" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تأكيد كلمة السر</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                                              </svg>
                                        </div>
                                        <input type="password" name="new_password_confirmation" id="simple-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-9 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                    </div>
                                </div>
                                <button type="submit" id="saveBtn" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">تغيير كلمة السر</button>
                            </form>
                        </div>
                    </div>
                    
            </div>

        </div>
    </div>
</section>
<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
@endsection
@push('js')
<script src="{{asset('assets/js/sweetalert2.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-preview.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-file-encode.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-size-200.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-type.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-edit.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-exif-orientation.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-crop.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-resize.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond-plugin-image-transform.min.js')}}"></script>
<script src="{{asset('assets/js/filepond/filepond.min.js')}}"></script>

    <script>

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
                process: '{{ route('user.profile_image') }}',
                revert: '{{ route('user.destroy_profile_image') }}',  
                load: (src, load) => {
                    fetch(src)
                        .then(res => res.blob())
                        .then(load)
                },
                remove: (src, load) => {
                $.ajax({
                    url: '{{ route('user.destmage') }}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data:{
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        load();
                    }
                })
              },
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
          }
      });
        const pond = FilePond.create(SingleElement, {
            acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
            labelIdle: `قم بسحب وإسقاط صورتك أو <span class="filepond--label-action">تصفح</span>`,
            allowFileTypeValidation: true,
            imagePreviewHeight: 50,
            imageCropAspectRatio: '1:1',
            imageResizeTargetWidth: 50,
            imageResizeTargetHeight: 50,
            stylePanelLayout: 'compact circle',
            styleLoadIndicatorPosition: 'center bottom',
            styleProgressIndicatorPosition: 'right bottom',
            styleButtonRemoveItemPosition: 'left bottom',
            styleButtonProcessItemPosition: 'right bottom',
            files: [{
                    source: '{{ auth()->user()->image_url }}',
                    options: {
                    type: 'local',
                    metadata: { poster: '{{ auth()->user()->image_url }}' }
                    },
                }],
        });
$("html").on('submit','#addForm1', function(e) {
    e.preventDefault();
    $("#saveBtn1").attr('disabled', 'disabled');
    var link = $("#addForm1").attr('action');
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
            $('input, select').removeClass('!border-red-500');
            $('.errorspan').remove();
            $("#saveBtn1").removeAttr('disabled');
            if (response.msg == 'warning') {
            Swal.fire({
                icon: 'error',
                title: response.message,
                showConfirmButton: false,
                timer: 1500
                });
            }else{
            setTimeout(function() { 
                Swal.fire({
                icon: 'success',
                title: response.message,
                showConfirmButton: false,
                timer: 1500
                }).then((result) => {
                window.location.href = '{{route('user.settings.index')}}';
                })
            }, 1000);
            
            
            }
        },
        error: function(response) {
            $("#saveBtn").removeAttr('disabled');
        }
    });
});
$("html").on('submit','#addForm', function(e) {
    e.preventDefault();
    $("#saveBtn").attr('disabled', 'disabled');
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
            $("#saveBtn").removeAttr('disabled');
            $('input, select').removeClass('!border-red-500');
            $('.errorspan').remove();
            if (response.msg == 'warning') {
            Swal.fire({
                icon: 'error',
                title: response.message,
                showConfirmButton: false,
                timer: 1500
                });
            }else{
            setTimeout(function() { 
                Swal.fire({
                icon: 'success',
                title: response.message,
                showConfirmButton: false,
                timer: 1500
                }).then((result) => {
                window.location.href = '{{route('user.settings.index')}}';
                })
            }, 1000);
            
            
            }
        },
        error: function(response) {
            $("#saveBtn").removeAttr('disabled');
        }
    });
});
$('html').on('click','#generate_access_token',function(){
    Swal.fire({
        title: 'هل أنت متأكد',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#000',
        confirmButtonText: 'توليد توكن جديد',
        cancelButtonText: 'تراجع',
    }).then((result) => {
        if (result.isConfirmed) {
        $('#generate_access_token').html('<div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>');
        setTimeout(function() { 
            var rand = function() {
                return Math.random().toString(36).substr(2);
            };

            var token = function() {
                return rand() + rand() + rand(); 
            };

            $('.generate-access-token').val(token());
            $('#generate_access_token').html('توليد');
        }, 1000);
        }
    });
});
    </script>
@endpush

   
