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
    <div class="col-span-12">
      <div class="box">
        <div class="box-header flex justify-between items-center">
          <h5 class="box-title">القسائم الشرائية</h5>
          <div>
            @can('create', App\Models\Vouchers::class)
            <a href="javascript:void(0)" data-hs-overlay="#hs-focus-management-modal" class="ti-btn ti-btn-primary hover:bg-indigo-500" id="reactivity-add"><i class="ri-add-circle-line"></i> إنشاء قسيمة</a>
             @endcan          </div>
        </div>
        <div class="box-body ">
          <div class="sm:border-b-2 border-gray-200 dark:border-white/10 mb-3">
            <nav class="-mb-0.5 sm:flex sm:space-x-6 rtl:space-x-reverse">
              <a
                    class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/vouchers') ? 'active' : '' }}"
                    href="{{route('admin.vouchers.index')}}"
                    id="icon-item-1"
                    data-hs-tab="#icon-1"
                    aria-controls="icon-1"
                >
                  
                    الكل
                    <span class="">{{$all}}</span>
                </a>
                <a
                    class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/vouchers/sold') ? 'active' : '' }}"
                    href="{{route('admin.sold_vouchers')}}"
                    id="icon-item-2"
                    data-hs-tab="#icon-2"
                    aria-controls="icon-2"
                >
                    
                    مستخدمة
                    <span class="">{{$used}}</span>
                </a>
                <a
                    class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/vouchers/new') ? 'active' : '' }}"
                    href="{{route('admin.new_vouchers')}}"
                    id="icon-item-3"
                    data-hs-tab="#icon-3"
                    aria-controls="icon-3"
                >
                  
                    غير مستخدمة
                    <span class="">{{$notused}}</span>
                </a>
                <a
                    class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/vouchers/purshased') ? 'active' : '' }}"
                    href="{{route('admin.purshased_vouchers')}}"
                    id="icon-item-3"
                    data-hs-tab="#icon-3"
                    aria-controls="icon-3"
                >
                  
                    تم شرائها
                    <span class="">{{$purshased}}</span>
                </a>
            </nav>
        </div>

        
          <div class="flex justify-end mb-2 ">
            <form action="{{route('admin.new_vouchers')}}" class="flex">
              <div class="flex">
                <input type="text" class="pt-2 pb-2 w-72 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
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
                    <th scope="col">القيمة</th>
                    <th scope="col">الحالة</th>
                    <th scope="col">تاريخ الإنشاء</th>
                    <th scope="col">المستخدم</th>
                    <th scope="col">تاريخ الإستعمال</th>
                    <th scope="col">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                  @if (count($vouchers) > 0)
                  @php
                    $count = 1;
                  @endphp
                      @foreach ($vouchers as $item)
                          <tr>
                            <td>{{ $count++ }}</td>
                            <td class="copy_this"> {{$item->code}} </td>
                            <td>{{$item->amount}}</td>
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
                            <td><a href="#">حدف</a></td>
                          </tr>
                      @endforeach
                    @else
                    <tr>
                      <td colspan="11" class="text-center">لايوجد أي بيانات</td>
                    </tr>
                    @endif
                </tbody>
              </table>
                  
                <div class="py-5 px-4">
                  {{ $vouchers->appends($_GET)->links() }}
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End::row-1 -->
  <div id="hs-focus-management-modal" class="hs-overlay hidden ti-modal">
    <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <form class="ti-validation" id="addForm" action="{{route('admin.vouchers.store')}}" method="POST">
        @csrf
        <div class="ti-modal-content">
          <div class="ti-modal-header">
            <h3 class="ti-modal-title">
              إنشاء قسيمة
            </h3>
            <button type="button" class="hs-dropdown-toggle ti-modal-close-btn" data-hs-overlay="#hs-focus-management-modal">
              <span class="sr-only">Close</span>
              <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor"/>
              </svg>
            </button>
          </div> 
          <div class="ti-modal-body" style="overflow-y: visible !important;">
         
            <div class="space-y-2 mb-5">
              <label class="ti-form-label mb-0">القيمة </label>
              <input type="number" class="my-auto ti-form-input " name="amount" step="1" value="0"  >
            </div>
            <div class="space-y-2 mb-5">
              <label class="ti-form-label mb-0">الكمية </label>
              <input type="number" class="my-auto ti-form-input " name="quantity" step="1" min="1" value="1"  >
            </div>
          </div>
          <div class="ti-modal-footer">
            <button type="button" class="hs-dropdown-toggle ti-btn ti-border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:ring-offset-white focus:ring-primary dark:bg-bgdark dark:hover:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-white dark:focus:ring-offset-white/10" data-hs-overlay="#hs-focus-management-modal">
              إلغاء
            </button>
            <button id="saveBtn" class="addNewNote ti-btn ti-btn-primary">
              إنشاء
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
 

  $('#choose_dist').select2();

  (function () {
    "use strict";
    $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
          $("#saveBtn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد الإنشاء ...').attr('disabled', 'disabled');
          var link = $("#addForm").attr('action');
          $.ajax({
              url: link,
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data: new FormData(this),
              processData: false,
              contentType: false,
              success: function(response) {
                  
                  $('input, select').removeClass('!border-danger');
                  $('.errorspan').remove();
                  if (response.msg == 'warning') {
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });

                  }else if(response.msg == 'danger'){
                    $('.ti-modal-body').append('<span class="errorspan text-danger">'+response.message+'</span>');
                    $("#saveBtn").html('إنشاء').removeAttr('disabled');
                  }else{
                    
                    setTimeout(function() { 
                      $("#saveBtn").html('إنشاء').removeAttr('disabled');
                     Swal.fire({
                        icon: 'success',
                        title: 'تم إنشاء القسائم بنجاح',
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('admin.vouchers.index')}}';
                      })
                    }, 2000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").html('إنشاء').removeAttr('disabled');
              }
          });
      });

 
  })();
</script>

  

@endpush