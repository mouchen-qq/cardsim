@extends('layouts.app')
@section('title','تفعيل الإيميل')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-600 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-24 md:p-18 flex items-center justify-center">
                <div class="w-full text-center">
                    <div class="flex justify-center">
                        <img width="160px" src="{{asset('assets/images/email_verification.png')}}" alt="">
                    </div>
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">يرجى مراجعة البريد الإلكتروني</h1>
                   
                    <span class="block font-medium dark:text-gray-200">قبل المتابعة، يرجى التحقق من بريدك الإلكتروني للحصول على رابط التحقق.</span>
                    <span class="block font-medium dark:text-gray-200">في حال لم تتوصل بالرابط :</span>
                    
                    @if (session('resent'))
                    <div class="alert alert-success text-green-700" role="alert">
                        تم إرسال رابط تحقق جديد
                    </div>
                    @endif
                        <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                            @csrf
                            <button type="submit" class="flex justify-center px-5 py-2.5 mt-4 mb-2 w-full text-white bg-indigo-500 hover:bg-indigo-600 duration-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm text-center ">
                                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                                  </svg>
                                  أنقر هنا لإعادة الإرسال</button>
                        </form>
                        <form class="d-inline" method="POST" action="{{ route('logout') }}">
                            @csrf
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

