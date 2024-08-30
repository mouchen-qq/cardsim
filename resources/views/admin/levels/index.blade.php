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
          <h5 class="box-title">المستويات</h5>
          <div>
            @can('create', App\Models\Levels::class)
            <a href="{{route('admin.levels.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة مستوى جديد</a>
            @endcan
          </div>
          
        </div>
        <div class="box-body ">
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">الصورة</th>
                    <th scope="col">الاسم</th>
                    <th scope="col">الهدف</th>
                    <th scope="col">حفظ الرصيد</th>
                    <th scope="col">النسبة %</th>
                    <th scope="col">للعرض</th>
                    <th scope="col">اخر تعديل</th>
                    <th scope="col" class="!text-end">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($levels) > 0)
                  @php
                    $count = 1;
                  @endphp
                      @foreach ($levels as $item)
                     
                          <tr>
                            <td>{{ $count++ }}</td>
                            <td> <img src="{{$item->image_url}}" class="w-10" alt=""> </td>
                            <td>{{$item->name}}</td>
                            <td>{{$item->target}}</td>
                            <td>{{$item->low_target}}</td>
                            <td>{{$item->ratio}}</td>
                            <td>{{$item->text}}</td>
                            <td>{{$item->created_at}}</td>
                            <td> 
                              <a href="{{route('admin.levels.edit',$item->id)}}" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>
                              <?php
                              $hasusers=App\Models\User::where('level_id',$item->id)->count();
                              ?>  
                              @if ($hasusers < 1)
                              <button data-value="{{$item->id}}" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                              <form id="destroy-form" action="{{ route('admin.levels.destroy', $item->id) }}" method="POST" style="display: none;">
                                @method('DELETE')
                                @csrf
                              </form>
                              @endif 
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
        confirmButtonText: 'حدف المستوى',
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
    title: 'تم حدف المستوى',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush