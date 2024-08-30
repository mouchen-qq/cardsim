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
          <h5 class="box-title">مزودي الخدمة Smm</h5>
          <div>
            <a href="{{route('admin.smmproviders.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة مزود حدمة</a>
          </div>
        </div>
        <div class="box-body ">
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">الإسم</th>
                    <th scope="col">الرابط</th>
                    <th scope="col">التوكن</th>
                    <th scope="col">تاريخ الإنشاء</th>
                    <th scope="col">تاريخ التعديل</th>
                    <th scope="col" class="!text-end">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($providers) > 0)
                  @php
                    $count = 1;
                  @endphp
                      @foreach ($providers as $item)
                     
                          <tr>
                            <td>{{ $count++ }}</td>
                            <td> {{$item->name}} </td>
                            <td>{{$item->url}}</td>
                            <td>{{$item->token}}</td>
                            <td>{{$item->created_at}}</td>
                            <td>{{$item->updated_at}}</td>
                            <td> 
                              <a href="{{route('admin.smmproviders.edit',$item->id)}}" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>
                              <button data-value="{{$item->id}}" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                              <form id="destroy-form" action="{{ route('admin.smmproviders.destroy', $item->id) }}" method="POST" style="display: none;">
                                @method('DELETE')
                                @csrf
                              </form>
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
    title: 'تم حدف وسيلة الصفحة',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush