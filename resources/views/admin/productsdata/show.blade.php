@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endpush
@section('content')
<style>
  .select2{
    width: 100% !important;
  }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 md:col-span-3">
     
     
      <div class="box">
        <div class="box-body">
          <div class="flex items-start">
            <div class="ltr:mr-4 rtl:ml-4">
                <span class="avatar bg-warning/20 text-dark text-2xl p-3 rounded-sm dark:text-white"><i class="ri-close-line leading-none"></i></span>
            </div>
            <div class="flex-1">
              <div class="font-medium text-sm mb-1">الغير مستخدمة</div>
              <div class="flex items-center justify-between mb-1">
                  <h5 class="text-xl font-bold text-gray-800 dark:text-white">{{$notused}}</h5>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="box">
        <div class="box-body">
          <div class="flex items-start">
            <div class="ltr:mr-4 rtl:ml-4">
                <span class="avatar bg-success/20 text-dark text-2xl p-3 rounded-sm dark:text-white"><i class="ri-check-double-line leading-none"></i></span>
            </div>
            <div class="flex-1">
              <div class="font-medium text-sm mb-1">المستخدمة</div>
              <div class="flex items-center justify-between mb-1">
                  <h5 class="text-xl font-bold text-gray-800 dark:text-white">{{$used}}</h5>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mb-5">
        <img class="m-auto md:mx-0" src="{{$product->company->image_url}}" alt="{{$product->name}}" style="border: 8px solid white; border-radius: 10px;">
      </div>
    </div>
    <div class="col-span-12 md:col-span-9">
      <div class="box">
        <div class="box-header md:flex justify-between items-center">
          <h5 class="box-title">بيانات المنتج : {{$product->name}}</h5>
          <div>
            <a href="{{route('admin.productsdata_upload',$product->id)}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة البيانات</a>
            <a href="{{route('admin.products.index')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-arrow-left-line"></i></a>
          </div>
        </div>
        <div class="box-body ">
          <div class="flex justify-end mb-2 ">
            <form action="" class="flex">
              <div class="flex">
                <input type="text" class="pt-2 pb-2 w-56 md:w-72 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
                <button type="submit" style="border-radius: 6px" class="w-10 mr-2 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
              </div>
            </form>
          </div>
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">الرمز</th>
                    <th scope="col">الحالة</th>
                    <th scope="col">تاريخ النشر</th>
                    <th scope="col">المستخدم</th>
                    <th scope="col">تاريخ الشراء</th>
                    <th scope="col">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($pins) > 0)
                  @php
                    $count = 1;
                  @endphp
                      @foreach ($pins as $item)
                          <tr>
                            <td>{{ $count++ }}</td>
                            <td> {{$item->code}} </td>
                            <td>
                              @if ($item->status == 'new')
                               <span class="w-8 h-8 font-medium rounded-full text-lg ti-btn bg-warning/40 text-dark dark:text-white dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></span>
                              @elseif ($item->status == 'used')
                                <span class="w-8 h-8 font-medium rounded-full text-lg ti-btn bg-success/40 text-dark dark:text-white text-white dark:focus:ring-offset-white/10"><i class="ri-check-double-line"></i></span>
                              @endif
                            </td>
                            <td>{{$item->created_at}}</td>
                            <td>
                              @if ($item->user)
                                  {{$item->user->name}}
                              @endif
                            </td>
                            <td>{{$item->used_in}}</td>
                            <td>
                             
                          
                            <button data-value="{{$item->id}}" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                              <form id="destroy-form" action="{{ route('admin.productsdata.destroy', $item->id) }}" method="POST" style="display: none;">
                                @method('DELETE')
                                @csrf
                              </form>
                          </td>
                          </tr>
                      @endforeach
                    @else
                    <tr>
                      <td colspan="11" class="text-center">لايوجد أي بيانات</td>
                    </tr>
                    @endif
                </tbody>
              </table>
            </div>
            <div class="py-5 px-4">
              {{ $pins->appends($_GET)->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End::row-1 -->

@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
 

  $('#choose_dist').select2();

  (function () {
    "use strict";

      $('.delete_item').on('click',function(){
      
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف العنصر ',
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

  

@endpush