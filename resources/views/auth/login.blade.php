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
                        <div class="flex gap-2 mt-5">
                            <input type="submit" name="submit" id="submit" class="font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 w-full py-2 px-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="دخول">
                            @if ($tempUser && $tempUser->enable_biometric == 'on')
                            <button type="button" class="login_by_biometric hidden font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 py-2 px-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4">
                                <svg style="width: 27px" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33"></path>
                                </svg>
                                <img class="invert w-7 h-7" src="https://raw.githubusercontent.com/n3r4zzurr0/svg-spinners/abfa05c49acf005b8b1e0ef8eb25a67a7057eb20/svg-smil/90-ring.svg" alt="">
                            </button>
                            @endif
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

<script src="{{asset('assets/js/detectDevice.js')}}"></script>
    <script>
        if (jQuery.browser.mobile) {
            $('.login_by_biometric').removeClass('hidden');
        }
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


    const base64String = "{{ $tempUser->webauthn_id ?? '' }}";
    function base64ToArrayBuffer(base64) {
        const binaryString = window.atob(base64);
        const len = binaryString.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }
        return bytes.buffer;
    }
    function arrayBufferToBase64(buffer) {
        let binary = '';
        const bytes = new Uint8Array(buffer);
        const len = bytes.byteLength;
        for (let i = 0; i < len; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary);
    }
        
    $('html').on('click', '.login_by_biometric', async function(e) {
        $(this).addClass('loading');
        try {
            
            const challenge = Uint8Array.from('dummy_challenge', c => c.charCodeAt(0)); 
            const userId = Uint8Array.from('user_id', c => c.charCodeAt(0));
        
            
            const options = {
                publicKey: {
                    challenge: challenge,
                    allowCredentials: [
                    { 
                        id:base64ToArrayBuffer(base64String),
                        type: 'public-key',
                        transports: ["internal"]
                        
                    }
                        ],
                    timeout: 60000, 
                    attestation: "direct" 
                }
            };

            const credential = await navigator.credentials.get(options);
            
            if (credential) {
            
                const rawId = credential.rawId;
        
                $.ajax({
                    url: '{{route('ajax_login_by_biometric')}}', 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        rawId: arrayBufferToBase64(rawId),
                        email: "{{$tempUser->email ?? ''}}"
                    },
                    success: function(response) {
                        $(this).removeClass('loading');
                        if (response.status) {
                            location.reload();
                        }else{
                            alert('خطأ')
                        }
                    },
                    error: function(xhr, status, error) {
                        $(this).removeClass('loading');
                
                    }
                });
            }
        } catch (error) {
            console.error("Error creating biometric credential:", error);
            $(this).removeClass('loading');
        }
        
        
    });
    </script>
@endpush