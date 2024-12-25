@extends('layouts.admin')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{asset('assets/css/choices.min.css')}}">
@endpush
@section('content')
<div class="grid grid-cols-12 gap-x-5">
  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.recharge_request')}}?filer_search={{$user->name}}" target="_blank"  class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="#" class="ltr:pr-4 rtl:pl-4 block">
                      <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{num_s($user->balance)}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">الرصيد</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  
<div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
  <div class="box">
      <div class="box-body relative">
          <a aria-label="anchor" href="{{route('admin.withdrawals.index')}}?filer_search={{$user->name}}" target="_blank" class="absolute w-full h-full inset-0"></a>
          <div class="flex items-center">
              <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                      </svg>
                </span>
              </a>
              <div class="flex-1 font-medium">
                  <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{num_s($user->withdrawals->where('status','completed')->sum('amount'))}}</h4>
                  <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-white/70 text-xs">أرباح تم سحبها</span>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.recharge_request')}}?filer_search={{$user->name}}" target="_blank" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$user->deposit->where('status','completed')->sum('total')}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">مجموع الإيداع (بدون العمولة)</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.userslogs.index')}}?filer_search={{$user->name}}&filer_date=&filer_status=byvoucher" target="_blank" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$user->vouchers->where('status','used')->sum('amount')}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">الشحن بقسيمة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.charge.index')}}?filer_search={{$user->name}}" target="_blank" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium"><span class="text-success">{{$user->charge->where('type','add')->sum('amount')}}</span> - <span class="text-danger">{{$user->charge->where('type','withdraw')->sum('amount')}}</span></h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">عمليات التعبئة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
<div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
    <div class="box">
        <div class="box-body relative">
            <a aria-label="anchor" href="#"  class="absolute w-full h-full inset-0"></a>
            <div class="flex items-center">
                <a aria-label="anchor" href="#" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium ">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"></path>
                        </svg>
                  </span>
                </a>
                <div class="flex-1 font-medium">
                    <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$user->buying_voucher->count()}}</h4>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 dark:text-white/70 text-xs">قسائم تم شرائها</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3 hidden">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.userslogs.index')}}?filer_search={{$user->name}}" target="_blank" class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-info/20 text-info text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 01-.657.643 48.39 48.39 0 01-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 01-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 00-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 01-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 00.657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 01-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 005.427-.63 48.05 48.05 0 00.582-4.717.532.532 0 00-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 00.658-.663 48.422 48.422 0 00-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 01-.61-.58v0z"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$user->userlogs->count()}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">مجموع العمليات</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
      <div class="box">
          <div class="box-body relative">
              <a aria-label="anchor" href="{{route('admin.orders_others','completed')}}?filer_search={{$user->name}}" target="_blank"  class="absolute w-full h-full inset-0"></a>
              <div class="flex items-center">
                  <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium ">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                          </svg>
                    </span>
                  </a>
                  <div class="flex-1 font-medium">
                      <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{$user->orders->where('status','completed')->count()}}</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-gray-500 dark:text-white/70 text-xs">المكتملة</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  
  
<div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
    <div class="box">
        <div class="box-body relative">
            <a aria-label="anchor" href="#" target="_blank" class="absolute w-full h-full inset-0"></a>
            <div class="flex items-center">
                <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                  <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-primary/20 text-primary text-xl font-medium ">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"></path>
                        </svg>
                  </span>
                </a>
                <div class="flex-1 font-medium">
                    <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{($user->dists ? $user->dists->count() : 0)}}</h4>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 dark:text-white/70 text-xs">عدد المستخدمين</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
    <div class="box">
        <div class="box-body relative">
            <a aria-label="anchor" href="#"  class="absolute w-full h-full inset-0"></a>
            <div class="flex items-center">
                <a aria-label="anchor" href="#" class="ltr:pr-4 rtl:pl-4 block">
                    <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-success/20 text-success text-xl font-medium ">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"></path>
                        </svg>
                  </span>
                </a>
                <div class="flex-1 font-medium">
                    <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{num_s($user->dist_profit)}}</h4>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 dark:text-white/70 text-xs">الأرباح الحالية</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
        <div class="box">
            <div class="box-body relative">
                <a aria-label="anchor" href="#" class="absolute w-full h-full inset-0"></a>
                <div class="flex items-center">
                    <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                        <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                              </svg>
                        </span>
                    </a>
                    <div class="flex-1 font-medium">
                        <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{get_earning_orders($user->id)->whereBetween('created_at', [now()->startOfDay(),now()->endOfDay()])->sum('dist_profit')}}</h4>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 dark:text-white/70 text-xs">أرباح اليوم</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
        <div class="box">
            <div class="box-body relative">
                <a aria-label="anchor" href="#" class="absolute w-full h-full inset-0"></a>
                <div class="flex items-center">
                    <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                        <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                              </svg>
                        </span>
                    </a>
                    <div class="flex-1 font-medium">
                        <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{get_earning_orders($user->id)->whereDate('created_at', date("Y-m-d", strtotime( '-1 days' ) ) )->sum('dist_profit')}}</h4>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 dark:text-white/70 text-xs">أرباح أمس</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <div class="col-span-12 md:col-span-4 xl:col-span-3 xxl:col-span-3">
        <div class="box">
            <div class="box-body relative">
                <a aria-label="anchor" href="#" class="absolute w-full h-full inset-0"></a>
                <div class="flex items-center">
                    <a aria-label="anchor" href="javascript:void(0);" class="ltr:pr-4 rtl:pl-4 block">
                        <span class="w-10 h-10 flex justify-center items-center rounded-sm bg-secondary/20 text-secondary text-xl font-medium ">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"></path>
                              </svg>
                        </span>
                    </a>
                    <div class="flex-1 font-medium">
                        <h4 class="text-2xl text-gray-800 dark:text-white font-medium">{{get_earning_orders($user->id)->whereYear('created_at', date('Y'))->sum('dist_profit')}}</h4>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 dark:text-white/70 text-xs">أرباح الشهر</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<div class="grid grid-cols-12 gap-6">
 
    <div class="col-span-12">
        <div class="box"> 
            <div class="box-header">
                <h5 class="box-title">تعديل حساب الوكيل : {{$user->name}}</h5>
            </div>
            <div class="box-body">
                <form class="ti-validation" id="addForm" action="{{route('admin.distributor.update',$user->id)}}" method="POST" enctype="multipart/form-data">  
                  @csrf 
                  @method('PUT')
                  <div class="grid md:grid-cols-4 grid-cols-2 gap-4 mb-5">
                    <div class="space-y-2 ml-4">
                        <input type="checkbox" name="status" id="hs-basic-usage4" value="active" @checked($user->status == 'active') class="ti-switch  ">
                        <label for="hs-basic-usage4" class="font-semibold" >حالة الحساب</label>
                      </div>
                      <div class="space-y-2">
                        <input type="checkbox" name="email_auth" id="hs-basic-usage5" @checked($user->email_auth == 'on') class="ti-switch  ">
                        <label for="hs-basic-usage5" class="font-semibold" >المصادقة التنائية</label>
                      </div> 
                      <div class="space-y-2">
                          <input type="checkbox" name="verifedemail" id="hs-basic-usage6" @checked($user->hasVerifiedEmail()) class="ti-switch  ">
                          <label for="hs-basic-usage6" class="font-semibold" >تفعيل الايميل</label>
                        </div>
                      <div class="space-y-2">
                          <input type="hidden" name="googlefactor" value="0">
                          <input type="checkbox" name="googlefactor" @checked($user->googlefactor == '1') value="1" id="googlefactor" class="ti-switch google_witch">
                          <label for="googlefactor" class="font-semibold">Google Authenticator</label>
                          <button type="button"  data-hs-overlay="#hs-focus-management-modal" class="reactivity-add hidden" id="reactivity-add">show</button>
                      </div>   
                      <div class="space-y-2">
                        <input type="checkbox" name="enable_list" id="hs-basic-usage6" @checked($user->enable_list == 'on') class="ti-switch  ">
                        <label for="hs-basic-usage6" class="font-semibold" >عرض الوكيل</label>
                      </div>  
                  </div>
                  <div class="grid md:grid-cols-4 gap-4">
                    
                    
                      <div class="col-span-4 grid md:grid-cols-2 gap-4">
                        <div class="space-y-2 mb-5">
                          <label class="ti-form-label mb-0">الإسم </label>
                          <input type="text" class="my-auto ti-form-input" value="{{$user->name}}" name="name" placeholder="الإسم الكامل"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">الإيميل </label>
                        <input type="text" class="my-auto ti-form-input " value="{{$user->email}}" name="email" placeholder="الإيميل"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">رقم الهاتف </label>
                        <input type="text" class="my-auto ti-form-input " name="phone" value="{{$user->phone}}" placeholder="رقم الهاتف"  >
                      </div>
                      <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">كلمة السر الجديدة </label>
                        <input type="text" class="my-auto ti-form-input " name="password" placeholder="كلمة السر"  >
                      </div>
                      <div class="space-y-2 mb-5 col-span-1">
                        <label class="ti-form-label mb-0">العنوان </label>
                        <input type="text" class="my-auto ti-form-input " name="adress" value="{{$user->adress}}" placeholder="العنوان"  >
                      </div>
                      @if ($cities->count() > 0)
                     <div class="space-y-2 mb-5">
                        <label class="ti-form-label mb-0">المنطقة </label>
                        <select class="ti-form-select " id="choose_cities" name="city" >
                            <option value="">إختر</option>
                            @if (count($cities) > 0)
                                @foreach ($cities as $city)
                                <option @selected($city->id == $user->city) value="{{$city->id}}">{{$city->name}}</option>  
                                @endforeach
                            @endif
                        </select>
                    </div>
                     @endif
                      <div class="space-y-2 mb-5 hidethisdist {{$user->earningSystem == 'on' ? 'hidden' : ''}}">
                        <label class="ti-form-label mb-0">نسبة الربح %</label>
                        <input type="number" class="my-auto ti-form-input " name="commission" value="{{$user->commission}}" step="0.01" value="0"  >
                      </div>
                      <div class="space-y-2 mb-5 col-span-2 grid md:grid-cols-2 grid-cols-1 gap-6">
                        <div>
                            <div class="space-y-2 mb-5">
                                <input type="checkbox" name="earningSystem" id="hs-basic-usage1" @checked($user->earningSystem == 'on') class="ti-switch toggleshowdist">
                                <label for="hs-basic-usage1" class="font-semibold">نظام الربح الخاص</label>
                            </div> 
                            <div class="space-y-2 mb-5 {{$user->earningSystem != 'on' ? 'hidden' : ''}}" >
                                <label class="ti-form-label mb-0">نسبة ربح الإدارة %</label>
                                <input type="number" name="earning_admin_value" step="0.01" class="my-auto ti-form-input" value="{{$user->earning_admin_value}}">
                            </div>
                        </div>
                      </div>
                      <h3 class="text-md font-semibold col-span-2">بيانات المستويات </h3>
                        <div class="space-y-2 mb-5">
                            <label class="ti-form-label mb-0">المستوى </label>
                            <select class="ti-form-select " id="choose_cities" name="level_id" >
                                <option value="">إختر</option>
                                @if (count($levels) > 0)
                                @foreach ($levels as $level)
                                <option @selected($level->id == $user->level_id) value="{{$level->id}}">{{$level->name}}</option>  
                                @endforeach
                            @endif
                            </select>
                        </div>
                        <div class="space-y-2 mb-5">
                            <label class="ti-form-label mb-0">السكور </label>
                            <input type="number" step="0.01" class="my-auto ti-form-input " value="{{$user->level_score}}" name="level_score"   >
                          </div> 
                        <h3 class="text-md font-semibold col-span-2">بيانات API </h3>
                        <div class="mb-10">
                            <div class="space-y-2 ">
                                <input type="checkbox" name="enable_api" id="hs-basic-usage6" @checked($user->enable_api == 'on')  class="ti-switch toggleshow ">
                                <label for="hs-basic-usage6" class="font-semibold" >تفعيل API</label>
                            </div>
                            <div class="space-y-2 mt-6" @if($user->enable_api != 'on') style="display:none"  @endif>
                                <label for="hs-trailing-button-add-on" class="sr-only">Label</label>
                                <div class="flex rounded-sm">
                                    <input type="text" value="{{$user->api_key}}" id="hs-trailing-button-add-on" name="api_key" class="ti-form-input rounded-none rounded-s-sm focus:z-10" />
                                    <button
                                        type="button"
                                        class="generate_api_token py-2 px-3 inline-flex flex-shrink-0 justify-center items-center gap-2 rounded-e-sm border border-transparent font-semibold bg-primary text-white hover:bg-primary focus:z-10 focus:outline-none focus:ring-0 focus:ring-primary transition-all text-sm"
                                    >
                                        توليد
                                    </button>
                                </div>
                                <div class="">
                                        <div class="space-y-2 mb-5">
                                            <label class="ti-form-label mb-0">البحت عن رقم اللاعب </label>
                                            <select name="player_search_visibility" class="ti-form-select player_search_visibility" >
                                              
                                                <option @selected($user->player_search_visibility == 'on') value="on">تشغيل</option>
                                                <option @selected($user->player_search_visibility == 'off') value="off">إيقاف</option>
                                            </select>
                                        </div>
                                    <div class="selected_bots" style="{{$user->player_search_visibility == 'off' ? 'display:none' : '' }}">
                                        <div class="space-y-2 mb-5">
                                            <label class="ti-form-label mb-0">إختيار البوتات </label>
                                            <select  class="ti-form-select selected_bots_input" name="selected_bots[]" data-trigger id="choices-multiple-remove-button" multiple>
                                                @foreach (used_bots_for_api() as $bot)
                                                    <option @selected(!empty($user->selected_bots) && in_array($bot,$user->selected_bots)) value="{{$bot}}">{{$bot}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                     </div>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-md font-semibold col-span-2 mb-3">الارصدة </h3>
                        <div>
                            <div class="mb-5">
                                <div class="space-y-2 ">
                                    <input type="checkbox" name="enable_negative" id="hs-basic-usage6" @checked($user->enable_negative == 'on')  class="ti-switch toggleshow ">
                                    <label for="hs-basic-usage6" class="font-semibold" >رصيد سالب</label>
                                </div>
                                <div class="space-y-2 mt-6" @if($user->enable_negative != 'on') style="display:none"  @endif>
                                    <label class="ti-form-label mb-0">الحد المسموح للرصيد السالب </label>
                                    <input type="number" step="0.01" class="my-auto ti-form-input " value="{{$user->negative_value}}" name="negative_value"   >
                                </div>
                            </div>
                        </div>
                          <div></div>
                      <div class="space-y-2 mb-5 col-span-2">
                        <label for="input-label" class="ti-form-label mb-0">الملاحظة</label>
                        <textarea name="notes" class="note_input_field ti-form-input" rows="4">{{$user->notes}}</textarea>
                      </div>
                    </div>
                  </div> 
                  <button type="submit" id="saveBtn" class="ti-btn ti-btn-primary" >  تعديل</button>  
                </form>
            </div> 
        </div>
    </div>
    <div class="col-span-12">
        <div class="box">
          <div class="box-header flex justify-between items-center">
            <h5 class="box-title">العمليات</h5>
          </div>
          <div class="box-body ">
            <div class="overflow-auto">
                <div class="flex justify-end mb-2 ">
                    <form action="" class="flex">
                        <div class="flex">
                        <input type="text" class="pt-2 pb-2 md:w-72 w-100 ti-form-input " name="filer_search" placeholder="بحت" value="{{request()->filer_search}}">
                        <div class="flex">
                            <button type="submit" style="border-radius: 6px" class="w-10 mr-2 bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-indigo-500 dark:focus:ring-offset-white/10"><i class="ri-search-line"></i></button>
                        </div>
                        
                        </div>
                    </form>
                </div>
              <div class="overflow-auto">
                <table class="ti-custom-table ti-custom-table-head pt-3" id=" ">
                  <thead>
                    <tr>
                      <th scope="col">الطلب</th>
                      <th scope="col">المنتج</th>
                      <th scope="col">المستخدم</th>
                      <th scope="col">الكمية</th>
                      <th scope="col">سعر الطلب</th>
                      <th scope="col">تكلفة الطلب</th>
                      <th scope="col">ربح الإدارة</th>
                      <th scope="col">ربح الوكيل</th>
                      <th scope="col">تاريخ الإنشاء</th>
                    </tr>
                  </thead>
                  <tbody>
                        @if ($orders->count() > 0)
                        @foreach ($orders as $item)
                            <tr class="">
                                <td >
                                    <a target="_blank" class="block" href="{{route('admin.order_details',$item->id)}}">{{$item->id}}</a>
                                </td>
                                <td class="">
                                    <div class="md:flex items-center">
                                        <a href="javascript:void(0)" ><img width="32px" class="ml-2 rounded-full gallery " src="{{$item->product->company->image_url}}" alt=""></a>
                                        <a target="_blank" href="{{route('admin.products.edit',$item->product->id)}}" class="font-medium">{{$item->product->name}}</a>
                                      </div>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->user->name}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->quantity}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->total}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->total - $item->profit}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->profit}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->dist_profit}}</span>
                                </td>
                                <td class="col">
                                    {{$item->created_at}}
                                </td>
                            </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="8" class="text-center">لايوجد أي بيانات</td>
                    </tr>
                    @endif
                    </tbody>
                </table>
                <div class="py-5 px-4">
                {{ $orders->appends($_GET)->links() }}
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
    
      <div class="col-span-12">
        <div class="box">
          <div class="box-header flex justify-between items-center">
            <h5 class="box-title">العملاء</h5>
          </div>
          <div class="box-body ">
            <div class="overflow-auto">
                <table class="ti-custom-table ti-custom-table-head pt-3" id="data_table">
                  <thead>
                    <tr>
                    <th scope="col">الإسم</th>
                    <th scope="col">الرصيد</th>
                    <th scope="col">عدد الطلبات المكتملة</th>
                    @if ($user->earningSystem == 'on')
                    <th scope="col">نسبة ربح الوكيل</th>
                    @endif
                    <th scope="col">مجموع ارباح الوكيل</th>
                      <th scope="col">تاريخ الإنشاء</th>
                    </tr>
                  </thead>
                  <tbody>
                        @if ($user->dists)
                        @foreach ($user->dists as $item)
                            <tr class="">
                                <td class="col">
                                    <span class="font-semibold">{{$item->name}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{num_s($item->balance)}}</span>
                                </td>
                                <td class="col">
                                    <span class="font-semibold">{{$item->orders->where('status','completed')->count()}}</span>
                                </td>
                                @if ($user->earningSystem == 'on')
                                <td class="col">
                                    <span class="font-semibold">{{$item->earning_dist_value }}%</span>
                                </td>
                                @endif
                                
                                <td class="col">
                                    <span class="font-semibold">{{$item->orders->where('status','completed')->sum('dist_profit')}}</span>
                                </td>
                                <td class="col">
                                    {{$item->created_at}}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
                <div class="py-5 px-4">
                </div>
            </div>
          </div>
        </div>
      </div>
</div>
@endsection
@push('js')
<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
  const multipleCancelButton = new Choices(
    '#choices-multiple-remove-button',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  );
  (function () {
    "use strict";

     $("html").on('change','.player_search_visibility', function() {
        var type = $('option:selected', this).val();
          if (type == 'on') {
            $('.selected_bots').slideDown();
          }else{
            $('.selected_bots').slideUp();
          }
      });
    $('#choose_cities').select2();
    $('.generate_api_token').on('click',function(){
     
        var rand = function() {
            return Math.random().toString(36).substr(2);
        };

        var token = function() {
            return rand() + rand() + rand(); 
        };
        $(this).prev().val(token());

      });
    $('html').on('change','.toggleshowdist',function(){//
        $(this).closest('div').next('div').slideToggle();
        $('.hidethisdist').slideToggle();
    });
      $("html").on('submit','#addForm ', function(e) {
          e.preventDefault();
          if ($('option:selected', '.player_search_visibility').val() == 'on' && $('.selected_bots_input').val() == '') {
                Swal.fire({
                icon: 'warning',
                title: 'يردى إختيار البوتات المسموحة',
                showConfirmButton: false,
                timer: 1500
                });
          }else{
              
              $("#saveBtn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> قيد التعديل ...').attr('disabled', 'disabled');
              var link = $("#addForm").attr('action');
              $.ajax({
                  url: link,
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  type: "POST",
                  data: new FormData(this),
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      
                      $('input, select').removeClass('!border-danger');
                      $('.errorspan').remove();
                      if (response.msg == 'warning') {
                        $("#saveBtn").html('تعديل').removeAttr('disabled');
                        $.each(response.message, function(index, item) {
                            $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                            $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                        });
    
                      }else{
                        setTimeout(function() { 
                          $("#saveBtn").html('تعديل').removeAttr('disabled');
                            Swal.fire({
                            icon: 'success',
                            title: 'تم تعديل الوكيل بنجاح',
                            showConfirmButton: false,
                            timer: 1500
                          }).then((result) => {
                            window.location.href = '{{route('admin.distributor.index')}}';
                          })
                        }, 2000);
                        
                        
                      }
                  },
                  error: function(response) {
                      $("#saveBtn").html('تعديل').removeAttr('disabled');
                  }
              });
          }
      });

    



  })();
  </script>
@endpush