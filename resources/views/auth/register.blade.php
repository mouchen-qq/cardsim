@extends('layouts.app')
@section('title','إنشاء حساب')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-600 rounded-3xl m-5 md:block hidden"></div>
            <div class="m-5 lg:p-20 md:p-18 flex items-center justify-center">
                <div class="w-full">
                    <div class="flex justify-center mb-3">
                        <img src="{{asset('assets/images/'.get_setting('logo'))}}" class="block dark:hidden" alt="Website_logo" style="height: 6rem;">
                        <img src="{{asset('assets/images/'.get_setting('darklogo'))}}" class=" hidden dark:block" alt="Website_logo" style="height: 6rem;">
                    </div>
                    <h1 class="font-bold md:text-4xl text-2xl mb-2 dark:text-gray-200">مرحبا بك!</h1>
                    <p class="mb-7 text-sm font-light text-gray-500 dark:text-gray-400">
                        لديك حساب مسبقا؟ <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-100">دخول</a>
                    </p>
                    @if (get_setting('enable_sign_in') == 'active')
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div>
                            @error('name')<span class="text-red-500" role="alert">{{ $message }}</span>@enderror
                            <input type="text" name="name" value="{{old('name')}}" id="name" class="@error('name') !border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الإسم الكامل" required="">
                      
                        </div>
                        <div>
                            @error('email') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="email" name="email" value="{{old('email')}}" id="email" class="@error('email') !border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الإيميل" required="">
                        </div>
                        <div>
                            @error('phone') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="number" name="phone" value="{{old('phone')}}" id="phone" class="@error('phone') !border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الهاتف" required="">
                        </div>
                        <div>
                            @error('adress') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="text" name="adress" value="{{old('adress')}}" id="adress" class="@error('adress') !border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="العنوان" required="">
                        </div>
                        <div>
                            @error('password')<span class="text-red-500" role="alert">{{ $message }}</span>@enderror
                            <input type="password" name="password" id="password" class="@error('password') !border-red-500 @enderror bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="كلمة السر" required="">
                            
                        </div>
                        <div>
                            @error('password_confirmation')<span class="text-red-500" role="alert">{{ $message }}</span>@enderror
                            <input type="password" name="password_confirmation" id="confirmpass" class="bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="إعادة كلمة السر" required="">
                        </div>
                         <div class="flex" style="direction: ltr">
                            <button style="width: 150px" class="z-10 font-poppins text-md items-center py-2.5 px-4 font-medium text-center text-gray-900 bg-gray-100 border border-gray-300 rounded-s-lg dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700 dark:text-white dark:border-gray-600" type="button">
                                {{ get_captcha() }}
                            </button>
                            <div class="relative w-full">
                                <input  type="search" id="search-dropdown" name="simple_captcha" class="@error('simple_captcha') !border-red-500 @enderror block p-2.5 w-full z-20 text-md text-gray-900 bg-gray-50 rounded-e-lg border-s-gray-50 border-s-2 border border-gray-300 focus:ring-blue-500 focus:border-indigo-600 dark:bg-gray-700 dark:border-s-gray-700  dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-blue-500" placeholder="ضع إجابتك هنا"  />
                            </div>
                        </div>
                        @error('simple_captcha')<span class="text-red-500 block" role="alert">{{ $message }}</span>@enderror
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-600 hover:bg-indigo-500 border border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="إنشاء حساب">
                        </div>
                    

                    </form>
                    @else
                        <h4 class="dark:text-gray-200">التسجيل غير متاح حاليا</h4>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</section> 
 
@endsection

