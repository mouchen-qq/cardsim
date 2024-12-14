<!-- End::row-1 -->
<div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <form class="ti-validation" id="submit_resend_api" action="{{route('admin.orders_resend_to_api')}}" method="POST">
        @csrf
        <div class="ti-modal-content">
          <div class="ti-modal-header">
            <h3 class="ti-modal-title">
              إعادة ارسال الطلب (API)
            </h3>
            <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
              <span class="sr-only">Close</span>
              <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
              </svg>
            </button>
          </div> 
          <div class="ti-modal-body relative" style="overflow-y: visible !important;">
            <div class="absolute bg-white top-0 left-0 right-0 bottom-0 hidden loader_submit" > <div class="ti-spinner w-8 h-8 text-primary" style="position: absolute; top: 33%; left: 50%; transform: translate(-50%, -50%);" aria-label="loading"> <span class="sr-only">Loading...</span> </div> </div>
            <div class="text-danger mb-2 flex items-center gap-1">
              <i class="ri-information-line"></i>
              <span>هام : يرجى تحديت الصفحة عند تعديل المنتج</span>
            </div>
           
            @if ($order->order_type == 'mergeProduct')
              <div class="space-y-2 mb-2">
                <label class="ti-form-label mb-0">إختر الطلب المدمج <span class="text-danger">*</span></label>
                <select class="ti-form-select get_providers_resend" name="provider_resend_merge_id">
                  <option value="" data-providers="[]">إختر</option>
                  @if ($order->mergeorders->where('status','!=','completed')->count() > 0)
                    @foreach ($order->mergeorders->where('status','!=','completed') as $mergItem)
                      @if ($mergItem->product->type == 'apis')
                        <option value="{{$mergItem->id}}" data-providers="{{json_encode($mergItem->product->productApi()->where('status','on')->select(['id', 'provider_name','default'])->get()) ?? []}}">{{$mergItem->id . ' - ' . $mergItem->product->name}}</option>
                       @endif
                      
                    @endforeach
                  @endif
                </select>
              </div>
              <div class="space-y-2">
                <label class="ti-form-label mb-0">إختر المزود <span class="text-danger">*</span></label>
                <select class="ti-form-select provider_resend_api" name="provider_resend_api">
                   
                </select>
              </div>
            @else
            <div class="space-y-2">
              
              <label class="ti-form-label mb-0">إختر المزود <span class="text-danger">*</span></label>
              @php
                  $product_apis = $order->product->productApi->where('status','on');
                  $productId = $order->product->id;
              @endphp
              
              @if ($product_apis->count() > 0)
              <select class="ti-form-select provider_resend_api" name="provider_resend_api">
                  @foreach ($product_apis as $productApi)
                    <option value="{{$productApi->provider_name}}" title="{{$productApi->provider_product_name}}">{{$productApi->provider_name . ($productApi->default == 'on' ? '- الّإفتراضي' : '')}}</option>
                  @endforeach
              </select>
              @else
                    <p class="text-center">لايوجد مزود خدمة مفعل على هدا المنتج - <a href="{{route('admin.products.edit',$productId)}}" class="text-primary">عرض المنتج</a></p>
              @endif
            </div>
            @endif
            <input type="hidden" name="order" value="{{$order->id}}">
            <div class="text-left mt-5">
              <button type="submit" class="ti-btn m-0 ti-btn-soft-primary"><i class="ri-send-plane-line"></i> إرسال طلب </button>
            </div>
            
          </div>
        </div>
      </form>
    </div>
  </div>
  @push('js')
      <script>
         $('html').on('submit','#submit_resend_api', function(e) {
    e.preventDefault();
    var _this = $(this);
    _this.find('.loader_submit').removeClass('hidden');
    var link = $("#submit_resend_api").attr('action');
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
          _this.find('.loader_submit').addClass('hidden');
          if (response.msg == 'auth-code-required' || response.msg == 'auth-code-invalid') {
                    auth_check_required()
          }else if (response.msg == 'success') {
            Swal.fire(
              response.message,
              '',
              response.msg,
            ).then((result) => {
              window.location.href = "{{route('admin.order_details',$order->id)}}";
            });
          }else{
            Swal.fire(
            response.message,
            '',
            response.msg,
            );
          }
          
        },
        error: function(response) {
          $(this).find('.loader_submit').addClass('hidden');
            
        }
    });
  });
      </script>
  @endpush