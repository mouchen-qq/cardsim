@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/js/Sortable.min.js')}}">
@endpush
@section('content')
<style>
  .select2{
    width: 100% !important;
  }
</style>

<!-- Start::row-1 -->

    <div class="grid grid-cols-12 gap-x-6">
        <div class="col-span-12 xl:col-span-3">
          <div class="box">
            <div class="box-body pt-5">
              <nav class="flex flex-col space-y-2" aria-label="Tabs" role="tablist" data-hs-tabs-vertical="true">
                <button type="button" class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white -mr-px py-3 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 active" id="profile-settings-item-1" data-hs-tab="#profile-settings-1" aria-controls="profile-settings-1" role="tab">
                  <i class="ri ri-shield-user-line"></i> الإعدادات العامة
                </button>
                <button type="button" class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white -mr-px py-3 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300" id="profile-settings-item-2" data-hs-tab="#profile-settings-2" aria-controls="profile-settings-2" role="tab">
                  <i class="ri ri-global-line"></i> Logos & FavIcon
                </button>
                <button type="button" class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white -mr-px py-3 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300" id="profile-settings-item-3" data-hs-tab="#profile-settings-3" aria-controls="profile-settings-3" role="tab">
                  <i class="ri ri-lock-line"></i> معلومات الإيميل
                </button>
                <button type="button" class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white -mr-px py-3 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300" id="profile-settings-item-4" data-hs-tab="#profile-settings-4" aria-controls="profile-settings-4" role="tab">
                    <i class="ri ri-account-circle-line"></i>إعدادات الحساب
                  </button>
              
              </nav>
            </div>
          </div>
        </div>
        <div class="col-span-12 xl:col-span-9">
          <div class="box">
            <div class="box-body p-0">
              <div id="profile-settings-1" role="tabpanel" aria-labelledby="profile-settings-item-1">
                <div class="box border-0 shadow-none mb-0">
                  <div class="box-header">
                    <h5 class="box-title leading-none flex"><i class="ri ri-shield-user-line ltr:mr-2 rtl:ml-2"></i> الإعدادات العامة</h5>
                  </div> 
                  <div class="box-body">
                    <div>
                      <form action="{{route('admin.settings.store')}}" method="POST">
                        @csrf
                      <div class="grid lg:grid-cols-2 gap-6">
                          <div class="space-y-2 md:col-span-1 col-span-2">
                              <label class="ti-form-label mb-0">إسم الموقع</label>
                              <input type="text" name="website_title" class="my-auto ti-form-input" placeholder="اسم الموقع" value="{{$settings->value('website_title')}}">
                          </div>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                              <label class="ti-form-label mb-0">عملة الموقع</label>
                              <input type="text" name="website_currency" value="{{$settings->value('website_currency')}}" class="my-auto ti-form-input" placeholder="$">
                          </div>
                          <div class="space-y-2 col-span-2">
                              <label class="ti-form-label mb-0">وصف قصير</label>
                              <input type="text" name="website_descr" value="{{$settings->value('website_descr')}}" class="my-auto ti-form-input" placeholder="وصف قصير">
                          </div>
                          <div>
                            <h4 class="col-span-2 font-semibold mb-2">- تفعيل التصنيفات</h4>
                            <div class="space-y-2 mb-5">
                              <select class="ti-form-select " name="enable_categories" >
                                  
                                  <option @selected($settings->value('enable_categories') == 'active') value="active">تفعيل</option>
                                  <option @selected($settings->value('enable_categories') == 'inactive') value="inactive">إيقاف</option>
                              </select>
                            </div>
                          </div>
                          @if (auth()->user()->role_as == 'superadmin')
                            <div>
                              <h4 class="col-span-2 font-semibold mb-2">- لون الموقع</h4>
                              <div class="space-y-2 mb-5">
                                <input type="color" class="w-32 p-2 h-10" name="website_color" value="{{$settings->value('website_color')}}">
                              </div>
                            </div>
                          @endif
                          
                          <h4 class="col-span-2 font-semibold">- الفواتير</h4>

                          <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">الحد الادنى لسحب الارباح</label>
                            <input type="number" name="min_withdrawals" value="{{$settings->value('min_withdrawals')}}" class="my-auto ti-form-input">
                          </div>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">أقل قيمة لشراء القسائم</label>
                            <input type="number" name="min_voucher_amount" value="{{$settings->value('min_voucher_amount')}}" class="my-auto ti-form-input" >
                          </div>
                           <h4 class="col-span-2 font-semibold">- بيانات التلجرام لإرسال الطلب</h4>
                           <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">token</label>
                            <input type="text" name="telegram_token" value="{{$settings->value('telegram_token')}}" class="my-auto ti-form-input">
                          </div>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">id</label>
                            <input type="text" name="telegram_id" value="{{$settings->value('telegram_id')}}" class="my-auto ti-form-input">
                          </div>
                           <h4 class="col-span-2 font-semibold">API </h4>
                           <div class="col-span-2 space-y-2 ">
                            <label class="ti-form-label mb-0">Api Documentation Link</label>
                            <input type="text" name="api_documentation" value="{{$settings->value('api_documentation')}}" class="my-auto ti-form-input">
                          </div>
                          <h4 class="col-span-2 font-semibold">- بيانات التواصل</h4>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">رقم الواتساب</label>
                            <input type="number" name="whatsapp_number" value="{{$settings->value('whatsapp_number')}}" class="my-auto ti-form-input">
                          </div>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">رقم التلجرام</label>
                            <input type="number" name="telegram_number" value="{{$settings->value('telegram_number')}}" class="my-auto ti-form-input">
                          </div>
                          <h4 class="col-span-2 font-semibold">- الحساب</h4>
                          <div class="col-span-2 grid md:grid-cols-4 gap-4">
                            <div class="flex items-center"> 
                              <input type="checkbox" name="enable_sign_in" id="hs-small-switch" value="active" @checked($settings->value('enable_sign_in') == 'active') class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5">
                              <label for="hs-small-switch" class="mr-1">التسجيل فالموقع</label>
                            </div>
                            <div class="flex items-center"> 
                              <input type="checkbox" name="enable_google_sign_in" id="hs-small-switch" value="active" @checked($settings->value('enable_google_sign_in') == 'active') class="check_all ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5">
                              <label for="hs-small-switch" class="mr-1">التسجيل عن طريق جوجل</label>
                            </div>
                          </div>
                          <h4 class="col-span-2 font-semibold">- بيانات جوجل الخاصة بالتسجيل</h4>
                          <div class="col-span-2 grid md:grid-cols-3 gap-4">
                            <div class="space-y-2 md:col-span-1 col-span-2">
                              <label class="ti-form-label mb-0">GOOGLE_CLIENT_ID</label>
                              <input type="text" name="google_client_id" class="my-auto ti-form-input" placeholder="GOOGLE_CLIENT_ID" value="{{$settings->value('google_client_id')}}">
                          </div>
                            <div class="space-y-2 md:col-span-1 col-span-2">
                              <label class="ti-form-label mb-0">GOOGLE_CLIENT_SECRET</label>
                              <input type="text" name="google_client_secret" class="my-auto ti-form-input" placeholder="GOOGLE_CLIENT_SECRET" value="{{$settings->value('google_client_secret')}}">
                          </div>
                          <div class="space-y-2 md:col-span-1 col-span-2">
                              <label class="ti-form-label mb-0">GOOGLE_REDIRECT_URI</label>
                              <input type="text" name="google_redirect_url" class="my-auto ti-form-input" placeholder="google_redirect_url" value="{{$settings->value('google_redirect_url')}}">
                          </div>
                          </div>
                      </div>
                      <div class="mt-5 text-left">
                        <button type="submit" name="" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri ri-refresh-line"></i> تحديت البيانات </button>
                      </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              <div id="profile-settings-2" class="hidden" role="tabpanel" aria-labelledby="profile-settings-item-2">
                <div class="box border-0 shadow-none mb-0">
                  <div class="box-header">
                    <h5 class="box-title leading-none flex"><i class="ri ri-global-line ltr:mr-2 rtl:ml-2"></i> Favicon & Logos</h5>
                  </div>
                  <div class="box-body">
                    <div class="grid lg:grid-cols-3 gap-6">
                      <div class="space-y-2 mb-2">
                        <label class="ti-form-label mb-0">الشعار</label>
                        <input  type="file" name="logo" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                    </div>
                    <div class="space-y-2 mb-2">
                        <label class="ti-form-label mb-0">الشعار الوضع المضلم</label>
                        <input  type="file" name="darklogo" class="filepond basic-logodark" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                    </div>
                    <div class="space-y-2 mb-2">
                        <label class="ti-form-label mb-0">favicon</label>
                        <input  type="file" name="favicon" class="filepond basic-favicon" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                    </div>
                    </div>
                    
                  </div>
                </div>
              </div>
            <div id="profile-settings-3" class="hidden" role="tabpanel" aria-labelledby="profile-settings-item-3">
                <div class="box border-0 shadow-none mb-0">
                  <div class="box-header">
                    <h5 class="box-title leading-none flex"><i class="ri ri-lock-line ltr:mr-2 rtl:ml-2"></i> معلومات الإيميل</h5>
                  </div>
                  <div class="box-body">
                    <form action="{{route('admin.settings.store')}}" method="POST">
                      @csrf
                    <div class="grid lg:grid-cols-2 gap-6">
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail Host :</label>
                            <input type="text" name="mail_host" value="{{$settings->value('mail_host')}}" class="my-auto ti-form-input" placeholder="Mail Host">
                        </div>
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail Pört :</label>
                            <input type="text" name="mail_port" value="{{$settings->value('mail_port')}}" class="my-auto ti-form-input" placeholder="Mail Pört">
                        </div>
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail Username :</label>
                            <input type="text" name="mail_username" value="{{$settings->value('mail_username')}}" class="my-auto ti-form-input" placeholder="Mail Username">
                        </div>
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail Encryption</label>
                            <input type="text" name="mail_encrypt" value="{{$settings->value('mail_encrypt')}}" class="my-auto ti-form-input" placeholder="Mail Encryption">
                        </div>
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail Password :</label>
                            <input type="text" name="mail_pass" value="{{$settings->value('mail_pass')}}" class="my-auto ti-form-input" placeholder="Mail Password">
                        </div>
                        <div class="space-y-2 md:col-span-1 col-span-2">
                            <label class="ti-form-label mb-0">Mail From Address :</label>
                            <input type="text" name="mail_from" value="{{$settings->value('mail_from')}}" class="my-auto ti-form-input" placeholder="Mail From Address">
                        </div>
                      
                    </div>
                    <div class="mt-5 text-left">
                      <button type="submit" name="" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri ri-refresh-line"></i> تحديت البيانات </button>
                    </div>
                    </form>
                  </div>
                </div>
            </div>
            <div id="profile-settings-4" class="hidden" role="tabpanel" aria-labelledby="profile-settings-item-4">
              <div class="box border-0 shadow-none mb-0">
                <div class="box-header">
                  <h5 class="box-title leading-none flex"><i class="ri ri-shield-user-line ltr:mr-2 rtl:ml-2"></i>إعدادات الحساب</h5>
                </div>
                <div class="box-body">
                  <form action="{{route('admin.admin_info')}}" method="POST">
                    @csrf
                    <div class="grid lg:grid-cols-2 gap-4">
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الإسم </label>
                          <input type="text" class="my-auto ti-form-input" value="{{auth()->user()->name}}" name="name" placeholder="الإسم الكامل"  >
                        </div>
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الإيميل </label>
                          <input type="text" class="my-auto ti-form-input " value="{{auth()->user()->email}}" name="email" placeholder="الإيميل"  >
                        </div>
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الهاتف </label>
                          <input type="text" class="my-auto ti-form-input" name="phone" min="0" value="{{auth()->user()->phone}}"  placeholder="الهاتف" >
                        </div>
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">كلمة السر الجديدة </label>
                          <input type="text" class="my-auto ti-form-input " name="password" placeholder="كلمة السر"  >
                        </div> 
                        <div class="space-y-2 mb-3 col-span-2">
                          <input type="checkbox" @checked(auth()->user()->email_auth == 'on') name="email_auth" id="hs-basic-usage5" class="ti-switch">
                          <label for="hs-basic-usage5" class="font-semibold">المصادقة التنائية</label>
                        </div>
                        <div class="space-y-2 mb-3 col-span-2">
                            <input type="checkbox" name="googlefactor" @checked(auth()->user()->googlefactor == '1') value="1" id="googlefactor" class="ti-switch google_witch">
                            <label for="googlefactor" class="font-semibold">Google Authenticator</label>
                            <button type="button"  data-hs-overlay="#hs-focus-management-modal" class="reactivity-add hidden" id="reactivity-add">show</button>
                        </div>
                        <div>
                          <div class="flex gap-2 mb-3">
                            <svg class="w-7 h-7 dark:text-gray-300" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33"></path>
                            </svg>
                            <h3 class="dark:text-gray-300">المصادقة البيومترية </h3>
                          </div>
                          @if (auth()->user()->googlefactor == '1')
                            @if (auth()->user()->enable_biometric == 'on')
                            <button class="bg-green-500 hover:opacity-80 rounded-md text-white disable_biometric p-2" type="button">إلغاء التفعيل</button>
                            @else 
                              <div class="isNotMobile hidden">
                                <p class="text-xs text-gray-700 dark:text-gray-400 mb-1">يمكنك الوصول إلى هذا الإعداد على هاتفك المحمول لتمكين هذه الميزة. </p>
                                <p class="text-xs text-gray-700 dark:text-gray-400">بمجرد تمكينها، ستتمكن من استخدام المصادقة البيومترية لتسجيل الدخول بشكل أسرع والمصادقة بسرعة. </p>
                              </div>
                              <div class="isMobile hidden">
                                <button class="bg-gray-500 rounded-md text-white enable_biometric p-2" type="button">تفعيل الخاصية</button>
                              </div>
                            @endif
                          @else 
                          <p class="text-xs text-gray-700 dark:text-gray-400 mb-1">يتوجب تفعيل مصادقة جوجل لتفعيل هدا الخيار</p>
                          @endif
                        </div>
                      </div>
                      <div class="mt-5 text-left">
                        <button type="submit" name="" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri ri-refresh-line"></i> تحديت البيانات </button>
                      </div>
                  </form>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>
    </div>
@if (auth()->user()->googlefactor != '1')
  <!-- End::row-1 -->
  <div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <form class="p-4" id="googlecode_check_form" action="{{route('admin.verify_google_two')}}" autocomplete="off" autocapitalize="false">
        @csrf
        <div class="ti-modal-content">
          <div class="ti-modal-header">
            <h3 class="ti-modal-title">
              Google Authenticator
            </h3>
            <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
              <span class="sr-only">Close</span>
              <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
              </svg>
            </button>
          </div> 
          <div class="ti-modal-body" style="overflow-y: visible !important;">
            @php
                $google2fa = app('pragmarx.google2fa');
                                    
                $registration_data = $google2fa->generateSecretKey();
                
                $QR_Image = $google2fa->getQRCodeInline(
                    config('app.name'),
                    auth()->user()->email,
                    $registration_data
                );

            @endphp
            <h6 class="text-center">يرجى تحميل التطبيق <a class="text-orange-500" target="_blank" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en_US">من هنا </a> والتقاط الرمز</h6>
            <div class="flex justify-center">
                <div class="inline-block border border-gray-300 my-3">
                    {!! $QR_Image !!}
                </div>
            </div>
            <div class="flex items-center gap-3 justify-center">
                <div class="border-b border-gray-400 w-10"></div>
                <div class="font-medium">أو</div>
                <div class="border-b border-gray-400 w-10"></div>
            </div>
            <div class="">
                
                <div class="max-w-sm m-auto mb-5">
                  <label for="code" class="text-sm">نسخ الكود</label>
                  <div class="relative">
                    <input id="code" type="text" name="google2fa_secret" value="{{$registration_data}}" class=" col-span-6 bg-gray-50 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-2.5 py-4 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" value="npm install flowbite" readonly>
                    <button type="button" data-code="{{$registration_data}}" class="copy_input absolute left-2 end-2.5 top-1/2 -translate-y-1/2 text-gray-900 dark:text-gray-400 hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-600 dark:hover:bg-gray-700 rounded-lg py-2 px-2.5 inline-flex items-center justify-center bg-white border-gray-200 border">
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
             
                <div class="mb-5"> 
                  <label for="hs-search-box-with-loading-4" class="ti-form-label">إدخال الرمز <span class="error-text text-red-500"></span></label>
                  <div class="flex rounded-sm">
                    <input type="number" id="hs-search-box-with-loading-4" name="insert_code" class="ti-form-input rounded-none rounded-s-sm focus:z-10" placeholder="إدخال الرمز"> 
                    <button type="submit" class="py-2 px-3 inline-flex flex-shrink-0 justify-center items-center gap-2 rounded-e-sm border border-transparent font-semibold bg-primary text-white hover:bg-primary focus:z-10 focus:outline-none focus:ring-0 focus:ring-primary transition-all text-sm"> 
                      <span class="hidden animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> 
                      </span> 
                      تحقق 
                    </button> 
                  </div> 
                </div>
            </div>
          </div>
         
        </div>
      </form>
    </div>
  </div>
@endif
  <!-- End::row-1 -->

@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
<script src="https://unpkg.com/sortablejs-make/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>
<script src="{{asset('assets/js/detectDevice.js')}}"></script>
<script>
    if (jQuery.browser.mobile) {
    $('.isMobile').removeClass('hidden');
} else {
    $('.isNotMobile').removeClass('hidden');
}
  $('#choose_dist').select2();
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
          url: "{{route('admin.settings_sortby')}}",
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
 
  //-------upload image
  FilePond.registerPlugin(
      FilePondPluginImagePreview,
      FilePondPluginImageExifOrientation,
      FilePondPluginFileValidateSize,
      FilePondPluginFileValidateType
    );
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
              process: '{{ route('admin.upload_logo') }}',
              revert: '{{ route('admin.destroy_logo',1) }}', 
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
          }
      });
    const SingleElement = document.querySelector('.basic-filepond');
    const pond = FilePond.create(SingleElement, {
          acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
          maxFileSize: '2MB',
          @if (!empty($settings->value("logo")))
          files: [{
                source: '{{url("/")}}/assets/images/{{$settings->value("logo")}}',
                options: {
                type: 'remote',
                 },
            }],
          @endif
          fileValidateTypeDetectType: (source, type) =>
              new Promise((resolve, reject) => {
                  resolve(type);
              }),
      });
   

      //--------
      const Singlelogodark = document.querySelector('.basic-logodark');
    const pondzasa = FilePond.create(Singlelogodark, {
          acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
          maxFileSize: '2MB',
          @if (!empty($settings->value("darklogo")))
          files: [{
                source: '{{url("/")}}/assets/images/{{$settings->value("darklogo")}}',
                options: {
                type: 'remote',
                 },
            }],
          @endif
        
          fileValidateTypeDetectType: (source, type) =>
              new Promise((resolve, reject) => {
                  resolve(type);
              }),
      });
      

    const Singlefav = document.querySelector('.basic-favicon');
    const pondsz = FilePond.create(Singlefav, {
          acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
          maxFileSize: '2MB',
          @if (!empty($settings->value("favicon")))
          files: [{
                source: '{{url("/")}}/assets/images/{{$settings->value("favicon")}}',
                options: {
                type: 'remote',
                 },
            }],
          @endif
          
          fileValidateTypeDetectType: (source, type) =>
              new Promise((resolve, reject) => {
                  resolve(type);
              }),
      });
      $('#hs-focus-management-modal').on('click',function(){
        $('.google_witch').prop('checked',false)
      });
      $('.google_witch').on('change',function () {
            if(this.checked) {
              $('#reactivity-add').trigger('click');
            }
        });

        $("html").on('submit','#googlecode_check_form', function(e) {
          e.preventDefault();
          var link = $("#googlecode_check_form").attr('action');
          $('.animate-spin').removeClass('hidden');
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
                   $('.animate-spin').addClass('hidden');
                    if (response.message == 'success') {
                      window.location.reload();
                    }else{
                        $('.error-text').html(response.message);
                    }
                    
                }, 500);
              },
              error: function(response) {
                 
              }
          });
      });  
      var options = {}
      var notifier = new AWN(options);
      $('.copy_input').on('click',function(){
        var textToCopy = $(this).data('code').trim();
        var tempTextarea = $('<textarea>');
        $('body').append(tempTextarea);
        tempTextarea.val(textToCopy).select();
        document.execCommand('copy');
        tempTextarea.remove();
        notifier.success('تم نسخ النص')
      });  
      
          
function arrayBufferToBase64(buffer) {
    let binary = '';
    const bytes = new Uint8Array(buffer);
    const len = bytes.byteLength;
    for (let i = 0; i < len; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return window.btoa(binary);
}

$("html").on('click', '.disable_biometric', function() {
    var rawId = '';
    $.ajax({
      url: '{{route('admin.settings_biometric')}}', // Adjust to your backend route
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
                    name: "user@example.com", 
                    displayName: "User's Display Name"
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
                url: '{{route('admin.settings_biometric')}}',  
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
</script>
@if(session()->has('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'تم تعديل البيانات بنجاج',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
@endpush