@extends('layouts.public')
@section('content')

    <!-- Banner-Section-Start -->
    <section class="banner_section " > 
      <!-- container start -->
      <div class="container">
      	<!-- vertical animation line -->
        <div class="anim_line">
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
        <!-- row start -->
        <div class="row">
          <div class="col-lg-6 col-md-12 aos-init" data-aos="fade-right" data-aos-duration="1500">
          	<!-- banner text -->
            <div class="banner_text">
              <!-- h1 -->
              <h1><span>كارد سيم </span>منصة دفع إلكتروني</h1>
              <!-- p -->
              <p>اشحن برامجك وتطبيقاتك أينما كنت وفي أي وقت
              </p>
            </div>
            <!-- app buttons -->
            <ul class="app_btn">
             @if(!Auth::check())
                <li>
                  <a href="{{ route('login') }}">تسجيل الدخول</a>
                </li>
              @else
                <li>
                  <a href="{{ route('login') }}">لوحة التحكم</a>
                </li>
              @endif
              <li>
                <a href="#features">معرفة المزيد</a>
              </li>
            </ul>

          </div>

          <!-- banner slides start -->
          <div class="col-lg-6 col-md-12 aos-init" data-aos="fade-in" data-aos-duration="1500">
            <img width="100%" src="https://panda.axiomthemes.com/wp-content/uploads/2021/11/image-1-copyright.svg" alt="">
           
          </div>
          <!-- banner slides end -->

        </div>
        <!-- row end -->
      </div>
      <!-- container end -->
    </section>
    <!-- Banner-Section-end -->
    <!-- Features-Section-Start -->
    <section class="row_am features_section" id="features">
      <!-- container start -->
      <div class="container">
        <div class="section_title aos-init mb-5" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
          <!-- h2 -->
          <h2><span>خدماتنا</span> مايجعلنا أفضل!</h2>
          <!-- p -->
          <p>
		  
          </p>
        </div>
        <div class="features_block">
          <div class="row">
          <div class="col-md-3">
              <div class="feature_box aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
                  <div class="image">
                    <img src="{{asset('assets/images/secure_data.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <h4>تسليم فوري</h4>
                    <p></p>
                  </div>
              </div>
          </div>

          <div class="col-md-3">
              <div class="feature_box aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
                  <div class="image">
                    <img src="{{asset('assets/images/secure_data.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <h4>أفضل الأسعار</h4>
                    <p>
                    </p>
                  </div>
              </div>
          </div>

          <div class="col-md-3">
              <div class="feature_box aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
                  <div class="image">
                    <img src="{{asset('assets/images/secure_data.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <h4>طرق دفع مختلفة</h4>
                    <p></p>
                  </div>
              </div>
          </div>

          <div class="col-md-3">
              <div class="feature_box aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
                  <div class="image">
                    <img src="{{asset('assets/images/secure_data.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <h4>ضمان الإستلام</h4>
                    <p></p>
                  </div>
              </div>
          </div>
        </div>

        </div>
      </div>
      <!-- container end -->
    </section>
    <!-- Features-Section-end -->

    <!-- About-App-Section-Start -->
    <section class="row_am about_app_section" id="about">
      <!-- container start -->
      <div class="container">
      	<!-- row start -->
        <div class="row">
          <div class="col-lg-6">
            <div class="aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">
              <img  width="100%" src="https://panda.axiomthemes.com/wp-content/uploads/2021/11/image-1-copyright.svg" alt="">
            </div>

          </div>
          <div class="col-lg-6">

          	<!-- about text -->
            <div class="about_text">
              <div class="section_title aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100">

              	<!-- h2 -->
                <h2><span>من نحن</span></h2>

                <!-- p -->
                <p>متجر كارد سيم هو متجر رائد في مجال المنتجات الرقمية المهمة في العالم الرقمي، والتي تحتاجها فئة كبيرة من الناس. المكان المناسب لكل من يبحث عن حلول رقمية في عدة مجالات . متخصصون في بيع المنتجات الرقمية المختلفة، مثل اشتراكات الألعاب الأكثر انتشاراً وشعبيةً، واشتراكات المشاهدة لأكثر المنصات شهرةً وبطاقات رقمية متنوعة، وغيرها من المنتجات التي تبحث عنها.
                </p>
              </div>

              <!-- UL -->
              <ul class="app_statstic aos-init" id="counter" data-aos="fade-in" data-aos-duration="1500">
                <li>
                  <div class="icon">
                    <img src="{{asset('assets/images/download.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <p><span class="counter-value" data-count="17">17</span><span>K+</span></p>
                    <p>الطلبات</p>
                  </div>
                </li>
                <li>
                  <div class="icon">
                    <img src="{{asset('assets/images/followers.png')}}" alt="image">
                  </div>
                  <div class="text">
                    <p><span class="counter-value" data-count="120">120</span><span>+</span></p>
                    <p>المستخدمين</p>
                  </div>
                </li>
              
              </ul>
              <!-- UL end -->
              @if(!Auth::check())
              <a href="{{ route('register') }}" class="btn puprple_btn aos-init" data-aos="fade-in" data-aos-duration="1500">إنشاء حساب</a>
              @endif
            </div>
          </div>
        </div>
        <!-- row end -->
      </div>
      <!-- container end -->
    </section>
    <!-- About-App-Section-end -->

    <!-- FAQ-Section start -->
    <section class="row_am faq_section" id="faq">
      <!-- container start -->
      <div class="container">
        <div class="section_title aos-init" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="300">
          <!-- h2 -->
          <h2><span>الاسئلة الشائعة</span></h2>
          <!-- p -->
          <p>
		  
		  </p>
        </div>
        <!-- faq data -->
        <div class="faq_panel aos-init" data-aos="fade-up" data-aos-duration="1500"> 
          <div class="accordion" id="accordionExample">
            <div class="card" >
              <div class="card-header" id="headingOne">
                <h2 class="mb-0">
                  <button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false">
                  	<i class="icon_faq icofont-plus"></i>كيف أستلم طلبي وكم يستغرق وصوله ؟</button>
                </h2>
              </div>
              <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample" style="">
                <div class="card-body">
                  <p>سيصل طلبك بشكل فوري في صفحة الطلب وسيصل أيضاً على الواتس اب اذا احتاج الأمر , بعض الطلبات تحتاج للتأكيد من طرفنا ، تستغرق عادة من 10 دقائق الى ساعة .
                  </p>
                </div>
              </div>
            </div>
            <div class="card" >
              <div class="card-header" id="headingTwo">
                <h2 class="mb-0">
                  <button type="button" class="btn btn-link active" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"><i class="icon_faq icofont-minus"></i>ما هي طرق الدفع المتوفرة ؟</button>
                </h2>
              </div>
              <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionExample" style="">
                <div class="card-body">
                  <p>طرق الدفع المتوفرة حالياً : المحافظ الالكترونية ، مكاتب صرافة وحوالات ، ويسترن يونيون ، تحويل هرم , سيريتل كاش , MTN كاش ، باي بال ، تحويل بنكي .
                  </p>
                </div>
              </div>
            </div>
            <div class="card" >
              <div class="card-header" id="headingThree">
                <h2 class="mb-0">
                  <button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree"><i class="icon_faq icofont-plus"></i>كيف أشتري ؟
                  </button>
                </h2>
              </div>
              <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                <div class="card-body">
                  <p>أولاً : عليك تسجيل الدخول ثانياً : اختر المنتج الذي تود شراؤه ثالثاً : قم بتحديد الكمية المطلوبة رابعاً : ضع الايدي المطلوب خامساً : اضغط شراء الطلب

                  </p>
                </div>
              </div>
            </div>
            <div class="card" >
              <div class="card-header" id="headingFour">
                <h2 class="mb-0">
                  <button type="button" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour"><i class="icon_faq icofont-plus"></i>كيف أتواصل معكم ؟
                   </button>
                </h2>
              </div>
              <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                <div class="card-body">
                  <p>تستطيع التواصل مع خدمة العملاء على الواتساب في أي وقت على الرقم : 
				  
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- container end -->
    </section>
    <!-- FAQ-Section end -->
@endsection