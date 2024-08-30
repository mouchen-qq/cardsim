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
        <div class="box-body ">
          <div class="mb-3">
            @include('admin.apiproviders.template.nav') 
           </div>
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">اسم المزود</th>
                    <th scope="col">اسم المنتج</th>
                    <th scope="col">السعر</th>
                    <th scope="col">الحالة</th>
                    <th scope="col">تحديت بتاريخ</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($apisynclogs) > 0)
                      @foreach ($apisynclogs as $item)
                     
                          <tr>
                            <td> {{$item->api_provider}} </td>
                            <td>{{$item->product_name}}</td>
                            <td>{!! 'قبل : ' . $item->price_before . '<br>بعد : ' . $item->price_after !!}</td>
                            <td>
                                <span>قبل : {!! $item->status_before == 'active' ? '<b class="text-success">شغال</b>' : '<b class="text-danger">متوقف</b>' !!}</span><br>
                                <span>بعد : {!! $item->status_after == 'active' ? '<b class="text-success">شغال</b>' : '<b class="text-danger">متوقف</b>' !!}</span>
                            </td>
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
  </div>
  <!-- End::row-1 -->
@endsection
