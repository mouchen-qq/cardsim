@extends('layouts.users')
@section('title','الفواتير')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-edit.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/fileupload/filepond-plugin-image-preview.min.css')}}">

@endpush
@section('content')

  
<section>
    
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <div class="md:flex items-center justify-between">
            <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200"><img class="w-6 h-6 ml-2 dark:invert" src="{{asset('assets/images/icons/wallet.svg')}}" alt="wallet"> إضافة دفعات</h3>
            <div class="text-left">
                @if (count($payments) > 0)
                    <a href="# " class="flex mb-2 md:mb-0 add_payment duration-300 md:inline-flex items-center text-white bg-emerald-500 border border-emerald-400 outline-none hover:bg-emerald-400 font-medium rounded-lg text-sm px-2 py-1.5 ">
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                        </svg>
                        شحن الرصيد
                    </a>
                @endif
                
                <a href="#" class="flex mb-2 md:mb-0 show_modal duration-300 md:inline-flex items-center text-gray-500 bg-white border border-gray-300 outline-none hover:bg-gray-100 font-medium rounded-lg text-sm px-2 py-1.5 ">
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"></path>
                      </svg>
                    الشحن بقسيمة
                </a>
            </div>
        </div>
        <div class="datatables-content">
            <div class="relative">
                <div class="md:flex md:justify-end py-4  dark:bg-gray-800">
                 
                    <span class="bg-green-600 bg-amber-500 bg-sky-500 bg-rose-500"></span>
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" id="table_search_users" class="table_search_users outline-none block p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg md:w-80 w-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="البحت ...">
                    </div>
                </div> 
                <div class="">
                    <div class="-intro-x mb-1 flex order-header justify-around dark:bg-gray-700 md:px-0 px-2 py-3 bg-indigo-500 text-white rounded-xl">
                        <div class="text-xs md:text-sm w-12 w-3"></div>
                        <div class="text-xs md:text-sm w-44 hidden md:block text-center">إتبات الدفع</div>
                        <div class="text-xs md:text-sm md:w-44 w-20 text-center">رقم العملية</div>
                        <div class="text-xs md:text-sm md:w-44 w-24">وسيلة الدفع</div>
                        <div class="text-xs md:text-sm md:w-28 w-14">المبلغ</div>
                        <div class="text-xs md:text-sm md:w-16 w-7">الحالة</div>
                        <div class="text-xs md:text-sm w-44 hidden lg:block">بتاريخ</div>
                    </div>
                    <div class="orders-content" data-id="{{$transactions->count()}}">
                        @if ($transactions->count() > 0)
                        {!! App\Helpers\UserPanel::invoice_details($transactions) !!}
                        @else
                        <div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-bluess md:p-6 p-4 rounded-xl">
                            <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span>
                        </div>
                        @endif
                    
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
</section>

<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="order_details_content overflow-x-auto bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
        
    <div class="rounded-xl modal_loading hidden dark:bg-gray-800" ><div class="lds-ripple"><div></div><div></div></div></div> 
        <form class="ti-validation" id="addForm" autocomplete="off" action="" method="POST" enctype="multipart/form-data">  
            <div class="flex items-center justify-between mb-6">
                <h3 class="flex text-green-600 text-lg font-semibold">
                    <svg class="w-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                      </svg>
                      شحن الرصيد
                </h3>
                <button type="submit" id="saveBtn" class="p-2 text-white bg-indigo-500 hover:bg-indigo-600 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center "> 
                    <svg class="inline w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"></path>
                      </svg>
                    إرسال طلب
                </button>

            </div>
            <div class="relative">
                <button class="select_payment_method_btn dropdown w-full inline-flex items-center text-sm p-4 font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" type="button">
                    <span class="selected_options">يرجى إختيار وسيلة الدفع</span>
                    <svg class="w-2.5 h-2.5 mr-2.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <!-- Dropdown menu -->
                <div  class="z-10 hidden absolute border border-gray-100 dark:border-gray-600  bg-white divide-y divide-gray-100 rounded-2xl overflow-hidden shadow-xl w-full dark:bg-gray-700 dark:divide-gray-600">
                    <ul class=" text-sm text-gray-700 dark:text-gray-200 " aria-labelledby="dropdownActionButton">
                        @if (count($payments) > 0)
                                @foreach ($payments as $payment)
                                    <li class="selected_payment" data-id="{{$payment->id}}">
                                        <a href="#" class="flex items-center p-3 text-base font-bold text-gray-900 rounded-lg bg-gray-50 hover:bg-gray-100 group hover:shadow dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white">
                                            <img class="w-6 h-6" src="{{$payment->image_url}}" alt="{{$payment->name}}" title="{{$payment->name}}">
                                            <span class="flex-1 mr-3 whitespace-nowrap">{{$payment->name}}</span>
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        
                    </ul>
                </div>
            </div>   
            
            <div class="bank_details my-4 dark:text-gray-300">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="mb-3">
                    <label for="amount" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">المبلغ</label>
                    <input type="number" name="amount" id="amount" value="0" step="0.001" min="1" class="amount shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >
                </div>
                <div class="mb-3">
                    <label for="countries" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">إختر العملة</label>
                    <select id="countries" name="coin_option" class="coin_option bg-gray-50 border border-gray-300 text-gray-900 text-sm  focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @if (count($currencies) > 0)
                            @foreach ($currencies as $currency)
                                <option value="{{$currency->id}}">{{$currency->name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>  
            </div>
            <div class="mb-3">
                <label for="amount2" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">المبلغ الذي سيتم استلامه بالدولار</label>
                <input type="number" id="amount2" disabled value="0" class="amount2 shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light" >
            </div>
            <div class="mb-3">
                <label for="file" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ارفق اثبات التحويل</label>
                <input required type="file" name="image" class="filepond basic-filepond" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
            </div>
            <div class="mb-3">
                <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ملاحظات</label>
                <textarea id="message" rows="4" name="notes" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="أترك ملاحظتك"></textarea>
            </div>
        </form>
    </div>
</div>
<div class="invoice_details hidden" >
    <div class="close_invoice_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto invoice_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
  <!-- Main modal -->
  <div id="staticModal" class="fixed hidden top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full justify-center items-center flex">
    <div modal-backdrop="" class="close_modal bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-1"></div>
      <div class="relative w-full max-w-2xl max-h-full">
          <!-- Modal content -->
          <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
              <!-- Modal header -->
              <div class="rounded-xl modal_loading hidden dark:bg-gray-800" ><div class="lds-ripple"><div></div><div></div></div></div>
              <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-medium text-gray-900 dark:text-white">
                   إدخال القسيمة
                </h3>
                <button type="button" class="close_modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 mr-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="staticModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <form class="p-6 space-y-6" id="card_check_form" action="{{route('user.check_card')}}" autocomplete="off" autocapitalize="false">
                <div>
                    <input type="text" name="card" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="XXXX-XXXX-XXXX-XXXX" >
                </div>
          
                <div class="text-center">
                    <button type="submit" id="check_card" class="w-full md:w-2/4 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800">التحقق من القسيمة</button>
                </div>
            </form>
            
          </div>
      </div>
  </div>
@endsection
@push('js')
<script src="{{asset('assets/js/dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
  <!-- filepond File Upload  Css -->
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-preview.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-encode.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-size.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-file-validate-type.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-edit.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-exif-orientation.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-crop.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-resize.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond-plugin-image-transform.min.js')}}"></script>
  <script src="{{asset('assets/js/filepond/filepond.min.js')}}"></script>
<script>
   (function () { 
    "use strict";
                
    $('html').on('click','.order-wrapper',function(){
        $('.order-more-details').not($(this).next()).slideUp('fast');
        $('.order-more').not($(this).find('.order-more')).removeClass('rotatex-180');
        $(this).next().slideToggle('fast');
        $(this).find('.order-more').toggleClass('rotatex-180');
     });
     $('html').on('keyup','.table_search_users',function(){
        get_full_data(); 
     });

     $('html').on('click','.pagination a',function(e){
        e.preventDefault(); 
        var page = $(this).attr('href').split('page=')[1];
        get_more_data(page);
     });
     function get_full_data(){
        var search = $('.table_search_users').val();
        $.ajax({
            url: "{{route('user.invoices_search')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            search:search,
            },
            success: function(response) {
                if (response.msg == 'warning') {
                    $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-bluess md:p-6 p-4 rounded-xl "> <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span> </div>');
                    
                }else{
                    $('.orders-content').html(response.message);
                }
            }
        });
     }
     function get_more_data(page){
        var search = $('.table_search_users').val();
        $.ajax({
            url: "{{route('user.invoices_search')}}?page="+page,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            search:search,
            },
            success: function(response) {
                if (response.msg == 'warning') {
                    $('.orders-content').html('<div class="intro-y text-center dark:text-white bg-gray-200 dark:bg-bluess md:p-6 p-4 rounded-xl "> <span class="md:text-base text-xs">لايوجد بيانات لعرضها</span> </div>');
                    
                }else{
                    $('.orders-content').html(response.message);
                }
            }
        });
     }
    

    

    $('html').on('click','.show_invoice_details',function(){
        
        $('.invoice_details').removeClass('hidden');
        $('.invoice_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });

        var id = $(this).data('id');
        $('.invoice_details_content').html('<div class="lds-ripple"><div style="border: 4px solid #7a59dd;"></div><div style="border: 4px solid #7a59dd;"></div></div>');
        $.ajax({
            url: "{{route('user.invoice_details')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:id,
            },
            success: function(response) {
            if (response.msg == 'success') {
                setTimeout(function() { 
                    $('.invoice_details_content').html(response.message);
                 
                }, 1000);
            }else{
                setTimeout(function() { 
                    $('.invoice_details_content').html(response.message);
                 
                }, 1000);
            }
                
            },
            error: function(response) {
                
            }
        });
    });
    $('html').on('click','.close_invoice_details',function(){
      
        $('.invoice_details_content').css('transform','translateX(-100%)');
        $('.invoice_details').delay(200).queue(function(next){
            $(this).addClass('hidden').dequeue();
            $('.invoice_details_content').html('');
        });

    });
    //-------upload image
    FilePond.registerPlugin(
    FilePondPluginImagePreview,
    FilePondPluginImageExifOrientation,
    FilePondPluginFileValidateSize,
    FilePondPluginFileEncode,
    FilePondPluginImageEdit,
    FilePondPluginFileValidateType,
    FilePondPluginImageCrop,
    FilePondPluginImageResize,
    FilePondPluginImageTransform
  );

    const SingleElement = document.querySelector('.basic-filepond');
    /* default input */
    const pond = FilePond.create(SingleElement, {
        acceptedFileTypes: ['image/png','image/jpeg','image/jpg','image/webp'],
        fileValidateTypeDetectType: (source, type) =>
            new Promise((resolve, reject) => {
                resolve(type);
            }),
    });
    FilePond.setOptions({
        server: {
            process: '{{ route('upload.store') }}',
            revert: '{{ route('upload.destroy',1) }}', 
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    });

    $('html').on('click','.add_payment',function(){  
        $('.order_details').removeClass('hidden');
        $('.order_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });
    });
    
    if (window.location.href.includes('open_deposit')) {
        $('.order_details').removeClass('hidden');
        $('.order_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });
    }
    $('html').on('click','.close_order_details',function(){
        $('.order_details_content').css('transform','translateX(-100%)');
        $('.order_details').delay(200).queue(function(next){
            $(this).addClass('hidden').dequeue();
        });
    });
    //-------------selected_payment
    $('.selected_payment').on( 'click', function () {
        $('.select_payment_method_btn').removeClass('border-rose-500');
        $('.error_msg').remove();
        var data = $(this).text().trim();
        $(this).closest('div').addClass('hidden');
        $(this).closest('div').prev().find('span').text(data);

        var value = $(this).data('id');
        $('.bank_details').html('');
        $.ajax({
            url: "{{route('user.get_payment_details')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:value,
            },
            success: function(response) {
            if (response.msg == 'success') {
                $('.bank_details').html(response.message);
                calcamount();
            }
                
            },
            error: function(response) {
                
            }
        });
       
    });
    function calcamount(){
        var provider = $('.bank_id').val();
         if (provider) {
            var coin_value = $('.amount').val();
            var coin_option = $('.coin_option').val();
          
  
          $.ajax({
              url: "{{ route('user.calc_amount') }}",
              type: "POST",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              data:{
                "_token": "{{ csrf_token() }}",
                provider:provider,
                coin_value:coin_value,
                coin_option:coin_option,
              },
              success: function(response) {
                $('.amount2').val(response)
              },
              error: function(response) {
                
              }
            });
         }
    }
   
    $("html").on('keyup change click','.amount,.coin_option',function(){
        calcamount();
    });
    $("html").on('submit','#addForm', function(e) {
          e.preventDefault(); 
          $("#saveBtn").attr('disabled', 'disabled');
          var link = $("#addForm").attr('action');
          $('.select_payment_method_btn').removeClass('border-rose-500');
          $('.error_msg').remove();
          $('.modal_loading').fadeIn();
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
              
                    $("#saveBtn").removeAttr('disabled');
                    if (response.msg == 'payment_error') {
                        $('.modal_loading').fadeOut();
                        $('.select_payment_method_btn').addClass('border-rose-500');
                        $('<span class="error_msg text-rose-500 text-sm font-medium">'+response.message+'</span>').insertBefore('.select_payment_method_btn');

                    }else{
                        setTimeout(function() {
                            $('.order_details_content').html('<div class="return_good hidden"><img src="{{asset("assets/images/icons/success.svg")}}" width=""><h4 class="dark:text-gray-100">'+ response.message +'</h4><p class="dark:text-gray-200">جاري تحويلك لصفحة الفواتير</p><div>');
                            $('.return_good').fadeIn('slow');
                            $('.return_good').css('top','40%');
                            setTimeout(function() {
                                window.location.href = "{{route('user.invoices.index')}}";
                            }, 1500);
                        }, 1500);
                    }
              
              },
              error: function(response) {
                 
              }
          });
      });    
    
  })(); 
  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
  $('html').on('click','.show_modal',function(){
    $('#staticModal').toggleClass('hidden');
    });
  
  if (window.location.href.includes('open_voucher')) {
     $('#staticModal').toggleClass('hidden');
  }
  $('html').on('click','.close_modal',function(){
    $('#staticModal').toggleClass('hidden');
  });
  $("html").on('submit','#card_check_form', function(e) {
          e.preventDefault();
          $("#card_check").attr('disabled', 'disabled');
          var link = $("#card_check_form").attr('action');
          $('.modal_loading').fadeIn();
          $('.return_success').remove();
          $('#card_check_form').find('label').hide('slow', function(){ this.remove(); });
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
                setTimeout(function() { 
                    
                    $("#card_check").removeAttr('disabled');
                    if (response.msg == 'empty_card') {

                        $('.modal_loading').fadeOut();
                        $('input[name=card]').addClass('border-red-500').closest('div').append('<label class="block mb-2 text-sm font-medium text-red-600 mt-1">'+ response.message +'</label>');
                   
                    
                    }else if(response.msg == 'invalid_card'){
                        $('.modal_loading').fadeOut();
                        $('input[name=card]').addClass('border-red-500').closest('div').append('<label class="block mb-2 text-sm font-medium text-red-600 mt-1">'+ response.message +'</label>');
                    }else{

                        $('.modal_loading').html('<div class="return_good hidden"><img src="{{asset("assets/images/icons/success.svg")}}" width=""><h4 class="dark:text-gray-100">'+ response.message +'</h4><p class="dark:text-gray-200">جاري تحويلك لصفحة الفواتير</p><div>');
                        $('.return_good').fadeIn('slow');
                        $('.return_good').css('top','40%');
                        setTimeout(function() {
                            window.location.href = "{{route('user.invoices.index')}}";
                        }, 1500);
                        
                    }
                }, 1500);
              },
              error: function(response) {
                 
              }
          });
      });    
</script>
@endpush