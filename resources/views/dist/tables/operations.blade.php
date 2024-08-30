@if ($orders->count() > 0)
@foreach ($orders as $item)
<div class="-intro-x odd:bg-gray-200 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 md:p-0 p-2 overflow-auto">
    <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
        <div class=" md:w-12 w-3">
            <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
            </svg>
        </div>
        <div class="order-product md:w-24 w-16 ">
            <span class="text-xs md:text-base">{{!empty($item->tracking) ? $item->tracking : $item->id}}</span>
        </div>
        <div class="order-product md:w-44 w-44 hidden lg:block">
            <div class="md:flex items-center">
                <a href="javascript:void(0)" style="cursor: zoom-in;"><img width="40px" class="ml-2 rounded-full gallery " src="{{$item->product->company->image_url}}" alt=""></a>
                <span class="text-xs md:text-base">{{$item->product->name}}</span>
            </div>
        </div>
        <div class="order-product md:w-44 w-44 hidden lg:block">
            <span class="text-xs md:text-base">{{$item->user->name}}</span>
        </div>
        <div class="order-product md:w-24 w-16 ">
            <span class="text-xs md:text-base">{{num_s($item->total)}}</span>
        </div>
        <div class="order-product md:w-24 w-16 ">
            <span class="text-xs md:text-base">{{num_s($item->dist_profit)}}</span>
        </div>
        <div class="order-product md:w-24 w-16">
            <span class="text-xs md:text-base">{!! get_order_status($item->status) !!}</span>
        </div>
        <div class="order-createdat w-24 hidden lg:block">
            <div>{{$item->created_at->format('Y/m/d')}}</div>
            <div>{{$item->created_at->isoFormat('h:mm a')}}</div>
        </div>
    </div>
    <div class="p-4 hidden order-more-details">
            <div class="block lg:hidden">
                <table>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">بتاريخ :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                            {{$item->created_at}}
                        </td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">المنتج :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                                {{$item->product->name}}
                        </td>
                    </tr>
                    <tr>
                        <td class="md:w-48 w-28 md:text-sm text-xs pb-2">المستخدم :</td>
                        <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> 
                                {{$item->user->name}}
                        </td>
                    </tr>
                    
                    
                </table>
            </div>
    </div>
</div>

@endforeach
@else

@endif
<div class="">{{$orders->onEachSide(0)->links()}}</div>