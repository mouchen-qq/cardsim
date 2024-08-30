@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">

@endpush

@section('content')
<style>
  .select2{
    width: 100% !important;
  }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header">
          <h5 class="box-title">سجل الإتصال</h5>
        
        </div>
        <div class="box-body ">
          <div class="flex justify-end mb-2 hidden">
             
            <form action="" class="flex">
              <div class="flex">
                <input type="text" class="pt-2 pb-2 w-72 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
             
                </div>
                <button type="submit" style="border-radius: 6px" class="w-10 mr-2 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
                
              </div>
            </form>
          </div>
          <div class="overflow-auto">
            <table class="ti-custom-table ti-custom-table-head pt-3" >
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">المستخدم</th>
                  <th scope="col">الأيبي</th>
                  <th scope="col">تفاصيل</th>
                  <th scope="col">تاريخ الدخول</th>
                </tr>
              </thead>
              <tbody>
                @if (count($authlogs) > 0)
                @php
                  $count = 1;
                  
                @endphp
                    @foreach ($authlogs as $item)
              
                      @isset($item->user->name)
                      <tr>
                        <td>{{ $count++ }}</td>
                        <td> <a href="{{route('admin.users_last_login')}}?filer_search={{$item->user->name}}" class="text-primary">{{$item->user->name}}</a> </td>
                        <td>{{$item->ip_address}}</td>
                        <td>{{$item->user_agent}}</td>
                        <td>{{$item->login_at}}</td>
                      </tr> 
                      @endisset
                        
                    @endforeach
                  @else
                  <tr>
                    <td colspan="11" class="text-center">لايوجد أي بيانات</td>
                  </tr>
                  @endif
              </tbody>
            </table>
            <div class="py-5 px-4 ">
              {{ $authlogs->appends($_GET)->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@push('js')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script>
  $('.pagination a').addClass('orders_pagination');
     $('html').on('click','.pagination a',function(e){
                e.preventDefault(); 
                var page = $(this).attr('href');
                 window.location.href = page;
        });
  flatpickr("#daterange", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

</script>
@endpush