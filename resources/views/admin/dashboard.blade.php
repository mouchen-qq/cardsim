@extends('layouts.admin')

@section('content')

<div class="grid grid-cols-12 gap-2 good">
    <div class="col-span-12 md:col-span-6 xxl:col-span-3">
        <div class="box overflow-hidden">
            <div class="box-body">
                <div class="flex">
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <div class="avatar p-2 rounded-sm bg-primary/10">
                            <svg class="fill-primary" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                                <path
                                    class="fill-primary"
                                    d="M9,10h2.5c0.276123,0,0.5-0.223877,0.5-0.5S11.776123,9,11.5,9H10V8c0-0.276123-0.223877-0.5-0.5-0.5S9,7.723877,9,8v1c-1.1045532,0-2,0.8954468-2,2s0.8954468,2,2,2h1c0.5523071,0,1,0.4476929,1,1s-0.4476929,1-1,1H7.5C7.223877,15,7,15.223877,7,15.5S7.223877,16,7.5,16H9v1.0005493C9.0001831,17.2765503,9.223999,17.5001831,9.5,17.5h0.0006104C9.7765503,17.4998169,10.0001831,17.276001,10,17v-1c1.1045532,0,2-0.8954468,2-2s-0.8954468-2-2-2H9c-0.5523071,0-1-0.4476929-1-1S8.4476929,10,9,10z M21.5,12H17V2.5c0.000061-0.0875244-0.0228882-0.1735229-0.0665283-0.2493896c-0.1375732-0.2393188-0.4431152-0.3217773-0.6824951-0.1842041l-3.2460327,1.8603516L9.7481079,2.0654297c-0.1536865-0.0878906-0.3424072-0.0878906-0.4960938,0l-3.256897,1.8613281L2.7490234,2.0664062C2.6731567,2.0227661,2.5871582,1.9998779,2.4996338,1.9998779C2.2235718,2.000061,1.9998779,2.223938,2,2.5v17c0.0012817,1.380188,1.119812,2.4987183,2.5,2.5H19c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-6.5006104C21.9998169,12.2234497,21.776001,11.9998169,21.5,12z M4.5,21c-0.828064-0.0009155-1.4990845-0.671936-1.5-1.5V3.3623047l2.7412109,1.5712891c0.1575928,0.0872192,0.348877,0.0875854,0.5068359,0.0009766L9.5,3.0761719l3.2519531,1.8583984c0.157959,0.0866089,0.3492432,0.0862427,0.5068359-0.0009766L16,3.3623047V19c0.0008545,0.7719116,0.3010864,1.4684448,0.7803345,2H4.5z M21,19c0,1.1045532-0.8954468,2-2,2s-2-0.8954468-2-2v-6h4V19z"
                                ></path>
                            </svg>
                        </div>
                        <h6 class="text-lg font-medium text-gray-800 mb-2 dark:text-white my-auto">المبيعات / اليوم</h6>
                    </div>
                </div>
                <div class="mt-2">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{round($orders->sum('total'),3)}}$</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-span-12 md:col-span-6 xxl:col-span-3">
        <div class="box overflow-hidden">
            <div class="box-body">
                <div class="flex">
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <div class="avatar p-2 rounded-sm bg-secondary/10">
                            <svg class="fill-secondary" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                                <path
                                    class="fill-secondary"
                                    d="M9.5,7h7C16.776123,7,17,6.776123,17,6.5S16.776123,6,16.5,6h-7C9.223877,6,9,6.223877,9,6.5S9.223877,7,9.5,7z M7.5,11h9c0.276123,0,0.5-0.223877,0.5-0.5S16.776123,10,16.5,10h-9C7.223877,10,7,10.223877,7,10.5S7.223877,11,7.5,11z M20.5,2H3.4993896C3.2234497,2.0001831,2.9998169,2.223999,3,2.5v19c-0.000061,0.1124268,0.0378418,0.2216187,0.1074829,0.3098755c0.1710205,0.2167358,0.4853516,0.2537231,0.7020874,0.0827026l2.8652344-2.2617188l2.3583984,1.7695312c0.1777954,0.1328125,0.421814,0.1328125,0.5996094,0L12,19.625l2.3671875,1.7753906c0.1777954,0.1328125,0.421814,0.1328125,0.5996094,0l2.3583984-1.7695312l2.8652344,2.2617188C20.2785034,21.9623413,20.3876343,22.0002441,20.5,22h0.0006104C20.7766113,21.9998169,21.0001831,21.7759399,21,21.5V2.4993896C20.9998169,2.2234497,20.776001,1.9998169,20.5,2z M20,20.46875l-2.3574219-1.8613281c-0.0882568-0.069519-0.1972656-0.1072998-0.3095703-0.1074219c-0.1080933-0.000061-0.2132568,0.0349121-0.2998047,0.0996094L14.6669922,20.375l-2.3671875-1.7753906c-0.1777954-0.1328125-0.421814-0.1328125-0.5996094,0L9.3330078,20.375l-2.3662109-1.7753906c-0.1817017-0.1348877-0.4311523-0.1317139-0.609375,0.0078125L4,20.46875V3h16V20.46875z M7.5,15h9c0.276123,0,0.5-0.223877,0.5-0.5S16.776123,14,16.5,14h-9C7.223877,14,7,14.223877,7,14.5S7.223877,15,7.5,15z"
                                ></path>
                            </svg>
                        </div>
                        <h6 class="text-lg font-medium text-gray-800 mb-2 dark:text-white my-auto">أرباح الإدارة / اليوم</h6>
                    </div>
                </div>
                <div class="mt-2">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{round($orders->sum('profit'),3)}}$</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-span-12 md:col-span-6 xxl:col-span-3">
        <div class="box overflow-hidden">
            <div class="box-body">
                <div class="flex">
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <div class="avatar p-2 rounded-sm bg-warning/10">
                            <svg class="fill-warning" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24" id="shopping-bag">
                                <path
                                    class="fill-warning"
                                    fill="#4B5563"
                                    d="M19.5,7H16V5.9169922c0-2.2091064-1.7908325-4-4-4s-4,1.7908936-4,4V7H4.5C4.4998169,7,4.4996338,7,4.4993896,7C4.2234497,7.0001831,3.9998169,7.223999,4,7.5V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h10c1.6561279-0.0018311,2.9981689-1.3438721,3-3V7.5c0-0.0001831,0-0.0003662,0-0.0006104C19.9998169,7.2234497,19.776001,6.9998169,19.5,7z M9,5.9169922c0-1.6568604,1.3431396-3,3-3s3,1.3431396,3,3V7H9V5.9169922z M19,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2H7c-1.1040039-0.0014038-1.9985962-0.8959961-2-2V8h3v2.5C8,10.776123,8.223877,11,8.5,11S9,10.776123,9,10.5V8h6v2.5c0,0.0001831,0,0.0003662,0,0.0005493C15.0001831,10.7765503,15.223999,11.0001831,15.5,11c0.0001831,0,0.0003662,0,0.0006104,0C15.7765503,10.9998169,16.0001831,10.776001,16,10.5V8h3V19z"
                                ></path>
                            </svg>
                        </div>
                        <h6 class="text-lg font-medium text-gray-800 mb-2 dark:text-white my-auto">أرباح الوكلاء / اليوم</h6>
                    </div>
                </div>
                <div class="mt-2">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{round($orders->sum('dist_profit'),3)}}$</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-span-12 md:col-span-6 xxl:col-span-3">
        <div class="box overflow-hidden">
            <div class="box-body">
                <div class="flex">
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <div class="avatar p-2 rounded-sm bg-success/10">
                            <svg class="fill-success" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                                <path
                                    class="fill-success"
                                    d="M10.75,8H12h0.0006104H15.5C15.776123,8,16,7.776123,16,7.5S15.776123,7,15.5,7h-3V5.5C12.5,5.223877,12.276123,5,12,5s-0.5,0.223877-0.5,0.5V7h-0.75C9.2312012,7,8,8.2312012,8,9.75s1.2312012,2.75,2.75,2.75h2.5c0.9664917,0,1.75,0.7835083,1.75,1.75S14.2164917,16,13.25,16H8.5C8.223877,16,8,16.223877,8,16.5S8.223877,17,8.5,17h3v1.5c0,0.0001831,0,0.0003662,0,0.0005493C11.5001831,18.7765503,11.723999,19.0001831,12,19c0.0001831,0,0.0003662,0,0.0006104,0c0.2759399-0.0001831,0.4995728-0.223999,0.4993896-0.5V17h0.75c1.5187988,0,2.75-1.2312012,2.75-2.75s-1.2312012-2.75-2.75-2.75h-2.5C9.7835083,11.5,9,10.7164917,9,9.75S9.7835083,8,10.75,8z M12,1C5.9248657,1,1,5.9248657,1,12s4.9248657,11,11,11c6.0722656-0.0068359,10.9931641-4.9277344,11-11C23,5.9248657,18.0751343,1,12,1z M12,22C6.4771729,22,2,17.5228271,2,12S6.4771729,2,12,2c5.5201416,0.0064697,9.9935303,4.4798584,10,10C22,17.5228271,17.5228271,22,12,22z"
                                ></path>
                            </svg>
                        </div>
                        <h6 class="text-lg font-medium text-gray-800 mb-2 dark:text-white my-auto">المستخدمين / اليوم</h6>
                    </div>
                </div>
                <div class="mt-2">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{App\Models\User::where('role_as','customer')->whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])->count()}}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="md:grid grid-cols-12 gap-2">
  <div class="col-span-6">
    <div class="box">
      <div class="box-header">
        <div class="flex">
          <h5 class="box-title my-auto">الطلبات / اليوم</h5>
        </div>
      </div>
      <div class="box-body p-3">
        @php
            $orderCounts = App\Models\Orders::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])
            ->whereIn('status', ['processing', 'pending', 'completed', 'rejet', 'blacklist'])
            ->groupBy('status')
            ->pluck('count', 'status');
            $statuses = [
                'processing' => ['color' => 'blue', 'label' => 'طلبات قيد الإنتضار'],
                'pending' => ['color' => 'orange', 'label' => 'طلبات قيد التنفيد'],
                'completed' => ['color' => 'green', 'label' => 'طلبات مكتملة'],
                'rejet' => ['color' => 'red', 'label' => 'طلبات مرفوضة'],
                'blacklist' => ['color' => 'gray', 'label' => 'طلبات تم حضرها'],
            ];
        @endphp
        @foreach ($statuses as $status => $info)
          <div class="flex items-center gap-1 mb-2">
              <div class="flex items-center gap-1">
                  <span class="bg-{{ $info['color'] }}-500 w-3 h-3 block rounded-full"></span>
                  <span class="text-sm font-semibold">{{ $info['label'] }}:</span>
              </div>
              <span class="text-sm font-semibold">{{ $orderCounts[$status] ?? 0 }}</span> 
          </div>
        @endforeach
        
      </div>
    </div>

  </div>
  <div class="col-span-6">
    <div class="box">
      <div class="box-header p-2">
        <div class="flex justify-between">
          <div>
            <h5 class="box-title my-auto h-4"> عمليات cron Job</h5>
            <span class="text-xs text-gray-300">اخر 5 طلبات</span>
          </div>
          <a href="{{route('admin.apis_cron_job_logs')}}" class="ti-btn ti-btn-primary p-1 m-0">عرض الكل</a>
        </div>
      </div>
      <div class="box-body p-2 job_order_data_table_style">
        @php
            $jobOrders  = App\Models\JobOrder::latest()->take(5)->get();
        @endphp
        <table class="w-full">
          <tbody>
            @forelse ($jobOrders as $jobOrder)
                <tr>
                    <td class="p-1">
                      <span class="relative flex h-3 w-3">
                        <span class=" absolute inline-flex h-full w-full rounded-full {{$jobOrder->process_status ? 'animate-ping bg-green-500' : 'bg-red-500'}} opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 {{$jobOrder->process_status ? 'bg-green-500' : 'bg-red-500'}}"></span>
                      </span>
                    </td>
                    <td class="p-1">
                      <a href="{{route('admin.order_details',$jobOrder->order_id)}}" target="_blank" class="text-primary flex items-center">
                        <i class="ri-external-link-line"></i>
                        {{$jobOrder->order->tracking}}
                      </a>
                    </td>
                    <td class="p-1">{{$jobOrder->order->order_type == 'mergeProduct' ? 'مدمج' : 'API'}}</td>
                    <td class="p-1">{{$jobOrder->created_at}}</td>
                </tr>
            @empty
                <tr>
                  <td colspan="4" class="p-6 text-center">
                    لايوجد اي طلبات
                  </td>
                </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<div class="grid grid-cols-12 gap-x-5">
    <div class="col-span-12 lg:col-span-12 xxl:col-span-9">
      <div class="box">
        <div class="box-header">
          <div class="flex">
            <h5 class="box-title my-auto">المبيعات - الأرباح / {{date('Y')}}</h5>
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
                      <span class="text-2xl text-gray-800 dark:text-white font-semibold ltr:mr-2 rtl:ml-2 pointer-events-none">${{num_k_format($sumprofit)}}</span> <span class="text-sm text-gray-400 dark:text-white/80">/ أرباح الإدارة</span>
                  </span>
              </p>
          </li>
            <li>
                <p class="inline-flex items-center">
                    <span class="block w-3 h-3 rounded-full ltr:mr-2 rtl:ml-2 border-4  pointer-events-none" style="border-color: rgb(25 183 54)"></span>
                    <span class="flex items-center">
                        <span class="text-2xl text-gray-800 dark:text-white font-semibold ltr:mr-2 rtl:ml-2 pointer-events-none">${{num_k_format($sum_dist_profit)}}</span> <span class="text-sm text-gray-400 dark:text-white/80">/ أرباح الوكلاء</span>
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
            <h5 class="box-title my-auto">المبيعات / الأرباح</h5>
            <div class="hs-dropdown ti-dropdown block ms-auto my-auto">
                <button
                    type="button"
                    class="hs-dropdown-toggle ti-dropdown-toggle rounded-sm p-1 px-3 !border border-gray-200 text-gray-400 hover:text-gray-500 hover:bg-gray-200 hover:border-gray-200 focus:ring-gray-200 dark:hover:bg-black/30 dark:border-white/10 dark:hover:border-white/20 dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                ><span class="chart_datetime_text">اليوم</span><i class="ti ti-chevron-down"></i>
                </button>
                <div class="hs-dropdown-menu ti-dropdown-menu hidden chart_datetime" style="">
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="today">اليوم</a> 
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="yestrday">البارحة</a> 
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="this_week">هدا الاسبوع</a> 
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="this_month">هدا الشهر</a>
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="last_month">الشهر السابق</a>
                    <a class="ti-dropdown-item" href="javascript:void(0)" data-value="this_year">هده السنة</a>
                </div>
            </div>
            
          </div>
        </div>
        <div class="box-body pb-0 px-0">
          <div class="sales-value relative border-b border-gray-200 dark:border-white/10 pb-6">
            <canvas id="sales-donut" class="!h-[230px] !w-full mx-auto my-auto"></canvas>
            <div
              class="chart-circle-value circle-style absolute border-2 border-dashed border-primary -top-5 inset-0 flex justify-center items-center w-[150px] h-[150px] leading-[70px] rounded-full text-5xl mx-auto my-auto">
              <div class="text-xl font-bold">الأرباح</div>
            </div>
          </div>
         <div class="p-5 flex justify-between">
                <div>
                    <span class="w-3 h-3 rounded-full bg-gray-300 inline-block"></span>
                    <span class="font-semibold text-md">المبيعات</span>
                </div>
                <div>
                    <span class="w-3 h-3 rounded-full bg-primary inline-block"></span>
                    <span class="font-semibold text-md">ارباح الإدارة</span>
                </div>
                <div>
                    <span class="w-3 h-3 rounded-full bg-success inline-block"></span>
                    <span class="font-semibold text-md">أرباح الوكلاء</span>
                </div>
         </div>
        </div>
      </div>
    </div>

  </div>    
  @include('admin.charge.template.addCharge')
@endsection
  @push('js')
  <script src="{{asset('assets/js/apexcharts.min.js')}}"></script>
  <script src="{{asset('assets/js/chart.min.js')}}"></script>
  <script>
  
  /*  sales overview chart */
  var options = {
    series: [
      {
        name: "أرباح الوكلاء",
        data: [{{$this_year_dist_profit}}],
      },
      {
        name: "أرباح الإدارة",
        data: [{{$this_year_our_profit}}],
      },
      {
        name: "المبيعات",
        data: [{{$this_year_sales}}],
      },
    ],
    chart: {
      animations: {
        enabled: true,
      },
      height: 300,
      type: "bar",
      zoom: {
        enabled: true,
      },
      toolbar: {
        show: true,
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        endingShape: false,
        borderRadius: false,
      },
    },
    dataLabels: {
      enabled: false,
    },
    legend: {
      show: false,
    },
    stroke: {
      show: false,
      width: 3,
      colors: ["transparent"],
    },
    grid: {
      borderColor: "rgba(107 ,114 ,128,0.1)",
    },
    colors: ["rgb(25,183,54)","rgb(90,102,241)", "rgb(203,213,225)"],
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

  /* Chartjs (#donut)  */
  var myCanvas = document.getElementById("sales-donut");
  var myCanvasContext = myCanvas.getContext("2d");
  var myChart;
  myChart = new Chart(myCanvas, {
    type: "doughnut",
    data: {
      labels: ["الإدارة", "الوكلاء", "المبيعات"],
      datasets: [
        {
          data: [{{round($orders->sum('profit'),3)}}, {{round($orders->sum('dist_profit'),3)}},{{round($orders->sum('total'),3)}}],
          backgroundColor: ["rgb(90,102,241)","rgb(25,183,54)", "rgb(203,213,225)"],
          borderWidth: 0,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false,
        },
      },
      cutout: 90,
    },
  });

  $("html").on('click','.chart_datetime a', function(e) {
      e.preventDefault();
    
      var this_value = $(this).data('value');
      $('.chart_datetime_text').text($(this).text());
      
        $.ajax({
            url: "{{route('admin.charts')}}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            data:{
            "_token": "{{ csrf_token() }}",
            value:this_value,
            },
            success: function(response) {
              
                
                myChart.data.datasets[0].data = [response.profit,response.dist_profit,response.total]; // or you can iterate for multiple datasets
                myChart.update(); // finally update our chart
            },
            error: function(response) {
                
            }
        });
    });

  </script>
  @endpush