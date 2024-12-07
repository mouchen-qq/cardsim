@extends('layouts.admin')
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">عمليات Cron Job</h5>
        </div>
        <div class="box-body ">
            <div class="overflow-x-auto pb-5">
              <table class="ti-custom-table ti-custom-table-head pt-3"  id="data_table">
                <thead>
                  <tr>
                    <th >الحالة</th>
                    <th >الطلب</th>
                    <th >نوع الطلب</th>
                    <th >تاريخ الإنشاء</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($cronJob) > 0)
                      @foreach ($cronJob as $item)
                          <tr>
                            <td>
                                <div class="flex gap-2 items-center">
                                    <span class="relative flex h-3 w-3">
                                        <span class=" absolute inline-flex h-full w-full rounded-full {{$item->process_status ? 'animate-ping bg-green-500' : 'bg-red-500'}} opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 {{$item->process_status ? 'bg-green-500' : 'bg-red-500'}}"></span>
                                    </span>
                                    {{$item->process_status ? 'قيد التحقق حاليا ...' : ''}}
                                </div>
                            </td>
                            <td class="p-1">
                                <a href="{{route('admin.order_details',$item->order_id)}}" target="_blank" class="text-primary flex items-center">
                                <i class="ri-external-link-line"></i>
                                {{$item->order->tracking}}
                                </a>
                            </td>
                            <td>{{$item->order->order_type == 'mergeProduct' ? 'مدمج' : 'API'}}</td>
                            <td>{{$item->created_at}}</td>
                          
                          </tr>
                      @endforeach
                  @endif
                </tbody>
              </table>
            </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
