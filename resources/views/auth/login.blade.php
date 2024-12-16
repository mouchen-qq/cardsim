@extends('layouts.app')
@section('title','تسجيل الدخول')
@section('content')
<section>
    <div class="">
        <div class="grid md:grid-cols-2 gap-10 h-screen ">
            <div class="bg-indigo-500 rounded-3xl m-5 md:block hidden"></div>
             <div class="m-5 lg:p-20 md:p-18 flex items-center justify-center">
                <div class="w-full">
                    <div class="flex justify-center mb-5">
                        <img src="{{asset('assets/images/'.get_setting('logo'))}}" class="block dark:hidden" alt="Website_logo" style="height: 6rem;">
                        <img src="{{asset('assets/images/'.get_setting('darklogo'))}}" class=" hidden dark:block" alt="Website_logo" style="height: 6rem;">
                    </div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        @php
                            $tempUser = '';
                            $email = Cookie::get('rember_me_email');
                            if ($email) {
                            $tempUser = App\Models\User::where('email',$email)->first();
                            }
                        @endphp
                        @if ($tempUser)
                            
                        <h1 class="font-bold md:text-4xl text-xl mb-10 dark:text-gray-200 text-center">مرحباً بعودتك</h1>
                        <div class="text-center mb-5">
                            <div>
                                <img src="{{ $tempUser->image_url }}" width="80px" class="m-auto rounded-full" alt="user image">
                                <h4 class="text-lg">{{$tempUser->name}}</h4>
                            </div>
                            <div class="not_me">
                                <a href="javascript:void(0)" class="text-xs text-blue-600 underline notMe">ليس انت؟</a>
                            </div>
                            <div class="hidden">
                                <input readonly type="email" name="email" value="{{$email}}" class="form-style" placeholder="الإيميل" id="logemail">
                            </div>
                        </div>

                        @else
                            <p class="mb-7 text-sm font-light text-gray-500 dark:text-gray-400">
                                ليس لديك حساب؟ <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-100">سجل الان</a>
                            </p>
                            <div>
                                @error('email') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class=" bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="الإيميل" required="">
                            </div>

                        @endif
                        
                        <div>
                            @error('password') <span class="text-red-500" role="alert"> {{ $message }} </span> @enderror
                            <input type="password" name="password" id="password" value="{{ old('password') }}" class="bg-white border border-gray-400 text-gray-900 sm:text-sm rounded-lg focus:border-indigo-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" placeholder="كلمة السر" required="">
                        
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                <input name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} aria-describedby="remember" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-primary-600 dark:ring-offset-gray-800">
                                </div>
                                <div class="mr-1 text-sm">
                                <label for="remember" class="text-gray-500 dark:text-gray-300 font-medium">تذكرني</label>
                                </div>
                            </div>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-500 hover:underline dark:text-indigo-100">نسيت كلمة السر؟</a>
                            @endif
                        </div>
                        <div>
                            <input type="submit" name="submit" id="submit" class="mt-5 font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 block w-full p-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="دخول">
                        </div>
                    </form>
                    @if (get_setting('enable_google_sign_in') == 'active')
                        <p class="my-4 text-center dark:text-gray-200">أو</p>
                        <a href="/login/google"
                            class="px-4 py-2 justify-center border flex gap-2 border-slate-200 rounded-lg text-slate-700 hover:border-slate-400 hover:text-slate-900 hover:shadow transition duration-150">
                            <img class="w-6 h-6" src="https://www.svgrepo.com/show/475656/google-color.svg" loading="lazy" alt="google logo">
                            <span class="dark:text-gray-200">دخول عن طريق جوجل</span>
                        </a>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('js')
    <script>
        $('html').on('click', '.notMe', function(e) {
            $.ajax({
                url: '{{route('user_delete_cockies')}}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                success: function(response) {
                    window.location.reload();
                }
            });
            
        });
    </script>
@endpush