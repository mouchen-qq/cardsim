@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">مزودي الخدمة (API)</h5>
        </div>
        <div class="box-body">
          <div class="mb-3">
            @include('admin.apiproviders.template.nav') 
           </div>
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">الحالة</th>
                    <th scope="col">الإسم</th>
                    <th scope="col">الرصيد</th>
                    <th scope="col">مرتبط ب</th>
                    <th scope="col">تحديت كل</th>
                    <th scope="col">تحديت الأسعار</th>
                    <th scope="col">تحديت الحالة</th>
                    <th scope="col">اخر تحديت بتاريخ</th>
                    <th scope="col">تاريخ التعديل</th>
                    <th scope="col" class="!text-end">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($providers) > 0)
                      @foreach ($providers as $item)
                     
                          <tr>
                            <td><input @checked($item->status == 'active') name="status" value="active" data-model="App\Models\CustomApis" data-id="{{$item->id}}" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></td>
                            <td> {{$item->name}} </td>
                            <td style="direction: ltr; text-align: right;">
                              @php
                                $balance = 'غير متوفر';
                                if ($item->name == 'xpcard') {
                                  $api = new App\xpcard\xpcard();
                                  $balance = $api->getBalance();
                                }elseif($item->name == 'roodcard'){
                                    $api = new App\apis\roodcard();
                                  $balance = $api->getBalance();
                                }elseif($item->name == 'mzg'){
                                    $api = new App\apis\mzg();
                                  $balance = $api->getBalance();
                                  $balance = $balance['balance'] ?? '';
                                 
                                }elseif($item->name == 'foxegame'){
                                    $api = new App\apis\foxegame();
                                  $balance = $api->getBalance();
                                  $balance = $balance['balance'] ?? '';
                                 
                                }elseif($item->name == 'smsactivate' || $item->name == 'smshub'){
                                    $balance = App\apis\smsnumbers\smsnumbers::getBalance($item->url,$item->token);
                        
                                   
                                }
                              @endphp
                            {{$balance}}
                            </td>
                            <td>{{$item->products->count() ?? 0 }} منتج</td>
                            <td >{!! $item->automatic_every == 'none' ? 'بدون' : $item->automatic_every . ' دقائق ' !!}</td>
                            <td >{!! $item->automatic_price_update == 'yes' ? '<span class="w-3 h-3 bg-success block rounded-full"></span>' : '<span class="w-3 h-3 bg-danger block rounded-full"></span>' !!}</td>
                            <td >{!! $item->automatic_status_update == 'yes' ? '<span class="w-3 h-3 bg-success block rounded-full"></span>' : '<span class="w-3 h-3 bg-danger block rounded-full"></span>' !!}</td>
                            <td>{{$item->last_sync}}</td>
                            <td>{{$item->updated_at}}</td>
                            <td> 
                              <a href="{{route('admin.custom-apis.edit',$item->id)}}" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>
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
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
@push('js')
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>

<script>
  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
  (function () {
    "use strict";

    $('.delete_item').on('click',function(){
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف مزود الخدمة',
        confirmButtonColor: '#ff4e6f',
        cancelButtonText: "تراجع",
        cancelButtonColor: '#ff4e6f !important',
      }).then((result) => {
        if (result.isConfirmed) {
          $(this).next().submit();
        }
      });
    });

 
  })();
</script>
@if(session()->has('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'تم حدف مزود الخدمة',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush