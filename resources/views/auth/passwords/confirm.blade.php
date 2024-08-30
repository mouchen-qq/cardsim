@extends('layouts.app')
@section('title','تأكيد كلمة السر')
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
                    <h1 class="block font-semibold md:text-xl text-lg mb-2 dark:text-gray-200">يرجى تأكيد كلمة السر</h1>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                @error('password') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                                <input type="password" name="password" id="password" value="{{ old('password') }}" class="@error('password') border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الإيميل" required="">

                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-600 border hover:bg-indigo-500 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="تأكيد">

                                @if (Route::has('password.request'))
                                    <a class="text-blue-500" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                   
                       
                       
            
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

