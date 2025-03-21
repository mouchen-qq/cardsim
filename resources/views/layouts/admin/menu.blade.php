<!-- Start::app-sidebar -->
<aside class="app-sidebar" id="sidebar">
@php
  $user = Auth::user();
@endphp
    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{url('/admin')}}" class="header-logo">
          <a href="{{url('/admin')}}" class="header-logo"> 
            <img src="{{asset('assets/images/'.get_setting('darklogo'))}}" style="height:100%" alt="logo" > 
          </a>
        </a>
    </div> 
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar " id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
              <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                  height="24" viewBox="0 0 24 24">
                  <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
              </svg>
            </div>
            <ul class="main-menu">
                <li class="slide"> 
                    <a href="{{route('admin.home')}}" class="side-menu__item">
                        <i class="ri-home-8-line side-menu__icon"></i>
                        <span class="side-menu__label">الرئيسية</span>
                    </a>
                </li>
                
                @if($user->can('view-any', App\Models\Products::class) 
                || $user->can('view-any', App\Models\Cities::class) 
                || $user->can('view-any', App\Models\Company::class) 
                || $user->can('view-any', App\Models\CompanyNotes::class) 
                || $user->can('view-any', App\Models\Products::class)
                || $user->can('productpriced', App\Models\Products::class)
                )
                  <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="ri-shopping-cart-2-line side-menu__icon"></i>
                        <span class="side-menu__label">المنتجات</span>
                        <i class="ri ri-arrow-right-s-line side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        @can('view-any', App\Models\Categories::class)
                        <li class="slide"><a href="{{route('admin.categories.index')}}" class="side-menu__item">التصنيفات</a></li>
                        @endcan
                        @can('view-any', App\Models\Company::class)
                          <li class="slide"><a href="{{route('admin.companies.index')}}" class="side-menu__item">الشركات</a></li>
                        @endcan
                        @can('view-any', App\Models\Products::class)
                          <li class="slide"><a href="{{route('admin.products.index')}}" class="side-menu__item">المنتجات</a></li>
                        @endcan
                        @can('view-any', App\Models\CompanyNotes::class)
                        <li class="slide"><a href="{{route('admin.notes.index')}}" class="side-menu__item">الملاحظات</a></li>
                        @endcan
                        @can('productdata', App\Models\Products::class)
                        <li class="slide"><a href="{{route('admin.productsdata.index')}}" class="side-menu__item">بيانات المنتجات</a></li>
                        @endcan
                        @can('productauto', App\Models\Products::class)
                          <li class="slide"><a href="{{route('admin.product_synclogs')}}" class="side-menu__item">سجل مزامنة المنتجات</a></li>
                        @endcan
                        @can('view-any', App\Models\Cities::class)
                        <li class="slide"><a href="{{route('admin.cities.index')}}" class="side-menu__item">المناطق</a></li>
                        @endcan
                        @can('productpriced', App\Models\Products::class)
                          <li class="slide"><a href="{{route('admin.custom_prices')}}" class="side-menu__item">الأسعار الخاصة</a></l>
                        @endcan
                    </ul>
                </li>
                @endif
                
                @if($user->can('view-any', App\Models\User::class) 
                || $user->can('userviewAny', App\Models\User::class) 
                || $user->can('distviewAny', App\Models\User::class) 
                || $user->can('lastlogin', App\Models\User::class) 
                || $user->can('offlineusers', App\Models\User::class)
                || $user->can('blackuserid', App\Models\User::class)
                )

                <li class="slide has-sub">
                  <a href="javascript:void(0);" class="side-menu__item">
                      <i class="ri-user-3-line side-menu__icon"></i>
                      <span class="side-menu__label">المستخدمين</span>
                      <i class="ri ri-arrow-right-s-line side-menu__angle"></i>
                  </a>
                  <ul class="slide-menu child1">
                    @can('view-any', App\Models\User::class)
                      <li class="slide"><a href="{{route('admin.admins.index')}}" class="side-menu__item">الادمن</a></li>
                    @endcan
                    @can('userviewAny', App\Models\User::class)
                      <li class="slide"><a href="{{route('admin.users.index')}}" class="side-menu__item">المستخدمين</a></li>
                    @endcan
                    @can('distviewAny', App\Models\User::class)
                      <li class="slide"><a href="{{route('admin.distributor.index')}}" class="side-menu__item">الوكلاء</a></li>
                    @endcan
                    @can('lastlogin', App\Models\User::class)
                    <li class="slide"><a href="{{route('admin.users_last_login')}}" class="side-menu__item">سجل الإتصال</a></li>
                    @endcan
                    @can('offlineusers', App\Models\User::class)
                    <li class="slide"><a href="{{route('admin.users_inactive')}}" class="side-menu__item">الأعضاء الخاملين</a></li>
                    @endcan
                    @can('blackuserid', App\Models\User::class)
                    <li class="slide"><a href="{{route('admin.black-user.index')}}" class="side-menu__item">فلترة الطلبات</a></li>
                    @endcan
                  </ul>
                </li>
                @endif
               
                @can('view-any', App\Models\Orders::class)
                <li class="slide">
                  <a href="{{route('admin.orders.index')}}" class="side-menu__item">
                      <i class="ri-apps-2-line side-menu__icon"></i>
                      <span class="side-menu__label">الطلبات</span>
                  </a>
                </li>
                @endcan
                @can('view-any', App\Models\Vouchers::class)
                <li class="slide">
                  <a href="{{route('admin.vouchers.index')}}" class="side-menu__item">
                      <i class="ri-coupon-3-line side-menu__icon"></i>
                      <span class="side-menu__label">قسائم شرائية</span>
                  </a>
                </li>
                @endcan

                @if($user->can('request', App\Models\PaymentMethods::class) 
                || $user->can('view-any', App\Models\Withdrawals::class) 
                || $user->can('view-any', App\Models\PaymentMethods::class) 
                || $user->can('view-any', App\Models\ChargeBalance::class) 
                || $user->can('view-any', App\Models\Currency::class) 
                || $user->can('view-any', App\Models\UsersLogs::class))

                <li class="slide has-sub">
                  <a href="javascript:void(0);" class="side-menu__item">
                      <i class="ri-wallet-3-line side-menu__icon"></i>
                      <span class="side-menu__label">المعاملات 
                         @if (check_new_trans() > 0 || check_new_withdraw() > 0)
                         <b class="w-2 h-2 rounded-full bg-danger inline-block"></b> 
                         @endif 
                        </span>
                      <i class="ri ri-arrow-right-s-line side-menu__angle"></i>
                  </a> 
                  <ul class="slide-menu child1">
                      @can('request', App\Models\PaymentMethods::class)
                      <li class="slide"><a href="{{route('admin.recharge_request')}}" class="side-menu__item">طلبات شحن الرصيد 
                        @if (check_new_trans() > 0)
                        <b class="w-5 h-5 text-center rounded-full mr-2 bg-danger inline-block">{{check_new_trans()}}</b>
                         @endif
                        </a></li>
                      @endcan
                      @can('view-any', App\Models\Withdrawals::class)
                      <li class="slide"><a href="{{route('admin.withdrawals.index')}}" class="side-menu__item">طلبات سحب الأرباح
                       @if (check_new_withdraw() > 0)
                        <b class="w-5 h-5 text-center rounded-full mr-2 bg-danger inline-block">{{check_new_withdraw()}}</b>
                         @endif
                      </a></li>
                      @endcan
                      @can('view-any', App\Models\PaymentMethods::class)
                      <li class="slide"><a href="{{route('admin.payments.index')}}" class="side-menu__item">وسائل الدفع</a></li>
                      @endcan
                      @can('view-any', App\Models\ChargeBalance::class)
                      <li class="slide"><a href="{{route('admin.charge.index')}}" class="side-menu__item">عمليات التعبئة</a></li>
                      @endcan
                      @can('view-any', App\Models\UsersLogs::class)
                      <li class="slide"><a href="{{route('admin.userslogs.index')}}" class="side-menu__item">سجل المعاملات</a></li>
                      @endcan
                      @can('view-any', App\Models\Currency::class)
                      <li class="slide"><a href="{{route('admin.currency.index')}}" class="side-menu__item">العملات</a></li>
                      @endcan
                     
                  </ul>
                </li>
                @endif
                @can('view-any', App\Models\Levels::class)
                <li class="slide">
                  <a href="{{route('admin.levels.index')}}" class="side-menu__item">
                      <i class="ri-fire-line side-menu__icon"></i>
                      <span class="side-menu__label">المستويات</span>
                  </a>
                </li>
                @endif
                @can('view-any', App\Models\Pages::class)
                <li class="slide">
                  <a href="{{route('admin.pages.index')}}" class="side-menu__item">
                      <i class="ri-pages-line side-menu__icon"></i>
                      <span class="side-menu__label">الصفحات</span>
                  </a>
                </li>
                @endcan
                
                 @can('view-any', App\Models\Permissions::class)
                <li class="slide">
                  <a href="{{route('admin.permissions.index')}}" class="side-menu__item">
                      <i class="ri-git-repository-private-line side-menu__icon"></i>
                      <span class="side-menu__label">الصلاحيات</span>
                  </a>
                </li>
                @endcan
                @if($user->can('view-any', App\Models\ApiProvider::class) 
                || $user->can('logs', App\Models\ApiProvider::class) 
                || $user->can('cronjob', App\Models\ApiProvider::class) )


                
                
                <li class="slide has-sub">
                  <a href="javascript:void(0);" class="side-menu__item">
                    <i class="ri-links-line side-menu__icon"></i>
                      <span class="side-menu__label">مزودي الخدمة (API)</span>
                      <i class="ri ri-arrow-right-s-line side-menu__angle"></i>
                  </a> 
                  <ul class="slide-menu child1">
                    @can('view-any', App\Models\ApiProvider::class)     
                      <li class="slide"><a href="{{route('admin.apis-providers.index')}}" class="side-menu__item">مزودي الخدمة</a></li>
                    @endcan
                    @can('logs', App\Models\ApiProvider::class)     
                      <li class="slide"><a href="{{route('admin.apis_providers_logs')}}" class="side-menu__item">سجل العمليات</a></li>
                    @endcan
                    @can('cronjob', App\Models\ApiProvider::class)
                      <li class="slide"><a href="{{route('admin.apis_cron_job_logs')}}" class="side-menu__item">عمليات Cron job </a></li>
                    @endcan
                  </ul>
                </li>
                @endif
                @can('view-any', App\Models\Slider::class)
                <li class="slide">
                  <a href="{{route('admin.sliders.index')}}" class="side-menu__item">
                      <i class="ri-equalizer-line side-menu__icon"></i>
                      <span class="side-menu__label">السلايدر</span>
                  </a>
                </li>
                @endcan
                @can('view-any', App\Models\Alerts::class)
                <li class="slide">
                  <a href="{{route('admin.alerts.index')}}" class="side-menu__item">
                      <i class="ri-notification-3-line side-menu__icon"></i>
                      <span class="side-menu__label">التنبيهات</span>
                  </a>
                </li>
                @endcan
                @can('view-any', App\Models\Settings::class)
                <li class="slide">
                  <a href="{{route('admin.settings.index')}}" class="side-menu__item">
                      <i class="ri-settings-2-line side-menu__icon"></i>
                      <span class="side-menu__label">الإعدادات</span>
                  </a>
                </li>
                @endcan
                
                <!-- Start::slide -->
                
                <!-- End::slide -->
            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                    height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->

<!-- Start::Header -->
<header class="header custom-sticky !top-0 !w-full">
    <nav class="main-header" aria-label="Global">
      <div class="header-content">
        <div class="header-left">
          <!-- Navigation Toggle -->
          <div class="">
            <button type="button" class="sidebar-toggle !w-100 !h-100">
              <span class="sr-only">Toggle Navigation</span>
              <i class="ri-arrow-right-circle-line header-icon"></i>
            </button>
          </div>
          <!-- End Navigation Toggle -->
        </div>
  
        <div class="responsive-logo">
          <a class="responsive-logo-dark" href="{{url('/admin')}}" aria-label="Brand"><img
              src="" alt="logo" class="mx-auto"></a>
          <a class="responsive-logo-light" href="{{url('/admin')}}" aria-label="Brand"><img
              src="{{asset('assets/images/'.get_setting('darklogo'))}}" height="42px" width="42px" alt="logo" class="mx-auto"></a>
        </div>
  
        <div class="header-right">
          <div class="responsive-headernav">
            <div class="header-nav-right">
              <div class="header-theme-mode hidden sm:block" onClick="themeToggle()">
                <a aria-label="anchor" class="hs-dark-mode-active:hidden flex hs-dark-mode group flex-shrink-0 justify-center items-center gap-2 h-[2.375rem] w-[2.375rem] rounded-full font-medium bg-gray-100 hover:bg-gray-200 text-gray-500 align-middle focus:outline-none focus:ring-0 focus:ring-gray-400 focus:ring-offset-0 focus:ring-offset-white transition-all text-xs dark:bg-bgdark dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                  href="javascript:;" data-hs-theme-click-value="dark">
                  <i class="ri-moon-line header-icon"></i>
                </a>
                <a aria-label="anchor" class="hs-dark-mode-active:flex hidden hs-dark-mode group flex-shrink-0 justify-center items-center gap-2 h-[2.375rem] w-[2.375rem] rounded-full font-medium bg-gray-100 hover:bg-gray-200 text-gray-500 align-middle focus:outline-none focus:ring-0 focus:ring-gray-400 focus:ring-offset-0 focus:ring-offset-white transition-all text-xs dark:bg-bgdark dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                  href="javascript:;" data-hs-theme-click-value="light">
                  <i class="ri-sun-line header-icon"></i>
                </a>
              </div>
             
              <div class="header-profile hs-dropdown ti-dropdown" data-hs-dropdown-placement="bottom-right">
                <button id="dropdown-profile" type="button"
                  class="hs-dropdown-toggle ti-dropdown-toggle gap-2 p-0 flex-shrink-0 h-8 w-8 rounded-full shadow-none focus:ring-gray-400 text-xs dark:focus:ring-white/10">
                  <img class="inline-block rounded-full ring-2 ring-white dark:ring-white/10"
                    src="{{asset('assets/images/man.png')}}" alt="Image Description">
                </button>
  
                <div class="hs-dropdown-menu ti-dropdown-menu border-0 w-[20rem]" aria-labelledby="dropdown-profile">
                  <div class="ti-dropdown-header !bg-primary flex">
                    
                  </div>
                  <div class="mt-2 ti-dropdown-divider">
                    <a href="{{route('admin.settings.index')}}" class="ti-dropdown-item">
                      <i class="ti ti-adjustments-horizontal text-lg"></i>
                      الإعدادات
                    </a>
                    <a href="#" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();" class="ti-dropdown-item">
                      <i class="ti ti-logout text-lg"></i>
                      تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden d-none">
                      @csrf
                  </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </header>
  <!-- End::Header -->
