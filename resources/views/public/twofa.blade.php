@extends('layouts.app')
@section('title','المصادقة التنائية')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-600 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-24 md:p-18 flex items-center justify-center">
                <div class="w-full text-center">
                    <div class="flex justify-center">
                        <img width="160px" src="{{asset('assets/images/protection.png')}}" alt="">
                    </div>
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">المصادقة التنائية</h1>
                    <span class="block font-medium mb-2 dark:text-white">تم إرسال الرمز للإيميل التالي {{ substr(auth()->user()->email, 0, 5) . '******' . substr(auth()->user()->email,  -2) }}</span>
                  
                    
                    @if (session('resent'))
                    <div class="alert alert-success text-green-700" role="alert">
                        تم إرسال رابط تحقق جديد
                    </div>
                    @endif
                        <form method="POST" autocomplete="off" action="{{ route('2fa.post') }}">
                            @csrf
                            
                            <div>
                                @if(session()->has('error')) <span class="text-red-500" role="alert"> {{ session()->get('error') }} </span> @endif
                                @if(session()->has('success')) <span class="text-green-700" role="alert"> {{ session()->get('success') }} </span> @endif
                             
                                <input type="number" name="code" id="code" value="{{ old('code') }}" class="@if(session()->has('error')) border-red-500 @endif bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="يرجى إدخال الرمز" required="">
                            </div>
                            
                       
                                <button type="submit" class=" flex justify-center px-5 mb-2 py-2.5 mt-4 w-full ml-2 text-white bg-indigo-500 hover:bg-indigo-600 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center ">
                                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
                                      </svg>
                                      التحقق من الرمز</button>
                        </form>

                        <form class="md:flex" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a class="flex justify-center px-5 py-2.5 md:mb-0 mb-2 ml-2 w-full text-white bg-indigo-600 hover:bg-indigo-700 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center" href="{{ route('2fa.resend') }}">
                                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path>
                                  </svg>
                                  إعادة الإرسال؟</a>
                            <button type="submit" class="flex justify-center px-5 py-2.5 w-full text-white bg-gray-800 dark:hover:bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center ">
                                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"></path>
                                  </svg>
                                  تسجيل الخروج</button>
                        </form>
            
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

