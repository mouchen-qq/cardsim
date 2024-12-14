@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-2">
    <div class="md:col-span-8 col-span-12">
        <div class="box">
            <div class="box-header flex justify-between items-center">
              <div>
                <h5 class="box-title inline-block">تفاصيل الطلب رقم : {{$order->id}}</h5>
                  @if ($order->status == 'processing')
                    <span class="bg-primary p-1 inline-block rounded-sm text-white">قيد الإنتظار</span>
                  @elseif ($order->status == 'pending')    
                    <span class="bg-yellow-400 p-1 inline-block rounded-sm text-white">قيد التنفيذ</span>
                  @elseif ($order->status == 'completed') 
                  <span class="bg-success p-1 inline-block rounded-sm text-white">مكتمل</span>
                  @elseif ($order->status == 'reject')   
                  <span class="bg-danger p-1 inline-block rounded-sm text-white">مرفوض</span>  
                  @elseif ($order->status == 'blacklist')   
                  <span class="bg-dark p-1 inline-block rounded-sm text-white">تم حضره</span>  
                  @endif   
              </div>
              <div>
                @if ($order->status != 'completed')
                  <button data-value="{{$order->id}}" class="confirm_order w-8 h-8 font-bold text-lg ti-btn bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>
                  @endif
                  @if ($order->status != 'reject')
                  <button data-value="{{$order->id}}" class="reject_order w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                  @endif
                  @if ($order->status == 'pending' || $order->status == 'processing' )
                    <button type="button" type="button" data-hs-overlay="#hs-focus-management-modal" class=" h-8  text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10">
                      <i class="ri-links-line"></i> 
                      <span class="text-sm">إعادة تحويل</span>
                    </button>
                  @endif
              </div>
            </div>
            <div class="box-body ">
                <div class="grid grid-cols-6 gap-6">
                    <div class="lg:col-span-6 col-span-6">
                        <h5 class="box-title mb-3">بيانات الطلب</h5>
                        <div class="overflow-auto">
                            <table class="ti-custom-table border-0 whitespace-nowrap" style="border-collapse: inherit;">
                                <tbody>
                                  
                                    <tr class="" >
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">المستخدم</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70"><a class="text-primary" target="_blank" href="{{route('admin.users.edit',$order->user->id)}}" >{{$order->user->name}}</a></td>
                                    </tr>
                                    <tr class="">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">نوع الطلب</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">
                                            @if ($order->product->company->type == 'manually')
                                            <span class="text-gray-400">تعامل يدوي</span>
                                            @elseif ($order->product->company->type == 'apis')
                                            <span class="text-gray-400">API</span>
                                            @elseif ($order->product->company->type == 'numbers')
                                            <span class="text-gray-400">أرقام</span>
                                            @else
                                              <span class="text-gray-400">قسائم</span>
                                            @endif 
                                        </td>
                                    </tr>
                                    <tr class="!border-0">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">المنتج</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70"><a class="text-primary" target="_blank" href="{{route('admin.products.edit',$order->product->id)}}" >{{$order->product->name}}</a></td>
                                    </tr>
                                    <tr class="!border-0">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">الرصيد</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">
                                            <p class="text-green-600">قبل : {{$order->prev_balance}}</p>
                                            <p class="text-danger">بعد : {{$order->new_balance}}</p>
                                        </td>
                                    </tr>
                                    <tr class="!border-0">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">الكمية</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->quantity}}</td>
                                    </tr>
                                    <tr class="!border-0">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">سعر الطلب</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">{{rtrim(rtrim(sprintf('%.8F', $order->total), '0'), ".")}}</td>
                                    </tr>
                                    <tr class="!border-0">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">الربح</td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">{{rtrim(rtrim(sprintf('%.8F', $order->profit), '0'), ".")}}</td>
                                    </tr>
                                    <tr class="">
                                      <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">تاريخ الطلب</td>
                                      <td class="!p-2">:</td>
                                      <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->created_at}}</td>
                                  </tr>
                                  <tr class="">
                                    <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">أخر تعديل بتاريخ</td>
                                    <td class="!p-2">:</td>
                                    <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->updated_at}}</td>
                                  </tr>
                                    @if (!empty($order->custom_field))
                                    <tr class="">
                                      <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">{{$order->product->company->custom_field}}</td>
                                      <td class="!p-2">:</td>
                                      <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->custom_field}}</td>
                                    </tr>
                                    @endif
                                    @if ($order->product->company->type == 'apis' || $order->product->company->type == 'numbers')
                                      @if (!empty($order->api_orderid))
                                          <tr class="">
                                            <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">رقم الطلب (API)</td>
                                            <td class="!p-2">:</td>
                                            <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->api_orderid}}</td>
                                          </tr>
                                        @endif
                                      @if (!empty($order->api_orderdata))
                                        <tr class="">
                                          <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">بيانات الطلب</td>
                                          <td class="!p-2">:</td>
                                          <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->api_orderdata}}</td>
                                        </tr>
                                      @endif
                                      @if (!empty($order->number_smscode) )
                                        <tr class="">
                                          <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">كود sms</td>
                                          <td class="!p-2">:</td>
                                          <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->number_smscode}}</td>
                                        </tr>
                                      @endif
                                    @endif
                                    
                                    @if ($order->status == 'completed' && !empty($order->notes))
                                    <tr class="">
                                      <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">بيانات مضافة للطلب </td>
                                      <td class="!p-2">:</td>
                                      <td class="!p-2 !text-gray-500 dark:!text-white/70">{{$order->notes}}</td>
                                    </tr>
                                  @endif
                                 @if (($order->status == 'reject' || $order->status == 'blacklist') && !empty($order->reject_reason))
                                    <tr class="">
                                      <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">السبب </td>
                                      <td class="!p-2">:</td>
                                      <td class="!p-2 !text-gray-500 dark:!text-white/70">{{($order->reject_reason)}}</td>
                                    </tr>
                                  @endif
                                  @if ($order->product->company->type == 'cards')
                                    @if (!empty($order->result_cards))
                                      <tr class="">
                                        <td class="!p-2 font-medium !text-gray-500 dark:!text-white/70">بطاقات </td>
                                        <td class="!p-2">:</td>
                                        <td class="!p-2 !text-gray-500 dark:!text-white/70">
                                          @foreach ($order->result_cards as $cards)
                                              {{$cards}}<br>
                                          @endforeach
                                        </td>
                                      </tr>
                                    @endif
                                  @endif
                                  
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="md:col-span-4 col-span-12">
      <div class="box">
       <div class="box-header">
         <h5 class="box-title inline-block">بيانات مضافة</h5>
       </div>
       <div class="box-body">
         <div class="overflow-auto pb-3">
           <table class="ti-custom-table ti-custom-table-head pt-3">
             <thead>
               <tr>
                 <th >#</th>
                 <th>القيمة</th>
                 <th>حدف</th>
               </tr>
             </thead>
             <tbody>
               @if (count($order->orderItems) > 0)
                 @foreach ($order->orderItems()->latest()->get() as $orderItem)
                   <tr >
                     <td>{{$orderItem->key}}</td>
                     <td>{{$orderItem->value}}</td>
                     <td>
                       <button data-id="{{$orderItem->id}}" class=" w-6 h-6 remove_order_item ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10">
                         <i class="ri-close-line"></i>
                       </button>
                     </td>
                   </tr>
                 @endforeach
                 @else
                 <tr>
                   <td colspan="2" class="text-center">لايوجد بيانات لعرضها</td>
                 </tr>
               @endif
             </tbody>
           </table>
         </div>
       </div>
     </div>
   </div>
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title inline-block">عمليات API</h5>
        </div>
        <div class="box-body">
          <div class="text-danger mb-2 flex items-center gap-1">
            <i class="ri-information-line"></i>
            <span>يتم  تحديت حالة الطلب من خلال أخر api تم الارسال له</span>
          </div>
          <div class="overflow-auto">
            <table class="ti-custom-table ti-custom-table-head pt-3">
              <thead>
                <tr>
                  <th>رقم الطلب</th>
                  @if ($order->order_type == 'mergeProduct')
                    <th>رقم الطلب المدمج</th>
                  @endif
                  
                  <th>اسم المزود</th>
                  <th>حالة المزود</th>
                  <th>بيانات مضافة</th>
                  <th>الرد</th>
                  <th>بتاريخ</th>
                </tr>
              </thead>
              <tbody>
                @if (count($order->apiOrderDetail) > 0)
                    @foreach ($order->apiOrderDetail()->latest()->get() as $apiOrder)
                        <tr>
                          <td class="copy_this inline-flex"> {{$apiOrder->api_order_id}}
                            <svg class="w-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"></path>
                            </svg>
                          </td>
                          @if ($order->order_type == 'mergeProduct')
                            <td>{{$apiOrder->order_merge_id}}</td>
                          @endif
                          <td>{{$apiOrder->api_provider}}</td>
                          <td class="flex gap-2 items-center">
                            {{$apiOrder->api_order_status_default}}
                            <span><img class="m-auto" src="{{asset('assets/images/icons/admin_'.$apiOrder->api_order_status.'.png')}}" width="23px" alt="{{$apiOrder->api_order_status}}"></span>
                            
                          </td>  
                          <td > 
                            <div class="copy_this inline-block">
                              {{$apiOrder->api_order_data}}
                            </div>
                          </td>
                          <td> 
                            <div class="copy_this inline-block">
                              {{$apiOrder->api_order_message}}
                            </div>
                          </td>
                          <td>{{$apiOrder->created_at}}</td>
                        </tr>
                    @endforeach
                  @else
                        <tr>
                          <td colspan="6" class="text-center"> لايوجد بيانات لعرضها</td>
                        </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title inline-block">سجل العمليات (API)</h5>
        </div>
        <div class="box-body">
          <div class="overflow-auto pb-5">
            <table class="ti-custom-table ti-custom-table-head pt-3">
              <thead>
                <tr>
                  <th>بتاريخ</th>
                  <th>اسم المزود</th>
                  <th>رسالة الخطأ</th>
                  <th>الرابط</th>
                  <th>المرسل</th>
                  <th>الرد</th>
                </tr>
              </thead>
              <tbody>
                @if (count($order->apiLogs) > 0)
                    @foreach ($order->apiLogs()->latest()->get() as $apiLog)
                   
                        <tr>
                          <td>{{$apiLog->created_at}}</td>
                          <td>{{$apiLog->external_service}}</td>
                          <td>{{$apiLog->error_message}}</td>
                          <td>{{$apiLog->endpoint}}</td>
                          <td >
                            <div class="json-display">
                              {{$apiLog->request_payload}}
                            </div>
                          </td>
                          <td >
                            <div class="json-display">
                              {{$apiLog->response_payload}}
                            </div>
                          </td>
                        </tr>
                    @endforeach
                  @else
                        <tr>
                          <td colspan="5" class="text-center"> لايوجد بيانات لعرضها</td>
                        </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    @include('admin.orders.template.redirectOrderModal')
  </div>
  <!-- End::row-1 -->
@endsection
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
<script>
  var lightbox1 = GLightbox({
    selector: ".gallery",
    skin: "single",
    draggable: false,
    keyboardNavigation: false,
    touchNavigation: false,
  });
  flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

  $("html").on('click','.confirm_order', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'هل أنت متأكد',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ff4e6f',
      cancelButtonColor: '#ff4e6f',
      confirmButtonText: 'تأكيد الطلب',
      cancelButtonText: 'تراجع',
      input: 'textarea',
      inputPlaceholder: 'بيانات إضافية ...'
    }).then((result) => {
      if (result.isConfirmed) {
        var this_value = $(this).data('value');
        $.ajax({
            url: "{{route('admin.complete_order')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:this_value,
            reason:result.value,
            },
            success: function(response) {
                Swal.fire(
                  response.message,
                  '',
                  response.msg
                ).then((result) => {
                  window.location.href = "{{route('admin.order_details',$order->id)}}";
                })
            
                
            },
            error: function(response) {
                
            }
        });
      }
    });
  });
 
  $("html").on('click','.reject_order', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'سبب رفض الطلب',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'رفض الطلب',
      cancelButtonText: 'إلغاء',
      input: 'textarea',
      inputPlaceholder: 'سبب الرفض ...'
    }).then((result) => {
      if (result.isConfirmed) {
      var this_value = $(this).data('value');
      $.ajax({
          url: "{{route('admin.reject_order')}}",
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          data:{
          "_token": "{{ csrf_token() }}",
          value:this_value,
          reason:result.value,
          },
          success: function(response) {
            
              Swal.fire(
                response.message,
                '',
                response.msg
              ).then((result) => {
                window.location.href = "{{route('admin.order_details',$order->id)}}";
              })
            
          },
          error: function(response) {
              
          }
      });
    }
    });
  });
</script>
@endpush