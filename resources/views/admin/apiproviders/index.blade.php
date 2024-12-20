@extends('layouts.admin')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">

@endpush
@section('content')
<style>
  .scrollbar-hide::-webkit-scrollbar {
  display: none;
}
  .get_api_balance.loading .animate-spin{
    display: inline-block !important;
  }
  .get_api_balance.loading svg{
    display: none;
  }
</style>
<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">مزودي الخدمة (API)</h5>
          <div>
            @can('create', App\Models\ApiProvider::class)
              <a href="{{route('admin.apis-providers.create')}}" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إضافة مزود حدمة</a>
            @endcan
          </div>
        </div>
        <div class="box-body ">
            <div class="border-b border-gray-200 dark:border-white/10 overflow-x-auto scrollbar-hide">
                <nav class="-mb-0.5 flex space-x-6 rtl:space-x-reverse" aria-label="Tabs" role="tablist">
                    @if ($providers->count() > 0)
                      @foreach ($providers as $type => $apis)
                      <button
                        type="button"
                        class="{{$loop->index == 0 ? 'active' : '' }} hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 hover:text-primary dark:text-white/70 "
                        id="horizontal-right-alignment-item-{{ $loop->index + 1 }}"
                        data-hs-tab="#horizontal-right-alignment-{{ $loop->index + 1 }}"
                        aria-controls="horizontal-right-alignment-{{ $loop->index + 1 }}"
                      >
                        {{ ucfirst($type) }}
                      </button>
                      @endforeach
                    @endif
                   
                </nav>
            </div>
            <div class="mt-3">
              @foreach ($providers as $type => $apis)
                <div id="horizontal-right-alignment-{{ $loop->index + 1 }}" class="{{ $loop->first ? '' : 'hidden' }}" role="tabpanel" aria-labelledby="horizontal-right-alignment-item-{{ $loop->index + 1 }}">
                  <div class="overflow-auto">
                    <table class="ti-custom-table ti-custom-table-head pt-3" >
                      <thead>
                        <tr>
                          <th class="hs-tooltip">الحالة 
                            <i class="ri-information-line hs-tooltip-toggle font-tajwal">
                              <span class="hs-tooltip-content ti-main-tooltip-content py-1 px-2 bg-gray-900 text-xs text-white shadow-sm dark:bg-slate-700" role="tooltip">
                                الغاء التحويل للapi 
                              </span>
                            </i> 
                          </th>
                          <th >الإسم</th>
                          <th >الرصيد</th>
                          <th >تم إضافته بتاريخ</th>
                          <th  class="!text-end">إجراءات</th>
                        </tr>
                      </thead>
                      <tbody>
                            @foreach ($apis as $item)
                                <tr>
                                  <td><input @checked($item->status == 'active') name="status" value="active" data-model="App\Models\ApiProvider" data-id="{{$item->id}}" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></td>
                                  <td> {{$item->name}} </td>
                                  <td>
                                      <button type="button" data-id="{{$item->id}}" class="get_api_balance ti-btn bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10  p-1 ">
                                      <span style="display:none" class="animate-spin text-white w-4 h-4 border-[3px] border-current border-t-transparent text-primary rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span>
                                      <svg class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path>
                                      </svg>
                                    </button>
                                  </td>
                                  <td>
                                    <div>{{$item->created_at->format('Y/m/d') }}</div>
                                    <div>{{$item->created_at->isoFormat('h:mm a')}}</div>
                                  </td>
                                  <td> 
                                    <a href="{{route('admin.apis-providers.edit',$item->id)}}" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>
                                    <button data-value="{{$item->id}}" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                    <form id="destroy-form" action="{{ route('admin.apis-providers.destroy', $item->id) }}" method="POST" style="display: none;">
                                      @method('DELETE')
                                      @csrf
                                    </form>
                                  </td> 
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                  </div>
                </div>
              @endforeach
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

    $('html').on('click','.delete_item',function(){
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
          var link = $(this).next().attr('action'); 
          delete_model_row(link);
        }
      });
    });
    $("html").on('change','.change_provider_log_status', function(e) {
          e.preventDefault();
          var id = $(this).data('id');
          var _this = $(this);
          $.ajax({
            url: "{{route('admin.change_provider_log_status')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            id:id,
            },
            success: function(response) {//$(this).prop('checked', !$(this).prop('checked'));
              
            },
            error: function(response) {
            }
        });
      });
    $("html").on('click','.get_api_balance', function(e) {
          e.preventDefault();
          var _this = $(this);
          var api = $(this).data('id'); 
          _this.addClass('loading');
          $.ajax({
            url: "{{route('admin.api_provider_balance')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            api:api,
            },
            success: function(response) {
              if (response.msg == 'auth-code-required' || response.msg == 'auth-code-invalid') {
                _this.removeClass('loading');
                auth_check_required();
              }else{
                _this.after('<span>'+ response.message +'</span>');
                _this.remove();
              }
                
            },
            error: function(response) {
              $(this).removeClass('loading');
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