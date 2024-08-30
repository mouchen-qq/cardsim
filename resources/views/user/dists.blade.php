@extends('layouts.users')
@section('title','وكلاؤنا')
@section('content')
<section>
    <h3 class="flex items-center font-semibold text-xl my-3 dark:text-gray-200 "><img class="w-6 h-6 ml-2 invert dark:invert-0" src="{{asset('assets/images/icons/distributor.svg')}}" alt="wallet"> وكلاؤنا</h3>
    <div class="grid md:grid-cols-3 lg:grid-cols-4 xm:grid-cols-5 gap-5">
        @if (count($dist) > 0)
            @foreach ($dist as $item)
                <div class="bg-white dark:bg-gray-800 p-3 rounded-2xl shadow-xl text-center">
                    <img class="m-auto w-20" src="{{asset('assets/images/profile.png')}}" alt="">
                    <h4 class="dark:text-gray-200 font-medium text-md my-2">{{$item->name}}</h4>
                    <p class="dark:text-gray-200 text-sm font-medium mb-2">{{$item->adress}}</p>
                    <a target="_blank" href="https://wa.me/{{$item->phone}}" class="flex mb-2 md:mb-0 add_payment duration-300 md:inline-flex items-center text-white bg-emerald-500 border border-emerald-400 outline-none hover:bg-emerald-400 font-medium rounded-lg text-sm px-2 py-1.5 "><img class="invert w-6 h-6 ml-2" src="{{asset('assets/images/whatsapp.png')}}" alt="">تواصل معه</a>
                </div>
            @endforeach
        @endif
    </div>
</section>
<div class="order_details hidden" >
    <div class="close_order_details fixed left-0 top-0 bottom-0 right-0 z-40 bg-black opacity-30"></div>
    <div style="transform: translateX(-100%);" class="overflow-x-auto order_details_content bg-white duration-200 dark:bg-gray-800 md:p-10 p-4 fixed lg:w-1/3 md:w-2/5 sm:w-2/3 w-4/5  left-0 top-0 bottom-0 z-50 rounded-tr-3xl rounded-br-3xl">
       
    </div>
</div>
@endsection