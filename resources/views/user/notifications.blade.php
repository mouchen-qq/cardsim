@extends('layouts.users')

@section('title','الإشعارات')
@push('css')
<link rel="stylesheet" href="{{asset('assets/css/dataTables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/glightbox.min.css')}}">
@endpush
@section('content')
<section>
    
    <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl">
        <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200 ">
            <svg class="w-6 h-6 ml-2 dark:text-gray:300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path>
              </svg>
               جميع الإشعارات</h3>
        <div class="datatables-content">
            <div class="relative">
               <div class="py-5"></div>
                <div class="">
                    <ul>
                        @if (count($notifications) > 0)
                            @foreach ($notifications as $notif)
                                <li class="p-2 border-b  border-gray-300 dark:border-gray-500 last:border-b-0 @if ($notif->read_at == null) bg-gray-50 dark:bg-gray-600 @endif">
                                    <div class="flex items-center">
                                        <div class="relative inline-block shrink-0">
                                            <img class="w-12 h-12 rounded-full" src="{{ $notif->data['image'] }}" alt="Jese Leos image"/>
                                            @if ($notif->data['status'] == 'completed')
                                                <span class="absolute bottom-0 right-0 inline-flex items-center justify-center w-6 h-6 bg-green-500 rounded-full">
                                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M7.493 18.75c-.425 0-.82-.236-.975-.632A7.48 7.48 0 016 15.375c0-1.75.599-3.358 1.602-4.634.151-.192.373-.309.6-.397.473-.183.89-.514 1.212-.924a9.042 9.042 0 012.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 00.322-1.672V3a.75.75 0 01.75-.75 2.25 2.25 0 012.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 01-2.649 7.521c-.388.482-.987.729-1.605.729H14.23c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 00-1.423-.23h-.777zM2.331 10.977a11.969 11.969 0 00-.831 4.398 12 12 0 00.52 3.507c.26.85 1.084 1.368 1.973 1.368H4.9c.445 0 .72-.498.523-.898a8.963 8.963 0 01-.924-3.977c0-1.708.476-3.305 1.302-4.666.245-.403-.028-.959-.5-.959H4.25c-.832 0-1.612.453-1.918 1.227z"></path>
                                                    </svg>
                                                    <span class="sr-only">Message icon</span>
                                                </span>
                                            @else
                                                <span class="absolute bottom-0 right-0 inline-flex items-center justify-center w-6 h-6 bg-red-600 rounded-full">
                                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M15.73 5.25h1.035A7.465 7.465 0 0118 9.375a7.465 7.465 0 01-1.235 4.125h-.148c-.806 0-1.534.446-2.031 1.08a9.04 9.04 0 01-2.861 2.4c-.723.384-1.35.956-1.653 1.715a4.498 4.498 0 00-.322 1.672V21a.75.75 0 01-.75.75 2.25 2.25 0 01-2.25-2.25c0-1.152.26-2.243.723-3.218C7.74 15.724 7.366 15 6.748 15H3.622c-1.026 0-1.945-.694-2.054-1.715A12.134 12.134 0 011.5 12c0-2.848.992-5.464 2.649-7.521.388-.482.987-.729 1.605-.729H9.77a4.5 4.5 0 011.423.23l3.114 1.04a4.5 4.5 0 001.423.23zM21.669 13.773c.536-1.362.831-2.845.831-4.398 0-1.22-.182-2.398-.52-3.507-.26-.85-1.084-1.368-1.973-1.368H19.1c-.445 0-.72.498-.523.898.591 1.2.924 2.55.924 3.977a8.959 8.959 0 01-1.302 4.666c-.245.403.028.959.5.959h1.053c.832 0 1.612-.453 1.918-1.227z"></path>
                                                    </svg>
                                                    <span class="sr-only">Message icon</span>
                                                </span>   
                                            @endif
                                            
                                        </div>
                                        <div class="mr-3 text-sm font-normal">
                                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $notif->data['title'] }}</div>
                                            <div class="text-sm font-normal dark:text-white">{{ $notif->data['data'] }}</div> 
                                            <span class="text-xs font-medium text-blue-600 dark:text-gray-200">{{ $notif->created_at->diffForHumans() }}</span>   
                                        </div>
                                    </div>
                                </li> 
                            @endforeach
                        @else
                            <li>
                                <div class="flex items-center justify-center">
                                    <p class=" text-md font-semibold text-gray-500 dark:text-white">لايوجد إشعارات</p>
                                </div>
                            </li>
                        @endif 
                    </ul>  
                    <div class="py-5 px-4">
                    {{ $notifications->appends($_GET)->links() }}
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