@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
@endpush
@section('content')
<style>
    .choices__item.choices__placeholder.choices__item--selectable {
    opacity: 1;
}
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">الأسعار الخاصة</h5>
  
        </div>
        <div class="box-body ">
            <form action="">
                <div class="md:flex mb-2 mt-2 " style="padding: 0 9px;">
                    <div class="space-y-2 md:w-72 w-100 ml-2 mb-2" >
                        <select name="product_filter" class="ti-form-select choices-products" >
                        <option value="">إختر المنتج</option>
                        @if ($products->count() > 0)
                            @foreach ($products as $product)
                                <option {{(request()->product_filter == $product->id ? 'selected' : '')}} value="{{$product->id}}">{{$product->name}}</option>
                            @endforeach
                        @endif
                        </select>
                    </div>      
                    <div class="space-y-2 md:w-72 w-100 ml-2 mb-2" >
                        <select name="user_filter" class="ti-form-select choices-users" id="choices-users">
                        <option value="">إختر المستخدم</option>
                        @if ($users->count() > 0)
                            @foreach ($users as $user)
                                <option {{(request()->user_filter == $user->user->id ? 'selected' : '')}} value="{{$user->user->id}}">{{$user->user->name}}</option>
                            @endforeach
                        @endif
                        </select>
                    </div>
                    <div class="space-y-2 ml-2 mb-2">
                        <button type="submit" name="" style="border-radius: 6px" class="md:w-10 w-full md:h-full h-10 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
                    </div>
                </div>
            </form>
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">المنتج</th>
                    <th scope="col">المستخدم</th>
                    <th scope="col">تكلفة المنتج</th>
                    <th scope="col">السعر المحدد</th>
                    <th scope="col">تاريخ الانشاء</th>
                  </tr>
                </thead>
                <tbody>
                  @if (!empty($usersprices))
                      @foreach ($usersprices as $item)
                          <tr>
                            <td><a href="{{route('admin.products.edit',$item->product_id)}}" target="_blank" class="text-primary">{{$item->product->name}}</a></td>
                            <td><a href="custom-prices?user_filter={{$item->user->id}}" class="text-primary">{{$item->user->name}}</a></td>
                            <td>{{$item->product->cost_price}}</td>
                            <td>{{$item->price}}</td>
                            <td>{{$item->created_at}}</td>
                          </tr>
                      @endforeach
                  @endif
                </tbody>
              </table>
            </div>
            <div class="py-5 px-4 ">
                {{ $usersprices->appends($_GET)->links() }}
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End::row-1 -->
@endsection
@push('js')

<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script>
  const products = new Choices(
    '#choices-products',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  ); 
  const users = new Choices(
    '#choices-users',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  ); 
  (function () {
    "use strict";

    $('.delete_item').on('click',function(){
      
      Swal.fire({
        title: 'هل أنت متأكد؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'حدف الشركة',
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
    title: 'تم حدف الشركة بنجاح',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush