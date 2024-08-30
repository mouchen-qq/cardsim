@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">جميع الطلبات</h5>
        </div>
        <div class="box-body ">
          <div class="grid grid-cols-6 gap-6">
            <div class="lg:col-span-6 col-span-6">
              <div class="sm:border-b-2 border-gray-200 dark:border-white/10 mb-3">
              <nav class="-mb-0.5 sm:flex sm:space-x-6 rtl:space-x-reverse">
                <a
                      class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/orders') ? 'active' : '' }}"
                      href="{{route('admin.orders.index')}}"
                      id="icon-item-1"
                      data-hs-tab="#icon-1"
                      aria-controls="icon-1"
                  >
                    
                      الكل
                      <span class="">{{$all}}</span>
                  </a>
                  <a
                      class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/orders/processing') ? 'active' : '' }}"
                      href="{{route('admin.orders_others','processing')}}"
                      id="icon-item-2"
                      data-hs-tab="#icon-2"
                      aria-controls="icon-2"
                  >
                      
                      قيد الإنتظار
                      <span class="">{{$processing}}</span>
                  </a>
                  <a
                      class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/orders/pending') ? 'active' : '' }}"
                      href="{{route('admin.orders_others','pending')}}"
                      id="icon-item-3"
                      data-hs-tab="#icon-3"
                      aria-controls="icon-3"
                  >
                    
                    قيد التنفيذ 
                    <span class="">{{$pending}}</span>
                  </a>
                  <a
                      class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/orders/completed') ? 'active' : '' }}"
                      href="{{route('admin.orders_others','completed')}}"orders
                      id="icon-item-3"
                      data-hs-tab="#icon-3"
                      aria-controls="icon-3"
                  >
                    
                    مكتملة
                    <span class="">{{$completed}}</span>
                  </a>
                  <a
                      class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/orders/reject') ? 'active' : '' }}"
                      href="{{route('admin.orders_others','reject')}}"
                      id="icon-item-3"
                      data-hs-tab="#icon-3"
                      aria-controls="icon-3"
                  >
                    
                    مرفوضة
                    <span class="">{{$reject}}</span>
                  </a>
              </nav>
              </div>
              <div class="flex justify-end mb-2 ">
                
                <form action="" class="flex">
                  <div class="flex">
                    <input type="text" class="pt-2 pb-2 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
                    <div class="flex">
                      <button type="submit" style="border-radius: 6px" class="w-10 mr-2 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
                    </div>
                    
                  </div>
                </form>
              </div>
              <div class="overflow-auto">
                <table class="ti-custom-table ti-custom-table-head pt-3" id="">
                  <thead>
                    <tr>
                      <th scope="col">رقم الطلب</th>
                      <th scope="col">المستخدم</th>
                      <th scope="col">المنتج</th>
                      <th scope="col">الرصيد</th>
                      <th scope="col">الحالة</th>
                      <th scope="col">الكمية</th>
                      <th scope="col">سعر الطلب</th>
                      <th scope="col">تفاصيل</th>
                      <th scope="col">تاريخ الطلب</th>
                      <th scope="col" class="!text-end">إجراءات</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if (count($orders) > 0)
                    @php
                        $count = 1;
                    @endphp
                        @foreach ($orders as $item)
                      
                            <tr>
                              <td><a class="block" href="{{route('admin.order_details',$item->id)}}">{{$item->id}}</a>
                                @if ($item->product->company->type == 'manually')
                                <span class="text-gray-400">تعامل يدوي</span>
                                @elseif ($item->product->company->type == 'apis')
                                <span class="text-gray-400">API</span>
                                @elseif ($item->product->company->type == 'numbers')
                                <span class="text-gray-400">أرقام</span>
                                @else
                                  <span class="text-gray-400">قسائم</span>
                                @endif 
                              
                              </td>
                              <td><a class="text-primary" href="{{route('admin.orders_others',request()->segment(count(request()->segments())))}}?filer_search={{$item->user->name}}">{{$item->user->name}}</a></td>
                              <td>
                                <div class="md:flex items-center">
                                  <a href="javascript:void(0)" class="" style="cursor: zoom-in;"><img width="32px" class="ml-2 rounded-full gallery " src="{{$item->product->company->image_url}}" alt=""></a>
                                  <a href="#" class="font-medium">{{$item->product->name}}</a>
                                </div>
                                @if (($item->product->company->type == 'apis' || $item->product->company->type == 'numbers') && !empty($item->api_orderid))
                                  <span>#{{$item->api_orderid}}</span>
                                @endif
                              </td>
                              <td class="">
                                  <p class="text-green-600">{{$item->prev_balance}}</p>
                                  <p class="text-danger">{{$item->new_balance}}</p>
                              </td>
                              <td class="text-center">
                                @if ($item->status == 'processing')
                                  <img class="m-auto" src="{{asset('assets/images/icons/admin_processing.png')}}" width="25px" alt="processing">
                                @elseif ($item->status == 'pending')    
                                  <img class="m-auto" src="{{asset('assets/images/icons/admin_waiting.png')}}" width="25px" alt="waiting">
                                @elseif ($item->status == 'completed') 
                                  <img class="m-auto" src="{{asset('assets/images/icons/admin_completed.png')}}" width="25px" alt="completed">
                                @elseif ($item->status == 'reject')   
                                  <img class="m-auto" src="{{asset('assets/images/icons/admin_reject.png')}}" width="25px" alt="reject">
                                @endif  
                              </td>
                              <td>{{$item->quantity}}</td>
                              <td>{{$item->total}}</td>
                              <td class="px-6 py-4">
                                @if (!empty($item->custom_field))
                                    <div class="font-medium"><span >{{$item->product->company->custom_field}}</span> : <span class="mr-1 block copy_this">{{strlen_more($item->custom_field)}}</span></div>
                                @endif
                                @if (!empty($item->api_orderdata))
                                    <div class="font-medium">الرمز : <span class="mr-1 block copy_this">{{$item->api_orderdata}}</span></div>
                                @endif
                                @if (!empty($item->number_smscode))
                                    <div class="font-medium">الكود : <span class="mr-1 block copy_this">{{$item->number_smscode}}</span></div>
                                @endif
                              </td>
                              <td>
                                  <div>{{ $item->created_at->format('Y/m/d') }}</div>
                                  <div>{{ $item->created_at->isoFormat('h:mm a') }}</div>
                              </td>
                            
                              @can('update', $item)
                              <td> 
                                @if ($item->status != 'completed')
                                <button data-value="{{$item->id}}" class="confirm_order w-8 h-8 font-bold text-lg ti-btn bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>
                                @endif
                                @if ($item->status != 'reject')
                                <button data-value="{{$item->id}}" class="reject_order w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                                @endif
                              </td> 
                              @endcan
                            </tr>
                        @endforeach
                    @else
                    <tr>
                      <td colspan="11" class="text-center">لايوجد أي بيانات</td>
                    </tr>
                    @endif
                  </tbody>
                </table>
                
                  <div class="py-5 px-4">
                    {{ $orders->appends($_GET)->links() }}
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
                  window.location.href = "{{route('admin.orders.index')}}";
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
                window.location.href = "{{route('admin.orders.index')}}";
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