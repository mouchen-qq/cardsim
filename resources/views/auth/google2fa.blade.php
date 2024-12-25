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
                        
                       
                        <div class="flex gap-2 mt-5">
                            <input type="submit" name="submit" id="submit" class="font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 w-full py-2 px-3.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4" value="تحقق">
                            @if (auth()->user()->enable_biometric == 'on')
                            <button type="button" class="login_by_biometric hidden font-semibold duration-300 cursor-pointer dark:hover:bg-gray-600 bg-indigo-500 border hover:opacity-80 border-gray-300 sm:text-sm rounded-lg focus:ring-primary-600 py-2 px-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 text-white dark:focus:ring-blue-500 dark:focus:border-gray-200 mb-4">
                                <svg style="width: 27px" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33"></path>
                                </svg>
                                <img class="invert w-7 h-7" src="https://raw.githubusercontent.com/n3r4zzurr0/svg-spinners/abfa05c49acf005b8b1e0ef8eb25a67a7057eb20/svg-smil/90-ring.svg" alt="">
                            </button>
                            @endif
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
@push('js')
<script src="{{asset('assets/js/detectDevice.js')}}"></script>
    <script>
        if (jQuery.browser.mobile) {
            $('.login_by_biometric').removeClass('hidden');
        }

        const base64String = "{{ auth()->user()->webauthn_id ?? '' }}";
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
                    url: '{{route('ajax_google_check_by_biometric')}}', 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        rawId: arrayBufferToBase64(rawId),
                        email: "{{auth()->user()->email ?? ''}}"
                    },
                    success: function(response) {
                        $(this).removeClass('loading');
                        if (response.status) {
                            window.location.href = '{{route('login')}}';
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