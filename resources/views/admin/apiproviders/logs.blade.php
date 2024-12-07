@extends('layouts.admin')
@section('content')

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">سجل عمليات (APIs)</h5>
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
              <table class="ti-custom-table ti-custom-table-head pt-3">
                <thead>
                  <tr>
                    <th scope="col">بتاريخ</th>
                    <th scope="col">اسم المزود</th>
                    <th scope="col">الرابط</th>
                    <th scope="col">رسالة الخطأ</th>
                    <th scope="col">Request</th>
                    <th scope="col">Response</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($apiLogs) > 0)
                      @foreach ($apiLogs as $item)
                     
                          <tr>
                            <td>{{$item->created_at}}</td>
                            <td>{{$item->external_service}}</td>
                            <td>{{$item->endpoint}}</td>
                            <td>{{$item->error_message}}</td>
                            <td>{{$item->request_payload}}</td>
                            <td>{{$item->response_payload}}</td>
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
            <div class="py-5 px-4">
              {{ $apiLogs->appends($_GET)->links() }}
            </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
