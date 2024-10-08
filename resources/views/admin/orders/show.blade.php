@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-2">
    <div class="col-span-12">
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
    @php
        $apiLogs = App\Models\ApiOrderLog::where('order_id',$order->id)->get();
    @endphp
    @if (count($apiLogs) > 0)
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <div>
            <h5 class="box-title inline-block">سجل العمليات (api)</h5>
          </div>
        </div>
        <div class="box-body">
          <table class="ti-custom-table ti-custom-table-head pt-3">
            <thead>
                <tr>
                    <th>الحالة</th>
                    <th>تفاصيل</th>
                </tr>
            </thead>
            <tbody>
                
                @foreach ($apiLogs as $log)
                <tr>
                    <td>{{$log->status}}</td>
                    <td>{{$log->message}}</td>
                </tr>
                @endforeach
                
            </tbody>
        </table>
        </div>
      </div>

    </div> 
    @endif
    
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