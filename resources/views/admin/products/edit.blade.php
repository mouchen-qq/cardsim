@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endpush
@section('content')
<style>
    .select2{
    width: 100% !important;
  }
  .for_qty_xwith {
    width: 110px !important;
}
.custom_api_rows input[type="number"],
.custom_api_rows input[type="text"] {
    min-width: 140px;
}
</style> 
<form class="ti-validation" id="addForm" action="{{route('admin.products.update',$product->id)}}" method="POST" enctype="multipart/form-data">  
  @csrf 
  @method('PUT') 
<div class="py-3 flex items-center justify-between">
  <div class="flex items-center gap-1">
    <a href="{{route('admin.products.index')}}" class="ti-btn ti-btn-dark hover:bg-gray-500"><i class="ri-arrow-right-line"></i></a>
    <h5 class="box-title">تعديل منتج : <span class="">{{$product->name}}</span></h5>
  </div>
  <div class="flex ga-1">
    @if ($product->type == 'cards')
    <a href="{{route('admin.productsdata.show',$product->id)}}" class="ti-btn ti-btn-success"><i class="ri-upload-cloud-2-line"></i> بيانات</a>
    @endif
    <button type="submit" id="saveBtn" class="ti-btn ti-btn-dark hover:bg-gray-500" > تعديل</button>
  </div>
</div>
<div class="grid grid-cols-12 md:gap-6 mb-10">
    <div class="md:col-span-9 col-span-12">
      <div class="box"> 
        <div class="box-body p-4 pt-0">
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
                      معلومات المنتج
                  </a>
                  <a
                  class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                  href="javascript:void(0);"
                  id="underline-item-2"
                  data-hs-tab="#underline-2"
                  aria-controls="underline-2"
                  >
                      إعدادات متقدمة
                  </a>
                  
                  <a
                  style="display: {{$product->type == 'apis' ? '' : 'none'}}"
                  class=" apis_section hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                  href="javascript:void(0);"
                  id="underline-item-3"
                  data-hs-tab="#underline-3"
                  aria-controls="underline-3"
                  >
                    API 
                  </a>
                  <a
                  style="display: {{$product->type == 'numbers' ? '' : 'none'}}"
                  class="numbers_section hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                  href="javascript:void(0);"
                  id="underline-item-4"
                  data-hs-tab="#underline-4"
                  aria-controls="underline-4"
                  >
                    أرقام 
                  </a>
              </nav>
            </div>
            <div class="mt-3">
              <div id="underline-1" role="tabpanel" aria-labelledby="underline-item-1">
                <div class="grid xl:grid-cols-2 gap-4">
                  <div class="space-y-2 ">
                    <label class="ti-form-label mb-0">إسم المنتج <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{$product->name}}" class="my-auto ti-form-input " placeholder="إسم المنتج"  >
                  </div>
                  <div class="space-y-2 ">
                    <label class="ti-form-label mb-0">الشركة <span class="text-red-500">*</span></label>
                    <select name="company_id" class="ti-form-select company_select" id="choose_comany">
                      <option value="">إختر الشركة ...</option>
                        @if (!empty($companies))
                            @foreach ($companies as $company)
                                <option @selected($product->company_id == $company->id) value="{{$company->id}}">{{$company->name}}</option>
                            @endforeach
                        @endif
                    </select>
                  </div>
                  <div class="space-y-2">
                    <label class="ti-form-label mb-0">الفئة <span class="text-danger">*</span></label>
                    <select class="ti-form-select product__type" name="type">
                        <option @selected($product->type == 'manually') value="manually">تعامل يدوي</option>
                        <option @selected($product->type == 'apis') value="apis">API</option>
                        <option @selected($product->type == 'numbers') value="numbers">أرقام</option>
                        <option @selected($product->type == 'cards') value="cards">قسائم</option>
                    </select>
                  </div>
                </div>
              </div>
              <div id="underline-2" class="hidden" role="tabpanel" aria-labelledby="underline-item-2">
                <div class="grid xl:grid-cols-2 gap-4">
                  <div class="col-span-2">
                    <div class="col-span-2 grid md:grid-cols-2 gap-5">
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">العرض حسب المناطق </label>
                        <select name="cities_visibility" class="ti-form-select cities_visibility" >
                          <option  @selected($product->cities_visibility == 'all') value="all">المنتج متاح لجميع المناطق</option>
                          <option  @selected($product->cities_visibility == 'only_for') value="only_for">المنتج متاح للمناطق المحددة</option>
                          <option  @selected($product->cities_visibility == 'all_except') value="all_except">المنتج غير متاح للمناطق المحددة</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-span-2 grid md:grid-cols-2 gap-5  select_city"  style="{{$product->cities_visibility == 'all' ? 'display: none' : '' }}">
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">إختيار المناطق </label>
                        <select  class="ti-form-select selected_cities" name="selected_cities[]" data-trigger id="choices-multiple-remove-button" multiple>
                          @if (count($cities) > 0)
                              @foreach ($cities as $city)
                                  <option @selected(!empty($product->selected_cities) && in_array($city->id,$product->selected_cities)) value="{{$city->id}}">{{$city->name}}</option>
                              @endforeach
                          @endif
                        </select>
                      </div>
                    </div>
                    {{-- <div class="col-span-2 grid md:grid-cols-2 gap-5">
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">العرض حسب المستخدمين </label>
                        <select name="users_visibility" class="ti-form-select users_visibility" >
                          <option value="all">المنتج متاح لجميع المستخدمين</option>
                          <option value="only_for">المنتج متاح للمستخدمين المحددة</option>
                          <option value="all_except">المنتج غير متاح للمستخدمين المحددة</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-span-2 grid md:grid-cols-2 gap-5 select_users"  style="display: none">
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">إختيار المستخدمين </label>
                        <select  class="ti-form-select selected_users" name="selected_users[]" data-trigger id="choices-multiple-users" multiple>
                          @if (count($users) > 0)
                              @foreach ($users as $user)
                                  <option value="{{$user->id}}">{{$user->name}}</option>
                              @endforeach
                          @endif
                        </select>
                      </div>
                    </div> --}}
                  </div>
                </div> 
              </div>
              <div id="underline-3" class="hidden" role="tabpanel" aria-labelledby="underline-item-3">
                <div class="flex justify-between items-center mb-3">
                  <h4 class="text-sm font-semibold">لوحة API</h4>
                  <div class="flex items-center">
                    <button type="button" class="sync_api_refresh_all ti-btn rounded-md bg-pink-500 text-white text-lg w-9 h-9" title="تحديت الأسعار"><i class="ri-restart-line"></i></button>
                    <button type="button" data-hs-overlay="#hs-modal-api-panel-price" style="border-radius: 6px" class="text-lg w-9 h-9 ml-1 bg-gray-500 text-white hover:bg-gray-600 focus:ring-gray-500 dark:focus:ring-offset-white/10">
                      <i class="ri-settings-2-line"></i>
                    </button>
                    <a href="javascript:void(0)" data-hs-overlay="#modal-get-api-products" class="ti-btn ti-btn-info " id="reactivity-add"><i class="ri-add-line"></i> مزود خدمة جديد</a>
                    <!-- API REFRESH PRICES AND STATUS -->
                    
                    @includeIf('admin.products.template.api_sync_modal', ['product' => $product])
                  </div>
                </div>
                <div class="overflow-x-auto pb-5">
                  <table class="ti-custom-table ti-custom-table-head ">
                    <thead class="bg-gray-100 dark:bg-black/20">
                        <tr>
                            <th class="dark:text-white/70">الإفتراضي</th>
                            <th class="dark:text-white/70">تفعيل</th>
                            <th class="dark:text-white/70">مزود الخدمة</th>
                            <th class="dark:text-white/70">اسم المنتج</th>
                            <th class="dark:text-white/70"><input type="number" class="my-auto ti-form-input p-2 text-sm for_qty_xwith panel_api_for_quantity_all" value="1" /></th>
                            <th class="dark:text-white/70">السعر</th>
                            <th class="dark:text-white/70">متوفر</th>
                            <th class="dark:text-white/70">الرد</th>
                            <th class="dark:text-white/70">الرفض</th>
                            <th class="dark:text-white/70">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="custom_api_rows">
                      @if ($product->productApi->count() > 0)
                          @foreach ($product->productApi as $productApi)
                            <tr>
                              <td>
                                <input type="hidden" class="update_this_api_radio_value" name="panel_api_default[]" value="{{$productApi->default}}">
                                <input type="radio"  name="panel_api_default_draft" class="ti-form-radio update_this_api_radio" id="radio-1" {{$productApi->default == 'on' ? 'checked' : ''}}></td>
                              <td>
                                <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_status[]" value="{{$productApi->status}}">
                                <input type="checkbox" name="panel_api_status_draft" id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" {{$productApi->status == 'on' ? 'checked' : ''}}>
                              </td>
                              <td>
                                <input type="text" readonly class="ti-form-input border-none p-0 text-sm" value="{{$productApi->provider_name}}" name="panel_api_provider[]" />
                              </td>
                              <td title="product api ID : {{$productApi->provider_product_id}}">
                                <input type="text" readonly class="ti-form-input border-none p-0 text-sm"  value="{{$productApi->provider_product_name}}" name="panel_api_product_name[]"  />
                                <input type="hidden" value="{{$productApi->provider_product_id}}" name="panel_api_product_id[]"  />
                              </td>
                              <td>
                                <input type="number" name="panel_api_for_quantity[]" class="my-auto ti-form-input p-2 text-sm for_qty_xwith panel_api_for_quantity" value="{{$productApi->panel_api_for_quantity}}" />
                              </td>
                              <td>
                                <input type="text" readonly class="ti-form-input border-none p-0 text-sm panel_api_price panel_api_price_show" value="{{$productApi->price * $productApi->panel_api_for_quantity}}"  />
                                <input type="hidden" readonly class="border-none p-0 text-sm panel_api_price panel_api_price_def" value="{{$productApi->price}}" name="panel_api_price[]"  />
                              </td>
                              <td><input type="hidden" value="{{$productApi->available}}" class="panel_api_available" name="panel_api_available[]"/> <span class="w-4 h-4 bg-{{$productApi->available ? 'success' : 'danger'}} panel_api_available_bg rounded-full block"></span></td>
                              <td>
                                <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_reponde[]" value="{{$productApi->reponde}}">
                                <input type="checkbox" name="panel_api_reponde_draft" id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" {{$productApi->reponde == 'on' ? 'checked' : ''}}></td>
                              <td>
                                <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_reject[]" value="{{$productApi->reject}}">
                                <input type="checkbox" name="panel_api_reject_draft" id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" {{$productApi->reject == 'on' ? 'checked' : ''}}></td>
                              <td class="flex items-center gap-1">
                                <button type="button" data-provider="{{$productApi->provider_name}}" data-product-id="{{$productApi->provider_product_id}}" class="sync_api_refresh ti-btn rounded-md bg-pink-500 text-white w-7 h-7"><i class="ri-restart-line"></i></button>
                                <button type="button" class="remove_custom_api w-7 h-7 font-bold text-lg ti-btn rounded-md bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                              </td>
                            </tr>
                          @endforeach
                      @endif
                      
                    </tbody>
                  </table>
                </div>
            </div>
              <div id="underline-4" class="hidden" role="tabpanel" aria-labelledby="underline-item-4">
                @php
                $numberProviders = App\Models\ApiProvider::where('type','SmsProviders')->get();
                @endphp
                @if (count($numberProviders) > 0 ) 
                  <div class="mb-3">
                    <div class="items-center">
                      <div class="md:grid grid-cols-2">
                        <div>
                          <div class=" hide-edit-number-api mt-3">
                            <div class="space-y-2 mb-5">
                              <label class="ti-form-label mb-0">إختر مزود الخدمة </label>
                              <select name="selected_api" class="ti-form-select selected_api" >
                                <option value="">إختر ...</option>
                                @foreach ($numberProviders as $numberProvider)
                                  <option @selected($product->selected_api == $numberProvider->name) value="{{$numberProvider->name}}">{{$numberProvider->name}}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="md:grid grid-cols-2 gap-3">
                              <div class="space-y-2 mb-5 ">
                                <label class="ti-form-label mb-0">إختر الخدمة </label>
                                <select name="api_number_service" class="ti-form-select select2">
                                  <option value="">إختر ...</option>
                                  @foreach (config('smsservices')['services'] as $key => $value)
                                      <option @selected($product->api_number_service == $value) value="{{ $value }}">{{ $key }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="space-y-2 mb-5 load_number_data">
                                @if (!empty($product->api_number_country_name))
                                  <div class="flex justify-center items-center">
                                    <div>
                                      <span class="font-bold block">الدولة : {{$product->api_number_country_name}}</span>
                                      <a href="#" class="text-primary flex items-center gap-1 font-bold show_api_number_details">
                                        <svg class="w-4 h-4" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"></path>
                                        </svg>
                                        <span>تعديل</span>  
                                      </a>
                                    </div>
                                  </div>
                                @else
                                <label class="ti-form-label mb-0">إختر الدولة </label>
                                <select name="api_number_country" class="ti-form-select select2 api_number_country">
                                  <option value="">إختر ...</option>
                                  
                                </select>
                                @endif
                                  
                              </div>
                              <input type="text" name="api_number_country_name" class="api_number_country_name hidden" value="{{$product->api_number_country_name}}">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                @else
                <p>يرجى إضافة مزود خدمة أرقام اولا</p>
                @endif
              </div>
            </div>
        </div>
      </div>
    
      <div class="box"><!-- start box parent products -->
        <div class="hs-accordion-group">
          <div class="hs-accordion bg-white border -mt-px first:rounded-t-sm last:rounded-b-sm dark:bg-bgdark dark:border-white/10" id="hs-basic-with-arrow-heading-2">
                <button
                  class="hs-accordion-toggle hs-accordion-active:text-primary justify-between group p-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 transition hover:text-gray-500 dark:hs-accordion-active:text-primary dark:text-gray-200 dark:hover:text-white/80"
                  aria-controls="hs-basic-with-arrow-collapse-2"
                  type="button"
                >
                <span>الأسعار الخاصة للمستخدمين</span>
                <div class="text-lg">
                  <i class="ri-arrow-down-s-line hs-accordion-active:hidden hs-accordion-active:text-primary"></i>
                  <i class="ri-arrow-up-s-line hs-accordion-active:block hidden "></i>
                </div>
              </button>
              <div id="hs-basic-with-arrow-collapse-2" style="height: 0px;" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300" aria-labelledby="hs-basic-with-arrow-heading-1">
                  <div class="p-3">
                    <div class="flex justify-between items-center  mb-5">
                      <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal" class="ti-btn ti-btn-info " id="reactivity-add"><i class="ri-add-line"></i> إضافة سعر لمستخدم</a>
                    </div>
                    <table class="ti-custom-table ti-custom-table-head ">
                      <thead class="bg-gray-100 dark:bg-black/20">
                          <tr>
                              <th class="dark:text-white/70">المستخدم</th>
                              <th class="dark:text-white/70">السعر الجديد</th>
                              <th class="dark:text-white/70">حدف</th>
                          </tr>
                      </thead>
                      <tbody class="custom_prices">
                        @if (count($product->userprice) > 0)
                              @foreach ($product->userprice as $userprice)
                            <tr> 
                              <td>{{$userprice->user->name}}
                                <input type="text" value="{{$userprice->user_id}}" name="custom_user[]" class="hidden"> 
                              </td> 
                              <td>{{$userprice->price}}
                                <input type="text" value="{{$userprice->price}}" name="custom_price[]" class="hidden"> 
                              </td> 
                              <td class="text-left">
                                <button type="button" class="remove_custom_price w-8 h-8 font-bold text-lg ti-btn rounded-full bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                              </td> 
                            </tr>
                          @endforeach
                        @endif
                      </tbody>
                  </table>
                  </div>
              </div>
          </div>
      
        </div>
      </div><!-- end box custom prices -->
      <div class="box"><!-- start box levels -->
        <div class="hs-accordion-group">
          <div class="hs-accordion bg-white border -mt-px first:rounded-t-sm last:rounded-b-sm dark:bg-bgdark dark:border-white/10" id="hs-basic-with-arrow-heading-1">
              <button
                  class="hs-accordion-toggle hs-accordion-active:text-primary justify-between group p-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 transition hover:text-gray-500 dark:hs-accordion-active:text-primary dark:text-gray-200 dark:hover:text-white/80"
                  aria-controls="hs-basic-with-arrow-collapse-1"
                  type="button"
                >
                <span>المستويات</span>
                <div class="text-lg">
                  <i class="ri-arrow-down-s-line hs-accordion-active:hidden hs-accordion-active:text-primary"></i>
                  <i class="ri-arrow-up-s-line hs-accordion-active:block hidden "></i>
                </div>
              </button>
              <div id="hs-basic-with-arrow-collapse-1" style="height: 0px;" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300" aria-labelledby="hs-basic-with-arrow-heading-1">
                  <div class="p-3">
                    <table class="ti-custom-table ti-custom-table-head">
                      <thead class="bg-gray-100 dark:bg-black/20">
                          <tr>
                              <th class="dark:text-white/70">المستوى</th>
                              <th class="dark:text-white/70">النوع</th>
                              <th class="dark:text-white/70">السعر الجديد</th>
                          </tr>
                      </thead>
                      <tbody>
                        @foreach ($levels as $level)
                          @php
                            $relate = App\Models\ProductLevels::where('product_id', '=', $product->id)
                                ->where('level_id', '=', $level->id)
                                ->first();

                                $type = $relate ? $relate->level_type : '';
                                $mem = $relate ? $relate->level_price : '';
                           
                            @endphp
                        <tr>
                          <td class="font-medium">
                            {{ $level->name }}
                          </td>
                          <td>
                            <input type="hidden" value="{{$level->id}}" name="level_id[]">
                            <select class="ti-form-select w-32 p-2" name="level_type[]">
                              <option @selected($type == 'fixed') value="fixed">تابت</option>
                              <option @selected($type == 'ratio') value="ratio">نسبة</option>
                            </select>
                          </td>
                          <td>
                            <input type="text" value="{{$mem}}" autocomplete="off" placeholder="تركها فاضي ياخد السعر الاصلي للمستوى" name="level_value[]" class="my-auto ti-form-input py-2 px-3">     
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                  </table>
                  </div>
              </div>
          </div>
        </div>
      </div><!-- end box levels -->
    </div>
    <div class="md:col-span-3 col-span-12">
      <div class="box"> 
        <div class="box-header flex justify-between">
          <h5 class="box-title">التسعير</h5>
        </div>
        <div class="box-body p-3"> 
          
          <div class="space-y-2 mb-2">
            <label class="ti-form-label mb-0">تكلفة المنتج <span class="text-red-500">*</span> <input name="cost_price" value="{{$product->cost_price}}" type="text" readonly class="show_for_quantity_price text-xs border-none p-0"></label>
            <div class="flex rounded-sm">
              <input type="text" value="{{$product->cost_price * $product->for_quantity}}" autocomplete="off" id="hs-leading-multiple-add-on" class="cost_price ti-form-input rounded-s-none focus:z-10 p-2" placeholder="0.00" />
              <div class="px-4 inline-flex items-center min-w-fit rounded-s-sm border border-e-0 border-gray-200 bg-gray-50 dark:bg-primary dark:border-white/10"><span class="text-lg text-gray-500 dark:text-white/70 currency__code">$</span></div>
            </div>
          </div>
          <div class="space-y-2 mb-2">
            <label class="ti-form-label mb-0">سعر البيع <span class="text-red-500">*</span> <input name="sale_price" value="{{$product->sale_price}}" type="text" readonly class="show_for_quantity_price text-xs border-none p-0"></label>
            <div class="flex rounded-sm">
              <input type="text" value="{{$product->sale_price * $product->for_quantity}}" autocomplete="off" id="hs-leading-multiple-add-on" class="sale_price ti-form-input rounded-s-none focus:z-10 p-2" placeholder="0.00" />
              <div class="px-4 inline-flex items-center min-w-fit rounded-s-sm border border-e-0 border-gray-200 bg-gray-50 dark:bg-primary dark:border-white/10"><span class="text-lg text-gray-500 dark:text-white/70 currency__code">$</span></div>
            </div>
          </div>
          <div class="grid grid-cols-12 gap-2">
            <div class=" col-span-6 space-y-2 mb-2">
              <label class="ti-form-label mb-0">من أجل كمية <span class="text-red-500">*</span></label>
              <input type="number" name="for_quantity" value="{{$product->for_quantity}}" autocomplete="off" class="for_quantity ti-form-input rounded-s-none focus:z-10 p-2" min="1" />
            </div>
            <div class="col-span-6 space-y-2 mb-2">
                <label class="ti-form-label mb-0 flex gap-1">
                  <span class="">نسبة الربح % </span>
                  <div class="hs-tooltip ti-main-tooltip ">
                    <span class="hs-tooltip-toggle text-primary flex"><i class="ri-information-line"></i></span>
                    <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 bg-gray-900 text-xs font-medium text-white shadow-sm dark:bg-slate-700 hidden" role="tooltip" data-popper-placement="top" style="position: fixed; inset: auto auto 0px 0px; margin: 0px; transform: translate(488px, -353px);">
                     (التكلفة + النسبة = سعر البيع)
                    </span>
                  </div>
                </label>
                <input type="number" value="{{$product->profit_rate}}" step="0.01" class="my-auto ti-form-input profit_rate p-2" name="profit_rate" autocomplete="off">
            </div>
          </div>
        </div>
      </div>
      <div class="box"> 
        <div class="box-header flex justify-between">
          <h5 class="box-title">إعدادات</h5>
        </div>
        <div class="box-body p-3"> 
          <!--- start quanity-->
          <div class="space-y-2 mb-5">
            <input type="hidden" name="visibility" value="inactive" />
            <input type="checkbox"  value="active" @checked($product->visibility == 'active') name="visibility" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5">
            <label for="hs-basic-usage4" class="font-semibold">متوفر</label>
          </div> 
          <div class="space-y-2 mb-5">
            <input type="hidden" name="status" value="inactive" />
            <input type="checkbox"  value="active" @checked($product->status == 'active') name="status" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5">
            <label for="hs-basic-usage4" class="font-semibold">عرض/إخفاء</label>
          </div> 
          <div class="space-y-2">
            <input type="hidden" name="enable_qty" value="off" />
            <input type="checkbox" name="enable_qty" @checked($product->enable_qty == 'on') id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 toggleshow" >
            <label for="hs-basic-usage" class="font-semibold" >الكمية</label>
          </div>
          <div class="space-y-2 mt-3 {{$product->enable_qty != 'on' ? 'hidden' : ''}}">
              <div class="grid grid-cols-2 gap-4">
                  <div>
                      <label class="ti-form-label mb-0">اقل كمية </label>
                      <input type="number" name="minimum"  class="my-auto ti-form-input p-2" value="{{$product->minimum}}" >
                  </div>
                  <div>
                      <label class="ti-form-label mb-0">اقصى كمية </label>
                      <input type="number" name="maximum" class="my-auto ti-form-input  p-2" value="{{$product->maximum}}" >
                  </div>
              </div>
          </div>
          <div class="space-y-2 mt-3">
            <input type="hidden" name="enable_stock" value="inactive"  >
            <input type="checkbox" @checked($product->enable_stock == 'active') name="enable_stock" value="active" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 toggleshow" >
            <label for="hs-basic-usage" class="font-semibold" >المخزون</label>
          </div>
          <div class="space-y-2 mt-3 {{$product->enable_stock != 'active' ? 'hidden' : ''}}">
              <div>
                  <label class="ti-form-label mb-0">القيمة</label>
                  <input type="number" name="stock" class="my-auto ti-form-input p-2" value="{{$product->stock}}">
              </div>
          </div>  
          <!--- end quanity-->
        </div>
      </div>
    </div>
  </div>
</form>
<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <div class="ti-modal-content">
        <div class="ti-modal-header">
          <h3 class="ti-modal-title">
            إضافة سعر لمستخدم
          </h3>
          <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
            <span class="sr-only">Close</span>
            <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
            </svg>
          </button>
        </div> 
        <div class="ti-modal-body" style="overflow-y: visible !important;">
          <span class="error_data text-danger mb-3"></span>  
          <div class="space-y-2 mb-3">
            <label class="ti-form-label mb-0">إختر المستخدم </label>
            <select class="ti-form-select custom_user select2" id="choose_dist" >
              <option value="">إختر</option>
              @if (count($users) > 0)
                  @foreach ($users as $user)
                  <option value="{{$user->id}}">{{$user->name}}</option>  
                  @endforeach
              @endif
            </select>
          </div>
          <div class="space-y-2 mb-5">
            <label class="ti-form-label mb-0">السعر </label>
            <input type="number" class="custom_price my-auto ti-form-input" name="amount" step="0.01" min="0" value="0"  >
          </div>
        </div>
        <div class="ti-modal-footer">
          <button type="button" class="close_this_modal hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
            إلغاء
          </button>
          <button type="button"  class="addNewNote hs-dropdown-toggle ti-btn ti-btn-primary" >
            إضافة
          </button>
        </div>
      </div>
  </div>
</div>

<div id="modal-get-api-products" class="hs-overlay hidden ti-modal">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <div class="ti-modal-content">
        <div class="ti-modal-header">
          <h3 class="ti-modal-title">
            إضافة مزود خدمة جديد
          </h3>
          <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#modal-get-api-products">
            <span class="sr-only">Close</span>
            <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
            </svg>
          </button>
        </div> 
        <div class="ti-modal-body" style="overflow-y: visible !important;">
          <div class="space-y-2 mb-3">
            <label class="ti-form-label mb-0">إختر المزود <span class="text-red-500">*</span></label>
            <select class="ti-form-select select_provider" id="select_provider" >
              <option value="">إختر</option>
              @if (count($apiProviders) > 0)
                  @foreach ($apiProviders as $provider)
                  <option value="{{$provider->id}}">{{$provider->name}}</option>  
                  @endforeach
              @endif
            </select>
          </div>
          <div class="provider_info">
            
          </div>
        </div>
        <div class="ti-modal-footer">
          <button type="button" class="clos_this_new_api_modal hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#modal-get-api-products">
            إلغاء
          </button>
          <button type="button"  class="add_new_api hs-dropdown-toggle ti-btn ti-btn-primary" >
            إضافة
          </button>
        </div>
      </div>
  </div>
</div>

@endsection
@push('js')
  @include('admin.products.template.jscode')
@endpush
