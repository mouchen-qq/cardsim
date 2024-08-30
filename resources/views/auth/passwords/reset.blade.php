@extends('layouts.app')
@section('title','تحديت كلمة السر')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-600 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-24 md:p-18 flex items-center justify-center">
                <div class="w-full text-center">
                    <div class="flex justify-center">
                        <img width="160px" src="{{asset('assets/images/reset_password.png')}}" alt="">
                    </div>
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">تحديت كلمة السر</h1>
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <p class="text-red-500">{{ $error }}</p>
                        @endforeach
                    @endif
                   
             
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input id="email" type="email" class="hidden form-control" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                        <div>
                            @error('password') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="text" name="password" id="password" value="{{ old('password') }}" class="@error('password') border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="كلمة السر الجديدة" required="">
                        </div>
                        <div>
                        
                            <input type="text" name="password_confirmation" id="password-confirmation" class="bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="كلمة السر الجديدة" required="">
                        </div>
                        
                       
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-600 border hover:bg-indigo-500 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="إعادة تعيين">
                        </div>
                    </form>
                    
                  
                       
                       
            
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

