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
                            <input type="text" name="insert_code" id="insert_code" value="{{ old('email') }}" class="@error('email') border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الرمز" required="">
                        </div>
                        
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="تحقق">
                        </div>
                    </form>
                    
                       
                       
            
                </div>
            </div>
        </div>
    </div>
</section>

@endsection