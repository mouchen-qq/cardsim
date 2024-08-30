@if ($withdrawals->count() > 0)
@foreach ($withdrawals as $withdrawal)
<div class="-intro-x odd:bg-gray-200 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 md:p-0 p-2 overflow-auto">
    <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
        <div class=" md:w-12 w-3">
            <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
            </svg>
        </div>
        <div class="order-product md:w-28 w-16 ">
            <span class="text-xs md:text-base">{{$withdrawal->tracking}}</span>
        </div>
        <div class="order-total md:w-44 w-44 hidden lg:block">
            <span class="text-xs md:text-base">
                {{$withdrawal->notes}}
            </span>
        </div>
        <div class="order-total w-16">
          <span class="text-xs md:text-base">{{num_s($withdrawal->amount)}}</span>
        </div>  
        <div class="order-status md:w-16 w-16">
            @if ($withdrawal->status == 'waiting')
            <span title="قيد الإنتظار">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
            </span>
            @elseif ($withdrawal->status == 'completed')
                <span title="تم التحويل">
                    
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                        </svg>
                </span>
            @elseif ($withdrawal->status == 'rejected')
                <span title="مرفوض">
                    
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                </span>
            @endif
        </div>
        <div class="order-createdat w-24 hidden lg:block">
            <div>{{$withdrawal->created_at->format('Y/m/d')}}</div>
            <div>{{$withdrawal->created_at->isoFormat('h:mm a')}}</div>
        </div>
    </div>
    <div class="p-4 hidden order-more-details">
            <div class="block lg:hidden">
                <table>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">ناريخ طلب السحب :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                            {{$withdrawal->created_at}}
                        </td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">ملاحضات :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                                {{$withdrawal->notes}}
                        </td>
                    </tr>
                    
                    
                </table>
            </div>
    </div>
</div>

@endforeach
@else

@endif
<div class="">{{$withdrawals->onEachSide(0)->links()}}</div>