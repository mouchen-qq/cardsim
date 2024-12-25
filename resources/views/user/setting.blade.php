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
                                <div class="flex gap-2 mb-3">
                                    <svg class="w-7 h-7 dark:text-gray-300" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"></path>
                                    </svg>
                                    <h3 class="dark:text-gray-300">البيانات الشخصية</h3>
                                </div>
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
                                            <button style="width: 75px;height: 33px;" type="button" id="generate_access_token" class="text-white absolute end-2.5 bottom-2.5 bg-indigo-500 hover:opacity-80 font-medium rounded-lg text-sm">توليد</button>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mb-6">
                                    <div class="custom_checkbox inline-block" >
                                        <input type="checkbox" name="email_auth" class="hidden" value="off" checked/>
                                        <input @checked(auth()->user()->email_auth == 'on') type="checkbox" name="email_auth" class="hidden" id="switch_custom" /><label for="switch_custom">Toggle</label>
                                    </div>
                                    <label for="name" class="text-sm font-medium text-gray-900 dark:text-white">المصادقة التنائية</label>
                                </div>

                                <div class="mb-6">
                                    <div class="custom_checkbox inline-block" >
                                        <input type="checkbox" name="googlefactor" class="hidden" value="0" checked/>
                                        <input @checked(auth()->user()->googlefactor == '1') value="1" type="checkbox" name="googlefactor" class="hidden google_witch" id="google_witch" /><label for="google_witch">Toggle</label>
                                    </div>
                                    <label for="name" class="text-sm font-medium text-gray-900 dark:text-white">Google Authenticator</label>
                                </div>

                                <div class="flex gap-2 mb-3">
                                    <svg class="w-7 h-7 dark:text-gray-300" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33"></path>
                                    </svg>
                                    <h3 class="dark:text-gray-300">المصادقة البيومترية </h3>
                                </div>
                                @if (auth()->user()->googlefactor == '1')
                                
                                    @if (auth()->user()->enable_biometric == 'on')
                                        <div>
                                            <button class="bg-green-500 hover:opacity-80 text-xs rounded-md text-white disable_biometric p-2" type="button">إلغاء التفعيل</button>
                                        </div>
                                    @else 
                                    <div class="isNotMobile hidden">
                                        <p class="text-xs text-gray-700 dark:text-gray-400 mb-1">يمكنك الوصول إلى هذا الإعداد على هاتفك المحمول لتمكين هذه الميزة. </p>
                                        <p class="text-xs text-gray-700 dark:text-gray-400">بمجرد تمكينها، ستتمكن من استخدام المصادقة البيومترية لتسجيل الدخول بشكل أسرع والمصادقة بسرعة. </p>
                                    </div>
                                    <div class="isMobile hidden">
                                        <button class="bg-gray-500 rounded-md hover:opacity-80 text-white text-xs enable_biometric p-2" type="button">تفعيل الخاصية</button>
                                    </div>
                                    @endif
                                @else 
                                <p class="text-xs text-gray-700 dark:text-gray-400 mb-1">يتوجب تفعيل مصادقة جوجل لتفعيل هدا الخيار</p>
                                @endif

                                <button type="submit" id="saveBtn1" class="mt-5 text-white bg-indigo-500 hover:opacity-80 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">حفظ البيانات</button>

                            </form>
                        </div>
                        <div>
                            <div class="flex gap-2 mb-3">
                                <svg class="w-7 h-7 dark:text-gray-300" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z"></path>
                                  </svg>
                                <h3 class="dark:text-gray-300">تغيير كلمة السر</h3>
                            </div>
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
                                <button type="submit" id="saveBtn" class="text-white bg-indigo-500 hover:opacity-80 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">تغيير كلمة السر</button>
                            </form>
                        </div>
                    </div>
                    
            </div>

        </div>
    </div>
</section>
 <!-- Main modal -->
 @if (auth()->user()->googlefactor != '1')
 <div id="staticModal" class="fixed hidden top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full justify-center items-center flex">
    <div modal-backdrop="" class="close_modal bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-1"></div>
      <div class="relative w-full max-w-2xl max-h-full">
          <!-- Modal content -->
          <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
              <!-- Modal header -->
              <div class="rounded-xl modal_loading hidden dark:bg-gray-800" ><div class="lds-ripple"><div></div><div></div></div></div>
              <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-medium text-gray-900 dark:text-white">
                   Google Authenticator
                </h3>
                <button type="button" class="close_modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 mr-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="staticModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <form class="p-4" id="googlecode_check_form" action="{{route('user.verify_google_two')}}" autocomplete="off" autocapitalize="false">
                @php
                            $google2fa = app('pragmarx.google2fa');
                                                
                            $registration_data = $google2fa->generateSecretKey();
                            
                            $QR_Image = $google2fa->getQRCodeInline(
                                config('app.name'),
                                auth()->user()->email,
                                $registration_data
                            );

                        @endphp
                        <h6 class="text-center dark:text-gray-200">يرجى تحميل التطبيق <a class="text-indigo-500 dark:text-white" target="_blank" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en_US">من هنا </a> والتقاط الرمز</h6>
                        <div class="flex justify-center">
                            <div class="inline-block border border-gray-300 my-3">
                                {!! $QR_Image !!}
                            </div>
                        </div>
                        <div class="flex items-center gap-3 justify-center">
                            <div class="border-b border-gray-400 w-10"></div>
                            <div class="font-medium dark:text-gray-200">أو</div>
                            <div class="border-b border-gray-400 w-10"></div>
                        </div>
                        <div class="">
                          
                            <div class="max-w-sm m-auto mb-5">
                                <label for="code" class="text-sm dark:text-gray-200">نسخ الكود</label>
                                <div class="relative">
                                  <input id="code" type="text" name="google2fa_secret" value="{{$registration_data}}" class=" col-span-6 bg-gray-50 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-2.5 py-4 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" value="npm install flowbite"  readonly>
                                  <button type="button" data-code="{{$registration_data}}" class="copy_input absolute end-2.5 top-1/2 -translate-y-1/2 text-gray-900 dark:text-gray-400 hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-600 dark:hover:bg-gray-700 rounded-lg py-2 px-2.5 inline-flex items-center justify-center bg-white border-gray-200 border">
                                      <span id="default-message" class="inline-flex items-center">
                                          <svg class="w-3 h-3 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                              <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2Zm-3 14H5a1 1 0 0 1 0-2h8a1 1 0 0 1 0 2Zm0-4H5a1 1 0 0 1 0-2h8a1 1 0 1 1 0 2Zm0-5H5a1 1 0 0 1 0-2h2V2h4v2h2a1 1 0 1 1 0 2Z"/>
                                          </svg>
                                          <span class="text-xs font-semibold">نسخ</span>
                                      </span>
                                      <span id="success-message" class="hidden inline-flex items-center">
                                          <svg class="w-3 h-3 text-blue-700 dark:text-blue-500 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                                              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                                          </svg>
                                          <span class="text-xs font-semibold text-blue-700 dark:text-blue-500">Copied</span>   
                                      </span>
                                  </button>
                                </div>
                              </div>
                            <div class="w-full max-w-sm m-auto mb-3">
                                <div class="mb-2 flex justify-between items-center">
                                    
                                    <label for="insert_code" class="text-sm font-medium text-gray-900 dark:text-white">إدخال الرمز <span class="error-text text-red-500"></span></label>
                                </div>
                                <div class="flex items-center ">
                                    <div class="relative w-full">
                                        <input id="insert_code" name="insert_code" type="text" required class="type_code rounded-s-lg bg-gray-50 border border-e-0 border-gray-300 text-gray-500 dark:text-gray-400 text-sm block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 " />
                                    </div>
                                    <button class="z-0 flex-shrink-0 rounded-e-xl inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-white bg-indigo-500 hover:opacity-80">تحقق</button>
                                </div>
                            </div>
                        </div>
            </form>
          </div>
      </div>
  </div>
 @endif
 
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
<script src="{{asset('assets/js/detectDevice.js')}}"></script>

    <script>
  if (jQuery.browser.mobile) {
    $('.isMobile').removeClass('hidden');
} else {
    $('.isNotMobile').removeClass('hidden');
}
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


    $("html").on('click', '.enable_biometric', async function(e) {

    try {
        const challenge = Uint8Array.from('dummy_challenge', c => c.charCodeAt(0)); // Replace with a secure, random challenge from your server

        const userId = Uint8Array.from('{{auth()->user()->id}}', c => c.charCodeAt(0)); // Use your user's unique ID here

        const options = {
            publicKey: {
                challenge: challenge,
                rp: {
                    name: "{{config('app.name')}}", 
                    id: "{{ str_replace(['https://', 'www.'], '', config('app.url')) }}"
                },
                user: {
                    id: userId, 
                    name: "{{auth()->user()->email}}", 
                    displayName: "{{auth()->user()->name}}"
                },
                pubKeyCredParams: [ { type: "public-key", alg: -7 }],
                authenticatorSelection: {
                    authenticatorAttachment: "platform",
                    userVerification: "required"
                },
                timeout: 60000, 
                attestation: "direct" 
            }
        };

        const credential = await navigator.credentials.create(options);
        
        if (credential) {
        
            const rawId = credential.rawId;
        
            $.ajax({
                url: '{{route('user.settings_biometric')}}', // Adjust to your backend route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    rawId: arrayBufferToBase64(rawId),
                    status: 'enable'
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
            
                }
            });
        }
    } catch (error) {
        console.error("Error creating biometric credential:", error);
    }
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
$('.google_witch').on('change',function () {
    if(this.checked) {
        $('#staticModal').toggleClass('hidden');
    }
})
$('html').on('click','.close_modal',function(){
    $('#staticModal').toggleClass('hidden');
    $('.google_witch').prop('checked',false)
  });
  $("html").on('submit','#googlecode_check_form', function(e) {
          e.preventDefault();
          var link = $("#googlecode_check_form").attr('action');
          $('.modal_loading').fadeIn();
          $('.error-text').html('');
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
                setTimeout(function() { 
                    $('.modal_loading').fadeOut();
                    if (response.message == 'success') {
                        window.location.href = '{{route('user.settings.index')}}';
                    }else{
                       
                        $('.error-text').html(response.message);
                    }
                    
                }, 500);
              },
              error: function(response) {
                 
              }
          });
      });    

      $('.copy_input').on('click',function(){
        var textToCopy = $(this).data('code').trim();
        var tempTextarea = $('<textarea>');
        $('body').append(tempTextarea);
        tempTextarea.val(textToCopy).select();
        document.execCommand('copy');
        tempTextarea.remove();
        $(this).append('<span class="tooltip">تم نسخ المحتوى</span>');
        $('.tooltip').fadeIn();
        setTimeout(() => {
            $('.tooltip').fadeOut();
        }, 1000);
      });

      $("html").on('click', '.disable_biometric', function() {
            var rawId = '';
                $.ajax({
                url: '{{route('user.settings_biometric')}}', // Adjust to your backend route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    rawId: rawId,
                    status: 'disable',
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
                
                }
            });
        });
    </script>
@endpush

   
