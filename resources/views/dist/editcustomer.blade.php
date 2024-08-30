@extends('layouts.users')
@section('title','الإعدادات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/sweetalert2.min.css')}}">

@endpush
@section('content')
<section>
    
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl ">
        <div class="datatables-content">
            <div class="relative">
                <div class="flex justify-between">
                    <h3 class="text-md p-2 font-medium mb-2 dark:text-white">تعديل بيانات الحساب : {{$customer->name}}</h3>
                    <div>
                        <a href="{{route('user.dist.customers.index')}}" class="inline-block p-2 focus:ring-2 focus:ring-indigo-300 hover:bg-indigo-500 duration-200 bg-indigo-600 rounded-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15m0 0l6.75 6.75M4.5 12l6.75-6.75"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 grid-cols-1 gap-5">
                    <div>
                        <form class="p-2 space-y-6" id="addForm1" action="{{route('user.dist.customers.update',$customer->id)}}" autocomplete="off" autocapitalize="false">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الإيميل <span class="text-rose-700">*</span></label>
                                <input type="email" value="{{$customer->email}}" disabled class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                            </div>
                            <div class="mb-3">
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">الهاتف <span class="text-rose-700">*</span></label>
                                <input type="number" name="phone" value="{{$customer->phone}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                            </div>
                            @if (auth()->user()->earningSystem == "on")
                                <div class="mb-3">
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">تعديل نسبة الربح % </label>
                                    <input required type="number" step="0.01" name="earning_dist_value" value="{{$customer->earning_dist_value}}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">العنوان (إختياري)</label>
                                <input type="text" value="{{$customer->adress}}" name="adress" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
                            </div>
                            <div class="">
                                <button type="submit" id="saveBtn1" class="w-full md:w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800">تعديل الحساب</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
@endsection
@push('js')
<script src="{{asset('assets/js/sweetalert2.min.js')}}"></script>
    <script>
        $("html").on('submit','#addForm1', function(e) {
          e.preventDefault();
          $("#saveBtn1").attr('disabled', 'disabled');
          var link = $("#addForm1").attr('action');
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
                $('input, select').removeClass('border-red-500').addClass('border-gray-300');
                $('.errorspan').remove();
                $("#saveBtn1").removeAttr('disabled');
                if (response.msg == 'warning') {
                    $.each(response.message, function(index, item) {
                        $('input[name='+ index +'], select[name='+ index +']').removeClass('border-gray-300').addClass('border-red-500');
                        $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                    });
                  }else{
                    setTimeout(function() { 
                        Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                      }).then((result) => {
                        window.location.href = '{{route('user.dist.customers.index')}}';
                      })
                    }, 1000);
                    
                    
                  }
              },
              error: function(response) {
                  $("#saveBtn").removeAttr('disabled');
              }
          });
        });
        
    </script>
@endpush

   
