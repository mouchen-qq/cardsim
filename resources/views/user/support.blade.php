@extends('layouts.users')
@section('title','الدعم الفني')
@section('content')
<section>
    <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200 "><img class="w-6 h-6 ml-2 invert dark:invert-0" src="{{asset('assets/images/icons/support.svg')}}" alt="wallet"> الدعم الفني</h3>
    <div class="grid md:grid-cols-4 gap-5">
       <div class="md:col-start-2 col-span-2 text-center">
           <img class="w-3/4 my-8 m-auto" src="{{asset('assets/images/support.png')}}" alt="support">
           <p class="text-md font-medium mb-6 mt-10">إدا كان لديك أي تساؤلات او إستفسارات او تريد تقديم إقتراحات للموقع يمكنك مراسلة فريق الدعم</p>
           <a target="_blank" href="https://wa.me/{{get_setting('whatsapp_number')}}" class="flex mb-2 justify-center add_payment duration-300 md:inline-flex items-center text-white bg-emerald-500 border border-emerald-400 outline-none hover:bg-emerald-400 font-medium rounded-lg text-sm px-2 py-1.5 "><img class="invert w-6 h-6 ml-1" src="{{asset('assets/images/whatsapp.png')}}" alt="whatsapp"> عن طريق الواتساب</a>
           <a target="_blank" href="https://t.me/{{get_setting('telegram_number')}}" class="flex mb-2 justify-center add_payment duration-300 md:inline-flex items-center text-white bg-blue-500 border border-blue-400 outline-none hover:bg-blue-400 font-medium rounded-lg text-sm px-2 py-1.5 "><img class="invert w-6 h-6 ml-1" src="{{asset('assets/images/telegram.png')}}" alt="whatsapp"> عن طريق التلجرام</a>
        </div>
    </div>
</section>
<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
@endsection