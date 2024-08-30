@if ($vouchers->count() > 0)
@foreach ($vouchers as $voucher)
<div class="-intro-x odd:bg-gray-200 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 md:p-0 p-2 overflow-auto">
    <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
        <div class=" md:w-12 w-3">
            <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
            </svg>
        </div>
        <div class="order-product  md:w-24 w-24 hidden lg:block">
            <span class="order-createdat">
                <div>{{$voucher->created_at->format('Y/m/d')}}</div>
                <div>{{$voucher->created_at->isoFormat('h:mm a')}}</div>
            </span>
        </div>
        <div class="order-total md:w-44 w-44">
            <span class="text-xs md:text-base copy_to">
                <img class="dark:invert" src="{{asset('assets/images/icons/copy.png')}}" alt="copy"> 
                {{$voucher->code}}
            </span>
        </div>
        <div class="order-total w-16">
          <span class="text-xs md:text-base">{{num_s($voucher->amount)}}</span>
        </div>  
        <div class="order-status md:w-16 w-16">
            @if ($voucher->status == 'new')
            <span>
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
            </span>
            @elseif ($voucher->status == 'used')
                <span>
                    
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                        </svg>
                </span>
            @endif
        </div>
        <div class="order-total md:w-44 hidden lg:block">
          <span class="text-xs md:text-base">
            @if ($voucher->user)
                {{$voucher->user->name}}
            @endif
          </span>
        </div>  
        <div class="order-createdat w-24 hidden lg:block">
            @if ($voucher->used_in)
                        
                <div>{{$voucher->used_in->format('Y/m/d')}}</div>
                <div>{{$voucher->used_in->isoFormat('h:mm a')}}</div>
            @endif
        </div>
    </div>
    <div class="p-4 hidden order-more-details">
            <div class=" ">
                <table>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">تاريخ الإنشاء :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                            <div>{{$voucher->created_at->format('Y/m/d')}}</div>
                            <div>{{$voucher->created_at->isoFormat('h:mm a')}}</div>
                        </td>
                    </tr>
                    @if ($voucher->user)
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">المستخدم :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                                {{$voucher->user->name}}
                        </td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">تاريخ الإستخدام :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                            @if ($voucher->used_in)
                                <div>{{$voucher->used_in->format('Y/m/d')}}</div>
                                <div>{{$voucher->used_in->isoFormat('h:mm a')}}</div>
                            @endif
                        </td>
                    </tr>
                    @endif
                    
                </table>
            </div>
    </div>
</div>

@endforeach
@else

@endif
<div class="">{{$vouchers->onEachSide(0)->links()}}</div>