@extends('layouts.users')
@section('title','سجل العمليات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
@endpush
@section('content')
<section>
    
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200 "><img class="w-6 h-6 ml-2 invert dark:invert-0" src="{{asset('assets/images/icons/money.svg')}}" alt="wallet"> سجل العمليات</h3>
        <div class="datatables-content">
            <div class="relative">
               <div class="py-5"></div>
                <div class="overflow-auto">
                    <table class="w-full text-sm text-right text-gray-500 dark:text-gray-400" id="">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 p-2">
                            <tr class="">
                                <th scope="col" style="padding:10px;text-align:center">رقم العملية</th>
                                <th scope="col" style="padding:10px;text-align:center">القيمة</th>
                                <th scope="col" style="padding:10px;">العملية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($transactions))
                                @php
                                    $count = 1;
                                @endphp
                                @foreach ($transactions as $item)
                                <tr>
                                    <td class="text-center"> {{$item->action_id}}</td>
                                    <td class="text-center">
                                      <span class="text-lg font-medium">
                                        {{p_b_currency($item->amount).currency()}}
                                        @if ($item->action == 'neworder' || $item->action == 'canceldeposit' || $item->action == 'substractsolde')
                                        -
                                        @else
                                        +
                                        @endif
                                      </span>
                                      <div class="block ">
                                        <span class="text-green-600">{{num_s(p_b_currency($item->prev_balance))}}</span>
                                        <span class="text-rose-600">{{num_s(p_b_currency($item->new_balance))}}</span>
                                      </div>
                                    </td>
                                    <td>
                                      <span class="text-primary font-semibold">
                                        @if ($item->action == 'neworder')
                                        طلب جديد
                                      @elseif ($item->action == 'rejectedorder')
                                        تعويض على طلبية
                                      @elseif ($item->action == 'byvoucher')
                                      الشحن بقسيمة
                                      @elseif ($item->action == 'addsolde')
                                      إضافة رصيد
                                      @elseif ($item->action == 'substractsolde')
                                      سحب رصيد
                                      @elseif ($item->action == 'newdeposit')
                                      إيداع جديد
                                      @elseif ($item->action == 'canceldeposit')
                                      إيداع ملغى تم قبوله مسبقا
                                      @elseif ($item->action == 'complteRorder')
                                      طلب مكتمل تم رفضه مسبقا
                                      @endif
                                      </span>
                                      <span class="block text-gray-400">{{$item->created_at}}</span>
                                    </td>
                                  </tr>
                                @endforeach
                            @else
                            <tr>
                                <td colspan="6" class="text-center">لايوجد أي بيانات</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="py-5 px-4">
                    {{ $transactions->appends($_GET)->links() }}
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
<script src="{{asset('assets/js/dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/glightbox.min.js')}}"></script>
<script>
   (function () {
    "use strict";

    
    $('html').on('click','.show_details',function(){
        
        $('.order_details').removeClass('hidden');
        $('.order_details_content').delay(200).queue(function(next){
            $(this).css('transform','translateX(0)').dequeue();
        });

        var id = $(this).data('id');
        $('.order_details_content').html('<div class="lds-ripple"><div style="border: 4px solid #7a59dd;"></div><div style="border: 4px solid #7a59dd;"></div></div>');
        $.ajax({
            url: "{{route('user.order_details')}}",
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
                    $('.order_details_content').html(response.message);
                 
                }, 1000);
            }else{
                setTimeout(function() { 
                    $('.order_details_content').html(response.message);
                 
                }, 1000);
            }
                
            },
            error: function(response) {
                
            }
        });
    });
    $('html').on('click','.close_order_details',function(){
      
        $('.order_details_content').css('transform','translateX(-100%)');
        $('.order_details').delay(200).queue(function(next){
            $(this).addClass('hidden').dequeue();
            $('.order_details_content').html('');
        });

    });
    const table = new DataTable('#data_table',{
      oLanguage: {
     
      sSearch: "",
      "oPaginate": {
        "sPrevious": '<svg class="w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path> </svg>',
        "sNext": '<svg class="w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path> </svg>'
      }
    },
      "iDisplayLength": 10,
      "ordering": false,
      "searching": true,
       "info": false,
       
      buttons: [],
    dom: '<"pdflabel"><"printall">Blfrtip',
    });
    
    $('div.dataTables_length').addClass('hidden');
    $('.dataTables_wrapper .dataTables_filter input').hide();
    $('.table_search_users').on( 'keyup', function () {
        table.search(this.value).draw();
    } );
    $('.selected_option').on( 'click', function () {
        var data = $(this).text().trim();
        $(this).closest('div').addClass('hidden');
        $('.selected_options').text(data);
        if (data != 'الكل') {
            table.search('').column(2).search(data,true).draw();
        }else{
            table.search('').column(2).search('',true).draw();
        }
    } );
  })(); 
  var lightbox1 = GLightbox({
    selector: ".gallery",
	skin: "single",
	draggable: false,
	keyboardNavigation: false,
	touchNavigation: false,
  });
</script>
@endpush