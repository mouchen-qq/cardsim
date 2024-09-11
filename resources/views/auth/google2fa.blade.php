@extends('layouts.app')
@section('title','المصادقة التنائية')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-500 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-24 md:p-18 flex items-center justify-center">
                <div class="w-full text-center">
                    <div class="flex justify-center">
                        <img width="160px" src="{{asset('assets/images/protection.png')}}" alt="">
                    </div>
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">Google Authenticator</h1>
                    
                    <form method="POST" action="{{ route('google.check') }}">
                        @csrf
                        <div>
                            <label for="insert_code">يرجى إدخال الرمز</label>
                            @if (session('error'))
                                <div class="text-red-500" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif 
                            <input type="number" name="insert_code" id="insert_code" value="{{ old('email') }}" class="@error('email') border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الرمز" required="">
                        </div>
                        
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="تحقق">
                        </div>
                    </form>
                    <form class="md:flex" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex justify-center px-5 py-2.5 w-full text-white bg-gray-800 dark:hover:bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 duration-30 font-medium rounded-lg text-sm text-center ">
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