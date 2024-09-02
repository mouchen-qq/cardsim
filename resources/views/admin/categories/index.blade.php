@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')
<style>
  .bordercollapse{
    border-collapse: collapse !important;
  }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">التصنيفات</h5>
          <div>
            <a href="{{route('admin.categories.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة تصنيف جديد</a>
          </div>
        </div>
        <div class="box-body ">
          <div class="overflow-auto">
            <div class="overflow-auto">
              <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                <thead>
                  <tr>
                    <th scope="col">الحالة</th>
                    <th scope="col">الاسم</th>
                    <th scope="col" class="!text-end">إجراءات</th>
                  </tr>
                </thead>
                <tbody class="drag_company">
                  @if (count($categories) > 0)
                  @php
                    $count = 1;
                  @endphp
                      @foreach ($categories as $item)
                     
                          <tr class="item_drag_company" data-id="{{$item->id}}">
                            <td><input @checked($item->status == 'active') name="status" value="active" data-model="App\Models\Categories" data-id="{{$item->id}}" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></td>
                            <td class="text-base md:text-xs"> {{$item->name}} </td>
                            <td> 
                              <a href="{{route('admin.categories.edit',$item->id)}}" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>
                              @if ($item->company->count() < 1)
                                <button data-value="{{$item->id}}" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                <form id="destroy-form" action="{{ route('admin.categories.destroy', $item->id) }}" method="POST" style="display: none;">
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
<script src="https://unpkg.com/sortablejs-make/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>

<script>
 $('.actions').html('<button type="button" class="ti-btn ti-btn-danger sort_button"><svg class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12"></path> </svg></button>')

let isSortableEnabled = false;
$('.drag_company').sortable({
    group: 'list',
    animation: 200,
    ghostClass: 'ghost',
    onSort: reportActivity,
    disabled: !isSortableEnabled
}); 
$('html').on('click','.sort_button',function () {
  $(this).toggleClass('ti-btn-danger').toggleClass('ti-btn-success');
  $('.enable_sort').toggleClass('hidden');
  isSortableEnabled = !isSortableEnabled;
  $('.drag_company').sortable('option', 'disabled', !isSortableEnabled);
  $('.item_drag_company').closest('table').toggleClass('bordercollapse');
  $('.item_drag_company').toggleClass('!border-b !border-gray-800');


})
function reportActivity() {
  var product_list=Array();
  $('.item_drag_company').each(function () {
    product_list.push($(this).attr('data-id'));
  });
  
  $.ajax({
      url: "{{route('admin.sort_items')}}",
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      data:{
      "_token": "{{ csrf_token() }}",
      value:product_list,
      modal:"App\\Models\\Categories",
      },
      success: function(response) {

      }
  });

}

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
        confirmButtonText: 'حدف التصنيف',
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
    title: 'تم حدف التصنيف',
    showConfirmButton: false,
    timer: 1500
  })
</script>
@endif
  

@endpush