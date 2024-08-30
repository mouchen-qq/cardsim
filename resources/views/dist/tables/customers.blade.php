@foreach ($customers as $customer)
<div class="-intro-x odd:bg-gray-200 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 md:p-0 p-2 overflow-auto">
    <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
        <div class=" md:w-12 w-3">
            <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
            </svg>
        </div>
        <div class="order-product  md:w-44 w-24  ">
            <span class="text-xs" style="direction: ltr;">{{$customer->name}}</span>
        </div>
        <div class="order-total md:w-44 hidden lg:block">
            <span class="text-xs md:text-base">{{$customer->email}}</span>
        </div>
        <div class="order-total md:w-20 hidden lg:block">
          <span class="text-xs md:text-base">{{$customer->phone}}</span>
        </div>  
        <div class="order-status md:w-16 w-16">
            <span class="text-xs md:text-base">{{$customer->balance}}</span>
        </div>
        @if (auth()->user()->earningSystem == "on")
        <div class="order-status md:w-16 w-16">
            <span class="text-xs md:text-base">{{$customer->earning_dist_value}}%</span>
        </div>
        @endif
        <div class="order-createdat w-44 hidden lg:block">
            
        <div>{{$customer->created_at->format('Y/m/d')}}</div>
        <div>{{$customer->created_at->isoFormat('h:mm a')}}</div>
        </div>
    </div>
    <div class="p-4 hidden order-more-details">
            <div class=" ">
                <table>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">الإيميل :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> {{$customer->email}}</td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">الهاتف :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> {{$customer->phone}}</td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">أخر اتصال :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> {{$customer->lastSeen}}</td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">تاريخ الإنشاء :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                            <div>{{$customer->created_at->format('Y/m/d')}}</div>
                            <div>{{$customer->created_at->isoFormat('h:mm a')}}</div>
                        </td>
                    </tr>
                    <tr class="text-left">
                       
                        <td colspan="2">
                            <a href="{{route('user.dist.customers.edit',$customer->id)}}" data-id="18" class="edit_user_info inline-block p-2 focus:ring-2 focus:ring-indigo-300 hover:bg-indigo-500 duration-200 bg-indigo-600 rounded-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"></path>
                                  </svg>
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
    </div>
</div>

@endforeach
<div class="">{{$customers->onEachSide(0)->links()}}</div>