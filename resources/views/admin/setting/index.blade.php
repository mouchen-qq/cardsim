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
<form action="{{route('admin.settings.store')}}" method="POST">
    @csrf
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
                    <i class="ri ri-lock-line"></i> مزودي الخدمة
                  </button>
                  <button type="button" class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white -mr-px py-3 px-3 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300" id="profile-settings-item-4" data-hs-tab="#profile-settings-5" aria-controls="profile-settings-5" role="tab">
                      <i class="ri ri-lock-line"></i> ترتيب الشركات 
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
                          <h4 class="col-span-2 font-semibold">- تفعيل التصنيفات</h4>
                          <div class="space-y-2 mb-5">
                            <select class="ti-form-select " name="enable_categories" >
                                
                                <option @selected($settings->value('enable_categories') == 'active') value="active">تفعيل</option>
                                <option @selected($settings->value('enable_categories') == 'inactive') value="inactive">إيقاف</option>
                            </select>
                        </div>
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
                  </div>
                </div>
            </div>
              <div id="profile-settings-4" class="hidden" role="tabpanel" aria-labelledby="profile-settings-item-4">
                <div class="box border-0 shadow-none mb-0">
                  <div class="box-header">
                    <h5 class="box-title leading-none flex"><i class="ri ri-shield-user-line ltr:mr-2 rtl:ml-2"></i>مزودي الخدمة APIS</h5>
                  </div>
                  <div class="box-body">
                    <div class="grid lg:grid-cols-2 gap-6">
                        <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">XPCARD TOKEN</label>
                            <input type="text" name="xpcard" class="my-auto ti-form-input" placeholder="" value="{{$settings->value('xpcard')}}">
                        </div>
                        <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">Roodcard TOKEN</label>
                            <input type="text" name="roodcard" class="my-auto ti-form-input" placeholder="" value="{{$settings->value('roodcard')}}">
                        </div>
                        <h4 class="col-span-2 font-semibold">Sms Activate</h4>
                        <div class="grid lg:grid-cols-2 gap-6">
                          <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">الرابط</label>
                            <input type="text" name="sms_act_url" class="my-auto ti-form-input" placeholder="https://example.org" value="{{$settings->value('sms_act_url')}}">
                          </div>
                          <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">TOKEN</label>
                            <input type="text" name="sms_act_token" class="my-auto ti-form-input" placeholder="xxxxxxxxxxxxxxxxxxxxx" value="{{$settings->value('sms_act_token')}}">
                          </div>
                        </div>
                        <h4 class="col-span-2 font-semibold">smsHub</h4>
                        <div class="grid lg:grid-cols-2 gap-6">
                          <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">الرابط</label>
                            <input type="text" name="sms_hub_url" class="my-auto ti-form-input" placeholder="https://example.org" value="{{$settings->value('sms_hub_url')}}">
                          </div>
                          <div class="space-y-2 ">
                            <label class="ti-form-label mb-0">TOKEN</label>
                            <input type="text" name="sms_hub_token" class="my-auto ti-form-input" placeholder="xxxxxxxxxxxxxxxxxxxxx" value="{{$settings->value('sms_hub_token')}}">
                          </div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div id="profile-settings-5" class="hidden" role="tabpanel" aria-labelledby="profile-settings-item-5">
                <div class="box border-0 shadow-none mb-0">
                  <div class="box-header">
                    <h5 class="box-title leading-none flex"><i class="ri ri-shield-user-line ltr:mr-2 rtl:ml-2"></i>ترتيب الشركات</h5>
                  </div>
                  <div class="box-body">
                    <div class="grid lg:grid-cols-2 gap-6">
                        <div class="drag_company">
                          @if (count($company) > 0)
                              @foreach ($company as $comp)
                                  <div data-id="{{$comp->id}}" class="flex bg-gray-200 dark:bg-gray-900 shadow-md rounded-sm p-3 text-md mb-2 item_drag_company">
                                    <i class="ri-menu-line ml-2"></i>
                                    <span>{{$comp->name}}</span>
                                  </div>
                              @endforeach
                          @endif
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="box-footer text-end space-x-3 rtl:space-x-reverse">
              <button type="submit" name="" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri ri-refresh-line"></i> تحديت البيانات </button>
            </div>
          </div>
        </div>
    </div>
</form>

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
<script>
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
                type: 'local',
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
                type: 'local',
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
                type: 'local',
                 },
            }],
          @endif
          
          fileValidateTypeDetectType: (source, type) =>
              new Promise((resolve, reject) => {
                  resolve(type);
              }),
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