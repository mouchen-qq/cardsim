@extends('layouts.admin')

@section('content')


@can('pageshow', App\Models\Pages::class)

<!-- Start::row-1 -->
<div class="grid grid-cols-12 gap-x-5">
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-primary/10">
                          <svg class="text-white svg1" height="24px" width="24px" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                            </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">المبيعات</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white">${{round($totalsalles,3)}}</span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-secondary/10">
                          <svg class="text-white svg2" height="24px" width="24px" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                            </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">الأرباح</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white">${{round($totalrevenues,3)}}</span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-danger/10">
                          <svg class="text-white svg3" height="24px" width="24px" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                            </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">رصيد العملاء</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white"> ${{round($transcompleted,3)}} </span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-success/10">
                          <svg class="text-white svg6" height="24px" width="24px" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                            </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">الطلبات المكتملة</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white"> {{$totalorders}} </span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-info/10">
                          <svg xmlns="http://www.w3.org/2000/svg" class="fill-white svg5" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#000000">
                              <path d="M0,0h24v24H0V0z" fill="none"></path>
                              <g>
                                  <path
                                      d="M19.5,3.5L18,2l-1.5,1.5L15,2l-1.5,1.5L12,2l-1.5,1.5L9,2L7.5,3.5L6,2v14H3v3c0,1.66,1.34,3,3,3h12c1.66,0,3-1.34,3-3V2 L19.5,3.5z M15,20H6c-0.55,0-1-0.45-1-1v-1h10V20z M19,19c0,0.55-0.45,1-1,1s-1-0.45-1-1v-3H8V5h11V19z"
                                  ></path>
                                  <rect height="2" width="6" x="9" y="7"></rect>
                                  <rect height="2" width="2" x="16" y="7"></rect>
                                  <rect height="2" width="6" x="9" y="10"></rect>
                                  <rect height="2" width="2" x="16" y="10"></rect>
                              </g>
                          </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">المنتجات</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white"> {{$products}} </span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 xxxl:col-span-2 md:col-span-4">
      <div class="box">
          <div class="box-body">
              <div class="flex space-x-4 rtl:space-x-reverse">
                  <div class="flex items-center justify-center ecommerce-icon px-0">
                      <span class="rounded-sm p-4 bg-warning/10">
                          <svg xmlns="http://www.w3.org/2000/svg" class="fill-white svg4" height="24px" viewBox="0 0 24 24" width="24px" fill="#000000">
                              <path d="M0 0h24v24H0V0z" fill="none"></path>
                              <path
                                  d="M16.5 3c-1.74 0-3.41.81-4.5 2.09C10.91 3.81 9.24 3 7.5 3 4.42 3 2 5.42 2 8.5c0 3.78 3.4 6.86 8.55 11.54L12 21.35l1.45-1.32C18.6 15.36 22 12.28 22 8.5 22 5.42 19.58 3 16.5 3zm-4.4 15.55l-.1.1-.1-.1C7.14 14.24 4 11.39 4 8.5 4 6.5 5.5 5 7.5 5c1.54 0 3.04.99 3.57 2.36h1.87C13.46 5.99 14.96 5 16.5 5c2 0 3.5 1.5 3.5 3.5 0 2.89-3.14 5.74-7.9 10.05z"
                              ></path>
                          </svg>
                      </span>
                  </div>
                  <div class="">
                      <div class="mb-2">الشركات</div>
                      <div class="text-gray-500 dark:text-white/70 mb-1 text-xs"><span class="text-gray-800 font-semibold text-xl leading-none align-bottom dark:text-white"> {{$company}} </span></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
<div class="grid grid-cols-12 gap-x-5">
  <div class="col-span-12 lg:col-span-12 xxl:col-span-6">
      <div class="box">
          <div class="box-header">
              <div class="flex">
                  <h5 class="box-title my-auto">المبيعات <span class="text-sm text-gray-400 dark:text-white/80">/ {{date('Y')}}</span></h5>
                 
              </div>
          </div>
          <div class="box-body">
              <ul class="flex flex-wrap sm:space-x-6 sm:rtl:space-x-reverse">
                  <li>
                      <p class="inline-flex items-center">
                          <span class="block w-3 h-3 rounded-full ltr:mr-2 rtl:ml-2 border-4 border-gray-200 pointer-events-none"></span>
                          <span class="flex items-center">
                              <span class="text-2xl text-gray-800 dark:text-white font-semibold ltr:mr-2 rtl:ml-2 pointer-events-none">${{num_k_format($sumtotal)}}</span> <span class="text-sm text-gray-400 dark:text-white/80">/ المبيعات</span>
                          </span>
                      </p>
                  </li>
                  <li>
                      <p class="inline-flex items-center">
                          <span class="block w-3 h-3 rounded-full ltr:mr-2 rtl:ml-2 border-4 border-primary pointer-events-none"></span>
                          <span class="flex items-center">
                              <span class="text-2xl text-gray-800 dark:text-white font-semibold ltr:mr-2 rtl:ml-2 pointer-events-none">${{num_k_format($sumprofit)}}</span> <span class="text-sm text-gray-400 dark:text-white/80">/ الارباح</span>
                          </span>
                      </p>
                  </li>
              </ul>
              <div id="salesOverview" style="min-height: 315px;">
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 lg:col-span-6 xxl:col-span-3">
      <div class="box">
          <div class="box-header">
              <div class="flex">
                  <h5 class="box-title my-auto">أفضل المستخدمين </h5>
              </div>
          </div>
          <div class="box-body">
              <ul class="flex flex-col">
                  @if (count($topusers) > 0)
                      @foreach ($topusers as $topuser)
                      <li class="px-0 pt-0 ti-list-group border-0 text-gray-800 dark:text-white">
                          <a href="javascript:void(0);" class="flex justify-between items-center w-full">
                              <div class="flex space-x-3 rtl:space-x-reverse w-full">
                                  <img class="avatar avatar-sm rounded-full" src="{{asset('assets/images/profile.png')}}" alt="Image Description" />
                                  <div class="flex w-full">
                                      <div class="block my-auto">
                                          <p class="block text-sm font-semibold text-gray-800 hover:text-gray-900 my-auto dark:text-white dark:hover:text-gray-200">{{$topuser->name}}</p>
                                      </div>
                                  </div>
                              </div>
                              <div class=""><span class="text-sm font-medium">{{round($topuser->users_sum,3)}}$</span></div>
                          </a>
                      </li>
                      @endforeach
                  @endif
                  
                
              </ul>
          </div>
      </div>
  </div>
  <div class="col-span-12 lg:col-span-6 xxl:col-span-3">
      <div class="box">
          <div class="box-header">
              <div class="flex">
                  <h5 class="box-title my-auto">الاكتر مبيعا</h5>
              </div>
          </div>
          <div class="box-body">
              <ul class="flex flex-col">
                  @if (count($topproducts) > 0)
                      @foreach ($topproducts as $topproduct)
                      <li class="px-0 pt-0 ti-list-group border-0 text-gray-800 dark:text-white">
                          <a href="javascript:void(0);" class="flex justify-between items-center w-full">
                              <div class="flex space-x-3 rtl:space-x-reverse w-full">
                                  <img class="avatar avatar-sm rounded-sm" src="{{$topproduct->company->image_url}}" alt="Image Description" />
                                  <div class="flex w-full">
                                      <div class="block my-auto">
                                          <p class="block text-sm font-semibold text-gray-800 hover:text-gray-900 my-auto dark:text-white dark:hover:text-gray-200">{{$topproduct->name}}</p>
                                      </div>
                                  </div>
                              </div>
                              <div class=""><span class="text-sm font-medium">{{round($topproduct->products_sum,3)}}$</span></div>
                          </a>
                      </li>
                      @endforeach
                  @endif
              
              </ul>
          </div>
      </div>
  </div>
</div>


@endcan

<!-- End::row-2 -->
@endsection
@push('js')
<script src="{{asset('assets/js/apexcharts.min.js')}}"></script>
<script>
    
/*  sales overview chart */
var options = {
  series: [
    {
      name: "الأرباح",
      data: [{{$allprofits}}],
    },
    {
      name: "المبيعات",
      data: [{{$allsales}}],
    },
  ],
  chart: {
    animations: {
      enabled: false,
    },
    height: 300,
    type: "bar",
    zoom: {
      enabled: false,
    },
    toolbar: {
      show: false,
    },
  },
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: "55%",
      endingShape: "rounded",
      borderRadius: 5,
    },
  },
  dataLabels: {
    enabled: false,
  },
  legend: {
    show: false,
  },
  stroke: {
    show: true,
    width: 3,
    colors: ["transparent"],
  },
  grid: {
    borderColor: "rgba(107 ,114 ,128,0.1)",
  },
  colors: ["rgb(90,102,241)", "rgb(203,213,225)"],
  yaxis: {
    title: {
      style: {
        color: "#adb5be",
        fontSize: "14px",
        fontFamily: "Inter, sans-serif",
        fontWeight: 600,
        cssClass: "apexcharts-yaxis-label",
      },
    },
    labels: {
      style: {
        colors: "rgb(107 ,114 ,128)",
        fontSize: "12px",
      },
      formatter: function (y) {
        return y.toFixed(0) + "";
      },
    },
  },
  xaxis: {
    type: "month",
    categories: [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ],
    axisBorder: {
      show: true,
      color: "rgba(119, 119, 142, 0.05)",
      offsetX: 0,
      offsetY: 0,
    },
    axisTicks: {
      show: true,
      borderType: "solid",
      color: "rgba(119, 119, 142, 0.05)",
      width: 6,
      offsetX: 0,
      offsetY: 0,
    },
    labels: {
      rotate: -90,
      style: {
        colors: "rgb(107 ,114 ,128)",
        fontSize: "12px",
      },
    },
  },
};
var chart = new ApexCharts(document.querySelector("#salesOverview"), options);
chart.render();

/* basic chart */
var options = {
  series: [
    {
      data: [400, 470, 540, 690, 1100, 1380],
    },
  ],
  chart: {
    type: "bar",
    height: 370,
    toolbar: {
      show: false,
    },
  },
  fill: {
    type: "gradient",
    gradient: {
      shadeIntensity: 1,
      opacityFrom: 0.7,
      opacityTo: 1,
      colorStops: [
        {
          offset: 0,
          color: "#60a5fa",
          opacity: 1,
        },
        {
          offset: 100,
          color: "#5a66f1",
          opacity: 1,
        },
      ],
    },
  },
  plotOptions: {
    bar: {
      borderRadius: 4,
      horizontal: true,
    },
  },
  colors: ["#5e76a6"],
  grid: {
    borderColor: "transparent",
  },
  dataLabels: {
    enabled: false,
  },
  xaxis: {
    categories: [
      "Facebook",
      "Instagram",
      "Dribble",
      "Twitter",
      "Chrome",
      "Pininterest",
    ],
    labels: {
      show: true,
      style: {
        colors: "#adb5be",
        fontSize: "11px",
        fontWeight: 600,
        cssClass: "apexcharts-xaxis-label",
      },
    },
  },
  yaxis: {
    labels: {
      show: true,
      style: {
        colors: "#adb5be",
        fontSize: "11px",
        fontWeight: 600,
        cssClass: "apexcharts-yaxis-label",
      },
    },
  },
};
</script>
@endpush