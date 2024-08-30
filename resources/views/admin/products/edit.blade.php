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
</style>
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل منتج : {{$product->name}}</h5>
            </div>
            <div class="box-body pt-0">
              <form class="ti-validation" id="addForm" action="{{route('admin.products.update',$product->id)}}" method="POST" enctype="multipart/form-data">  
                @csrf  
                @method('PUT')
                 
               
                <div class="">
                  <div class="border-b-2 border-gray-200 dark:border-white/10">
                    <nav class="-mb-0.5  space-x-6 ">
                      <!-- fixing css margin--><a href=""></a><!-- fixing css margin-->
                        <a
                            class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary active"
                            href="javascript:void(0);"
                            id="underline-item-1"
                            data-hs-tab="#underline-1"
                            aria-controls="underline-1"
                        >
                           إعدادات المنتج
                        </a>
                        <a
                            class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                            href="javascript:void(0);"
                            id="underline-item-2"
                            data-hs-tab="#underline-2"
                            aria-controls="underline-2"
                        >
                           الأسعار الخاصة
                        </a>
                        <a
                            class="hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                            href="javascript:void(0);"
                            id="underline-item-3"
                            data-hs-tab="#underline-3"
                            aria-controls="underline-3"
                        >
                            المستويات
                        </a>
                        <a
                            class="load_api_products hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary"
                            href="javascript:void(0);"
                            id="underline-item-5"
                            data-hs-tab="#underline-5"
                            aria-controls="underline-5"
                        >
                            API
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
                              <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                              
                              <div class="space-y-2 mb-5">
                                <input type="checkbox" value="active" name="visibility" id="hs-basic-usage4" @checked($product->visibility == 'active') class="ti-switch  ">
                                <label for="hs-basic-usage4" class="font-semibold" >متوفر</label>
                              </div> 
                              <div class="space-y-2 mb-5">
                                <input type="checkbox" value="active" name="status" id="hs-basic-usage4" @checked($product->status == 'active') class="ti-switch  ">
                                <label for="hs-basic-usage4" class="font-semibold" >عرض/إخفاء</label>
                              </div> 
                              
                            </div>
                            <div class="col-span-2 grid md:grid-cols-2 gap-4">
                              <div class="space-y-2 mb-5">
                                  <label class="ti-form-label mb-0">إسم المنتج </label>
                                  <input type="text" name="name" value="{{$product->name}}" class="my-auto ti-form-input " placeholder="إسم المنتج"  >
                              </div>
                              <div class="space-y-2 mb-5">
                                <label class="ti-form-label mb-0">الشركة </label>
                                <select name="company_id" class="ti-form-select company_select" id="choose_company">
                                  <option value="">إختر الشركة ...</option>
                                    @if (!empty($companies))
                                        @foreach ($companies as $company)
                                            <option @selected($product->company_id == $company->id) data-type="{{$company->type}}" value="{{$company->id}}">{{$company->name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                              </div>
                            </div>
                             
                              <div class="col-span-2 grid md:grid-cols-3 gap-5">
                                <div class="space-y-2 mb-5">
                                  <label class="ti-form-label mb-0">تكلفة المنتج </label>
                                  <input type="text" value="{{rtrim(rtrim(sprintf('%.8F', $product->cost_price), '0'), ".")}}" class="my-auto ti-form-input cost_price" name="cost_price">
                                </div>
                                <div class="space-y-2 mb-5">
                                  <label class="ti-form-label mb-0">نسبة الربح %</label>
                                  <input type="text" value="{{$product->profit_rate}}" class="my-auto ti-form-input profit_rate" name="profit_rate">
                                </div>
                                <div class="space-y-2 mb-5">
                                  <label class="ti-form-label mb-0">سعر البيع </label>
                                  <input type="text" value="{{rtrim(rtrim(sprintf('%.8F', $product->sale_price), '0'), ".")}}" class="my-auto ti-form-input sale_price" name="sale_price">
                                </div>
                              </div>
                          </div>
                        </div>
                    </div>
                    <div id="underline-2" class="hidden" role="tabpanel" aria-labelledby="underline-item-2">
                      <div class="grid md:grid-cols-2 gap-4">
                        <div class="col-span-1">
                          <div class="flex justify-between items-center  mb-5">
                            <h3 class="font-medium text-lg ">الأسعار الخاصة</h3>
                            <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal" class="ti-btn ti-btn-info " id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة</a>
                          </div>
                          <table class="w-full custom_prices">
                            @if (count($userprices) > 0)
                                @foreach ($userprices as $userprice)
                                  <tr> 
                                    <td>{{$userprice->user->name ?? '-'}}
                                      <input type="text" value="{{$userprice->user_id}}" name="custom_user[]" class="hidden"> 
                                    </td> 
                                    <td>{{rtrim(rtrim(sprintf('%.8F', $userprice->price), '0'), ".")}}
                                      <input type="text" value="{{$userprice->price}}" name="custom_price[]" class="hidden"> 
                                    </td> 
                                    <td class="text-left">
                                      <button type="button" class="remove_custom_price w-8 h-8 font-bold text-lg ti-btn rounded-full bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                                    </td> 
                                  </tr>
                                @endforeach
                            @endif
                          </table>
                        </div>
                      </div>
                      
                    </div>
                    <div id="underline-3" class="hidden" role="tabpanel" aria-labelledby="underline-item-3">
                      <div class="grid md:grid-cols-2 gap-4">
                       <div>
                        @foreach ($levels as $level)
                            @php
                            $relate = App\Models\ProductLevels::where('product_id', '=', $product->id)
                                ->where('level_id', '=', $level->id)
                                ->first();
                            if ($relate) {
                                $mem = $relate->level_price;
                            } else {
                                $mem = '';
                            }
                            @endphp
                        <div class="space-y-2 mb-5">
                            <label class="ti-form-label mb-0">{{ $level->name }} </label>
                            <input type="text" name="levels[{{$level->id}}]" value="{{$mem}}" class="my-auto ti-form-input ">
                        </div>
                        
                    @endforeach
                       </div>
                      </div>
                    </div>
                    <div id="underline-5" class="hidden" role="tabpanel" aria-labelledby="underline-item-5">
                      
                      <div class="grid lg:grid-cols-4 md:grid-cols-3 gap-4">
                        <div class="col-span-1">
                          <div class=" select_api" {{$product->company->type == 'apis' || $product->company->type == 'numbers' ? '' : 'style=display:none'}}>
                            <div class="space-y-2 mb-5">
                              <label class="ti-form-label mb-0">إختر مزود الخدمة <div class="lds-ellipsis" style="display: none !important;"><div></div><div></div><div></div><div></div></div></label>
                              <select name="selected_api" class="ti-form-select selected_api" >
                                <option value="">إختر ...</option>
                              @if (count($customApis) > 0 ) 
                                  @foreach ($customApis as $customApi)
                                    <option @selected($product->selected_api == $customApi->name) value="{{$customApi->name}}">{{$customApi->name}}</option>
                                  @endforeach
                              @endif
                              @if (count($a2zproviders) > 0 )
                                  @foreach ($a2zproviders as $provider)
                                    <option @selected($product->selected_api == $provider->name && $product->company->type == 'apis') value="{{$provider->name}}">{{$provider->name}}</option>
                                  @endforeach
                              @endif
                                @if (count($smmproviders) > 0 )
                                  @foreach ($smmproviders as $provider)
                                    <option @selected($product->selected_api == $provider->name && $product->company->type == 'apis') value="{{$provider->name}}">{{$provider->name}}</option>
                                  @endforeach
                              @endif
                              </select>
                            </div>
                            <div class="space-y-2 mb-5 api_productsid opacity-0 {{$product->company->type == 'apis' || $product->company->type == 'numbers' ? 'opacity-100' : ''}} duration-300 load_api_data">
                            
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div id="underline-4" class="hidden" role="tabpanel" aria-labelledby="underline-item-4">
                      
                      <div class="grid md:grid-cols-2 gap-4">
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
                          <div class="col-span-2 grid md:grid-cols-2 gap-5 select_city"  style="{{$product->cities_visibility == 'all' ? 'display: none' : '' }}">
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
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            
               
                 
                <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >  تعديل</button>    
                </form>
            </div>
        </div>
    </div>
</div>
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
            <select class="ti-form-select custom_user" id="choose_dist" >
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
            <input type="number" class="custom_price my-auto ti-form-input " name="amount" step="0.01" min="0" value="0"  >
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
@endsection
@push('js')

<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    const multipleCancelButton = new Choices(
    '#choices-multiple-remove-button',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  );  
    $('#choices-single-default').select2();
    $('.choices-apis').select2();
    $('.choices-apis1').select2();
  $('#choose_company').select2();
  (function () {
    "use strict";

 $('#choose_dist').select2();
 
    $("html").on('change','.cities_visibility', function() {
        var type = $('option:selected', this).val();
        console.log(type);
          if (type != 'all') {
            $('.select_city').slideDown();
          }else{
            $('.select_city').slideUp();
          }
      });
    $('html').on('click','.addNewNote',function(){
      $('.error_data').text('');
      var custom_user = $('.custom_user').val();
      var custom_user_text = $('.custom_user option:selected').text();
      var custom_price = $('.custom_price').val();
      if (custom_user == '') {
        $('.error_data').text('يرجى إختيار المستخدم');
      }else if(custom_price <= 0 ){
        $('.error_data').text('يرجى إختيار قيمة اعلى من 0');
      }else{
        $('.custom_prices').append('<tr> <td>'+custom_user_text+' <input type="text" value="'+custom_user+'" name="custom_user[]" class="hidden"> </td> <td>'+custom_price+' <input type="text" value="'+custom_price+'" name="custom_price[]" class="hidden"> </td> <td class="text-left"><button type="button" class="remove_custom_price w-8 h-8 font-bold text-lg ti-btn rounded-full bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button></td> </tr>')
        $('.custom_user').val('');
        $('.custom_price').val(0);
        $('.close_this_modal').click();
      }
      
    }); 
    $("html").on('click','.remove_custom_price',function(){
      $(this).closest('tr').remove();
    });
    //check if company has apis type

    function CalcSalePrice(){
      var profit_rate = parseFloat($('.profit_rate').val()),
            cost_price = parseFloat($('.cost_price').val());
        if (cost_price > 0 && profit_rate > 0) {
          var sale_price = cost_price + ((cost_price * profit_rate) / 100);
          $('.sale_price').val(parseFloat(sale_price.toFixed(8)));
        }
    }
    $("html").on('change','.company_select', function() {
        var type = $('option:selected', this).data('type');
        $('.select_api').slideUp();
          if (type == 'apis') {
            $('.select_api').slideDown();
          }else if(type == 'numbers'){
            $('.select_api').slideDown();
          }
          
        $('.load_api_data').html('');
        $('.selected_api').val('');
      });
      $("html").on('change keyup','.profit_rate,.cost_price', function() {
        CalcSalePrice();
      });
     let currentAjaxRequest = null;
      //GET API PRODUCTS
      function getApiProduct(){
        if (currentAjaxRequest) {
            currentAjaxRequest.abort();
        }
        $('.lds-ellipsis').fadeIn();
        var this_value = $('.selected_api').val();
        var selected = $('.selected_api').val();
        var product = '{{$product->id}}'
        currentAjaxRequest = $.ajax({
            url: "{{route('admin.get_api_products')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            timeout: 60000,//60 second timeout
            data:{
            "_token": "{{ csrf_token() }}",
            value:this_value,
            product:product,
            },
            success: function(response) {
              
              $('.lds-ellipsis').fadeOut();
              if (response != '') {
                $('.api_productsid').addClass('opacity-100');
                $('.load_api_data').html(response);
                $('.choices-apis').select2();
                $('.choices-apis1').select2();
              }else{
                $('.api_productsid').removeClass('opacity-100');
              }
              
            },
            error: function(jqXHR, textStatus, errorThrown) {
              $('.lds-ellipsis').fadeOut();
              $('.load_api_data').html('خطأ فالإتصال');
            },
            complete: function() {
                currentAjaxRequest = null;
            }
        });
      }
      $('html').on('click','.load_api_products',function(){
        $(this).removeClass('load_api_products');
        getApiProduct();
      });
      $("html").on('change','.selected_api ', function(e) {
          e.preventDefault();
          getApiProduct();
      });
      $('html').on('change','#choices-apis', function() {
         var data = $('option:selected', this).attr('data-price');
        $('.cost_price').val(parseFloat(data));
        CalcSalePrice();
      });

      $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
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
                  
                  $('input, select, .select2-selection').removeClass('!border-danger');
                  $('.errorspan').remove();
                  if (response.msg == 'warning') {
                    $("#saveBtn").html('تعديل').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                        if (index == 'company_id') {
                          $('.select2-selection').addClass('!border-danger');
                          $('.select2-selection').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                        }
                    });

                  }else{
                    setTimeout(function() { 
                      $("#saveBtn").html('تعديل').removeAttr('disabled');
                        Swal.fire({
                        icon: 'success',
                        title: 'تم تعديل المنتج بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.products.index')}}';
                      })
                    }, 2000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('إنشاء').removeAttr('disabled');
              }
          });
      });

    



  })();
  </script>
@endpush