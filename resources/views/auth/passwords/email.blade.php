@extends('layouts.app')
@section('title','إستعادة كلمة السر')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-600 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-24 md:p-18 flex items-center justify-center">
                <div class="w-full text-center">
                    <div class="flex justify-center">
                        <img width="160px" src="{{asset('assets/images/mail_password.png')}}" alt="">
                    </div>
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">إستعادة كلمة السر</h1>
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div>
                            @error('email') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="@error('email') border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الإيميل" required="">
                        </div>
                        
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-600 border hover:bg-indigo-500 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="إستعادة">
                        </div>
                    </form>
                    
                    @if (session('resent'))
                    <div class="alert alert-success text-green-700" role="alert">
                        تم إرسال رابط تحقق جديد
                    </div>
                    @endif
                       
                       
            
                </div>
            </div>
        </div>
    </div>
</section>

@endsection