<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@hasSection('title')@yield('title') | @endif {{get_setting('website_title')}}</title>

  <link rel="stylesheet" href="{{asset('assets/css/icofont.min.css')}}">		
  <link rel="stylesheet" href="{{asset('assets/css/aos.css')}}">		
  <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">		
  <link rel="stylesheet" href="{{asset('assets/css/public_style.css')}}">		
  <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">		

    <link rel="shortcut icon" href="{{asset('assets/images/'.get_setting('logo'))}}">
  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

</head>

<body >
  <div class="page_wrapper">
    <!-- Preloader -->
    <div id="preloader" style="display: none;">
      <div id="loader"></div>
    </div>
    
    <!-- Header Start -->
    <header class="">
      <!-- container start -->
      <div class="container">
      	<!-- navigation bar -->
        <nav class="navbar navbar-expand-lg">
          <a class="navbar-brand" href="{{url('/')}}">
            <img src="{{asset('assets/images/'.get_setting('logo'))}}" alt="image">
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
              <!-- <i class="icofont-navigation-menu ico_menu"></i> -->
              <div class="toggle-wrap">
                <span class="toggle-bar"></span>
              </div>
            </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item ">
                <a class="nav-link active" href="{{url('/')}}">الرئيسية</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{url('/')}}#features">من نحن</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{url('/')}}#faq">الأسئلة الشائعة</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{url('/')}}#footer">تواصل معنا</a>
              </li>
              </li>
              <li class="nav-item">
                @if(!Auth::check())
                <a class="nav-link dark_btn" href="{{ route('login') }}">تسجيل الدخول</a>
                @else
                <a class="nav-link dark_btn" href="{{ route('login') }}">لوحة التحكم</a>
                @endif
              </li>
            </ul>
          </div>
        </nav>
        <!-- navigation end -->
      </div>
      <!-- container end -->
    </header>

    @yield('content')

        <!-- Footer-Section start -->
        <footer>
            <div class="top_footer" id="footer">
              <!-- animation line -->
              <div class="anim_line dark_bg">
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
                <span><img src="{{asset('assets/images/anim_line.png')}}" alt="anim_line"></span>
              </div>
                  <!-- container start -->
                <div class="container">
                  <!-- row start -->
                  <div class="row">
                        <!-- footer link 1 -->
                      <div class="col-lg-6 col-md-6 col-12">
                          <div class="abt_side">
                            <div class="logo"> <img src="{{asset('assets/images/'.get_setting('darklogo'))}}" alt="image" style="wi"></div>
                            <ul>
                              <li><a href="#">info@cardsim.net</a></li>
                              <li><a href="#">0090-5367247415</a></li>
                            </ul>
                            <ul class="social_media">
                                <li><a href="#"><i class="icofont-whatsapp"></i></a></li>
                                <li><a href="#"><i class="icofont-telegram"></i></a></li>
                            </ul>
                          </div>
                      </div>
    
                      <!-- footer link 2 -->
                      <div class="col-lg-3 col-md-6 col-12">
                          <div class="links">
                            <h3>روابط خاصة</h3>
                              <ul>
                                <li><a href="{{url('/')}}">الرئيسية</a></li>
                                <li><a href="{{url('/')}}#features">من نحن</a></li>
                                <li><a href="{{url('/')}}#faq">خدماتنا</a></li>
                                <li><a href="{{url('/')}}#footer">الأسئلة الشائعة</a></li>
                              </ul>
                          </div>
                      </div>
    
                      <!-- footer link 3 -->
                      <div class="col-lg-3 col-md-6 col-12">
                        <div class="links">
                          <h3>الصفحات</h3>
                            <ul>
                              <li><a href="/call-us">إتصل بنا</a></li>
                              <li><a href="/order-dist">كيف تصبح وكيل؟</a></li>
                              <li><a href="/privacy-policy">سياسة الخصوصية</a></li>
                              <li><a href="/terms-conditions">الشروط والأحكام</a></li>
                            </ul>
                        </div>
                      </div>
                  </div>
                  <!-- row end -->
              </div>
              <!-- container end -->
            </div>
    
            <!-- last footer -->
            <div class="bottom_footer">
                <!-- container start -->
                <div class="container">
                  <!-- row start -->
                  <div class="row">
                    <div class="col-md-6">
                        <p>2024 © جميع الحقوق محفوظة </p>
                    </div>
                    <div class="col-md-6">
                        <p class="developer_text">تطوير شركة روعة للبرمجيات <a href="https://ru3h.com" target="blank">Ru3h Company</a></p>
                    </div>
                </div>
                <!-- row end -->
                </div>
                <!-- container end -->
            </div>
    
            <!-- go top button -->
            <div class="go_top" style="opacity: 0;">
                <span><img src="{{asset('assets/images/go_top.png')}}" alt="image"></span>
            </div>
        </footer>
        <!-- Footer-Section end -->
    
    
      </div>
    
    
    
      <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
      <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
      <script src="{{asset('assets/js/aos.js')}}"></script>
      <script src="{{asset('assets/js/public.js')}}"></script>
      <script src="//code.tidio.co/t2knshb5mxwbslzbzgf7pe1bhejymjas.js" async></script>
    
    
    </body>
    </html>