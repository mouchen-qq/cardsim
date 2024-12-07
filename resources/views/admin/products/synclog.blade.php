@extends('layouts.admin')
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">سجل مزامنة المنتجات</h5>
        </div>
        <div class="box-body ">
        <div class="flex justify-end mb-2 ">
            <form action="" class="flex">
                <div class="flex">
                <input type="text" class="pt-2 pb-2 w-72 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
                <button type="submit" style="border-radius: 6px" class="w-10 mr-2 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
                </div>
            </form>
        </div>
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3">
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
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
