<?php
/**
 * UserPanel Helper
 *
 * This class for manage user panel data etc.
 */
namespace App\Helpers;

use App\Models\CompanyNotes;
use Illuminate\Support\Facades\Auth;




/**
 * UserPanel Class
 */
class UserPanel
{  
    public static function company_products($data = null, $atttr = '')
    {
        $user = Auth::user();

        $temptotal = 0.00; 
        $return = '';
        $return .= '<div class="container mx-auto">
        <div class="allproducts">
        <div class="rounded-xl modal_loading hidden dark:bg-gray-800" ><div class="lds-ripple"><div></div><div></div></div></div>
        <form class="ti-validation" id="addForm" action="'.route('user.orders.store').'" method="POST" enctype="multipart/form-data">
           <div class="">
            <div class="ul">';
            if (!empty($data->products)) {
                foreach ($data->products->where('status','active') as $key => $value) {
                        $outofstock = 0;
                        $user_price = sale_price($value,$user);
                        
                        if ($key == 0) {
                            $temptotal = $data->enable_qty == 'on' ? ($data->minimum * sale_price($value,$user)) : sale_price($value,$user);
                        }
                        if ($value->cities_visibility == 'all' || ($value->cities_visibility == 'only_for' && in_array($user->city,$value->selected_cities)) || ($value->cities_visibility == 'all_except' && !in_array($user->city,$value->selected_cities)) ) {
                            $return .= '<div class="relative">';
                            
                            if ($value->visibility != 'active') {
                                $return .= '<div class="outofstock">غير متوفر</div>';
                                $outofstock = 1;
                            }elseif ($value->type == 'cards' && $value->productcards->where('status','new')->count() == 0) {
                                $return .= '<div class="outofstock">نفد من المخزون</div>';
                                $outofstock = 1;
                            }else{
                                $return .= '<input '. ($key == 0 ? 'checked' : '')  .' type="radio" id="product-'. $key .'" name="product" data-price="'. p_b_currency(sale_price($value,$user)) .'" value="'. $value->id .'" class="hidden peer product_price_radio" >';
                            }
                            $return .= '
                            <label '. ($outofstock == 1 ? 'style="position: initial; filter: grayscale(1);"' : '') .' for="product-'. $key .'" class="">
                            <div class="product_name">'. $value->name .'</div>
                                <img src="'. $value->company->image_url .'" alt="">
                                <div class="product_price">';
                                $return .= '<p>'.rtrim(rtrim(sprintf('%.8F', p_b_currency(sale_price($value,$user))), '0'), ".") . currency() .'</p>';
                                $return .= product_by_currency(sale_price($value,$user)) ?? '';
                            $return .= '</div>
                                    </label>
                                </div>';
                        
                        }
                    
                    
                }
            }

                $return .= '</div>
            </div>
                <div class="md:w-3/5 w-full m-auto">
                    <div class="w-full mt-5">';
                    $notes = CompanyNotes::where('companies_id','LIKE','%"'.$data->id.'"%')->where('status','active')->get();
                    if ($notes) {
                        foreach ($notes as $note) {
                            if ($note->type == 'danger') {
                                $return .= '<div class="custom_product_note note_danger"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                              </svg>'. $note->text .'</div>';
                            }elseif ($note->type == 'warning') {
                                $return .= '<div class="custom_product_note note_warning"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"></path>
                              </svg>'. $note->text .'</div>';
                            }else{
                                $return .= '<div class="custom_product_note note_primary"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                              </svg>'. $note->text .'</div>';

                            }
                            
                        }
                    }
                        
                        
                        if ($data->enable_qty == 'on') {
                            $return .= '<div class="quantity my-5">
                            <div class="md:flex justify-center">
                                <div class="md:ml-5">
                                    <label for="quantity" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-rose-500"><span class="">أقل كمية '. $data->minimum .'</span> - <span>أقصى كمية '. $data->maximum .'</span></label>
                                    <span class="flex" title="يمكنك أيضا كتابة الكمية">
                                        <button class="bg-indigo-500 hover:opacity-80 minus px-2" type="button" >
                                            <svg class="w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6"></path>
                                            </svg>
                                        </button>
                                        <input style="direction: ltr;" id="quantity_dashboard" name="quantity" type="number" class="checkout_quantity md:w-28 w-full outline-none bg-indigo-500 text-center text-white text-md block p-2.5 " name="quantity" value="'.$data->minimum.'" min="'. $data->minimum .'" max="'. $data->maximum .'" step="1" placeholder="" inputmode="numeric" autocomplete="off">
                                        <button class="bg-indigo-500 hover:opacity-80 plus px-2" type="button">
                                            <svg class="w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"></path>
                                            </svg>
                                        </button>
                                    </span>
                                </div>
                                <div class="">
                                    <label for="total" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-gray-900 ">المجموع</label>
                                    <input type="text" id="total" disabled class="total_price_checkout outline-none bg-indigo-500 text-white text-md block w-full p-2.5 " value="'.rtrim(rtrim(sprintf('%.8F', $temptotal), '0'), ".").'" >
                                </div>
                            </div>
                        </div>';
                        }
                        if ($data->enable_field == 'on') {
                            $return .= '<div class="custom_fileds mt-3">
                                <label for="total_price" class="dark:text-gray-200 block mb-2 text-sm text-right font-medium text-gray-900 ">'.$data->custom_field.' <span class="text-rose-500">(إجباري)</span></label>
                                <div class="relative">
                                    '. ($data->check_player_enable == 'on' ? '<a href="javascript:void(0)" data-value="'.$data->id.'" class="search_for_player bg-indigo-500 absolute border-[6px] border-white dark:border-gray-800"> <div class="search_player_icon"></div> </a>' : '') .'
                                    <input type="text" name="custom_field" id="total_price" class="dark:text-gray-200 dark:bg-indigo-500 dark:border-gray-600 outline-none bg-indigo-500 border border-gray-300 text-white text-sm block w-full p-2.5 " placeholder="'.$data->custom_field.'" required>
                                </div>
                            </div>';
                        }
                        if ($data->check_player_enable == 'on') {
                            $return .= '<div class="custom_fileds mt-4">
                                <label for="field_result" class="block mb-2 text-sm text-right font-medium text-rose-500 "> '. ($data->check_player_required == 'yes' ? 'يرجى التحقق من ' . $data->custom_field . ' قبل إرسال الطلب' : '') .'</label>
                                <div class="relative">
                                    <input type="text" readonly name="field_name" id="field_result" class="dark:text-gray-200 dark:bg-indigo-500 dark:border-gray-600 outline-none bg-indigo-500 border border-gray-300 text-white text-sm block w-full p-2.5 " >
                                </div>
                            </div>';
                        }
                        $return .= '<button type="submit" id="saveBtn" class="px-5 py-2.5 my-7 w-full text-white bg-indigo-500 hover:opacity-80 duration-300 font-medium rounded-lg text-sm text-center "> 
                            <svg class="inline w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                            </svg> 
                        إنشاء الطلب
                        </button> 
                    </div>

                </div>
            </form>
        </div>
    </div>'; 
        return $return;
    }
      public static function order_details($data = null)
    {
        $return = '';
        foreach ($data as $item) {
            $return .= '<div class="-intro-x odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 px-2">
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
                            <div class=" md:w-12 w-6">
                                <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
                                  </svg>
                            </div>
                            <div class="order-tracking w-20 md:w-28 text-center hidden md:block" style="direction: ltr;">
                                <span class="md:text-base">#'.(!empty($item->tracking) ? $item->tracking : $item->id).' </span>
                            </div>
                            <div class="order-product md:w-44 w-14 text-center">
                                <a href="javascript:void(0)" ><img class="m-auto md:rounded-xl rounded-md  md:w-10 md:h-10 w-7 h-7" src="'.$item->product->company->image_url.'" alt=""></a>
                                <span class="text-sm hidden md:block ">'.$item->product->name.'</span>
                                <span class="text-xs md:hidden block " style="direction: ltr;">#'.(!empty($item->tracking) ? $item->tracking : $item->id).'</span>
                            </div>
                            <div class="order-total md:w-44 w-24 " style=" overflow: auto; ">';
                             $return .= '<span style="white-space: nowrap;" class="text-[10px] md:text-base">'.(mb_strlen($item->custom_field,'utf-8') > 20 ? mb_substr($item->custom_field,0,20 ,'utf-8'). '...' : $item->custom_field) . '</span><br>';
                             if (!empty($item->field_name)) {
                                $return .= '<span style="white-space: nowrap;" class="text-[10px] md:text-base block">'. $item->field_name . '</span>';
                             }
                                    
                            $return .= '</div>
               
                            <div class=" md:w-36 w-28 text-center" style=" line-height: 13px; ">
                                <p class="font-semibold">'.num_s(p_b_currency($item->total)) . currency().'</p>
                                <span class="text-rose-600 text-xs">'.num_s($item->prev_balance).'</span>
                                <span class="text-green-600 text-xs">'.num_s($item->new_balance).'</span>
                            </div>
                            
                            <div class="order-status md:w-20 w-3 ">
                                <span>'. get_order_status($item->status) .'</span>
                            </div>
                            <div class="order-createdat w-44 hidden lg:block text-center">
                            <div>'. $item->created_at->format('Y/m/d') .'</div>
                            <div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                            </div>
                        </div>
                        <div class="p-4 hidden order-more-details">
                            <table style="table-layout: fixed;width: 100%;">
                                <tr>
                                    <td class="w-24 md:text-sm text-xs pb-2">المنتج :</td>
                                    <td class="md:text-sm text-xs pb-2">
                                    <span>'.$item->product->name.'</span>
                                    <span class="p-1 bg-indigo-500 text-white rounded-md">x'.$item->quantity.'</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-24 md:text-sm text-xs pb-2">تفاصيل الطلب :</td>
                                    <td class="md:text-sm text-xs pb-2">
                                    <a href="javascript:void(0)" data-id="'.$item->id.'" class="show_details inline-block p-2 hover:opacity-80 bg-indigo-500 rounded-lg">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                          </svg>
                                        </a>
                                    </td>
                                </tr>';
                                
                                
                            $return .= '</table>
                        </div>
                    </div>';
        }
        $return .= '<div class="">
                    '.$data->onEachSide(0)->links().'
                </div>';
        return $return;
    }
 public static function order_more_details($data = null, $atttr = '')
    {
      
        $return = '';
        $return .= '<div class="flex justify-between">
        <h3 class="flex text-indigo-500 text-lg font-semibold mb-3 ">
            <svg class="w-5 ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
              </svg>
              بيانات الطلب
        </h3>
        <div>';
        $return .=  get_order_status($data->status);   
        $return .= '</div>
        </div>
        <table class="order-details-stts mt-3">';
        if ($data->status == 'reject') {
            $return .= '<tr>
            <td class="dark:text-gray-200 font-medium">سبب الرفض :</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.(!empty($data->reject_reason) ? $data->reject_reason : 'لايوجد').'</td>
            </tr>';
        }
        $return .= '<tr>
            <td class="dark:text-gray-200 font-medium">تاريخ الطلب :</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.$data->created_at.'</td>
        </tr>
        <tr>
            <td class="dark:text-gray-200 font-medium">رقم الطلب:</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.(!empty($data->tracking) ? $data->tracking : $data->id).'</td>
        </tr>
        <tr>
            <td class="dark:text-gray-200 font-medium">المنتج :</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.$data->product->name.'</td>
        </tr>
        <tr>
            <td class="dark:text-gray-200 font-medium">الكمية :</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.$data->quantity.'</td>
        </tr>
        <tr>
            <td class="dark:text-gray-200 font-medium">سعر الطلب :</td>
            <td class="dark:text-gray-200 pr-2 py-3">'.p_b_currency($data->total).currency().'</td>
        </tr>';

        if (!empty($data->custom_field)) {
            $return .= '<tr>
                <td class="dark:text-gray-200 font-medium">'.$data->product->company->custom_field.' :</td>
                <td class="dark:text-gray-200 pr-2 py-3">'.$data->custom_field.'</td>
             </tr>';
        }
        if (!empty($data->result_cards)) {
            $return .= '<tr>
            <td class="dark:text-gray-200 font-medium"> الرمز :</td>
            <td class="dark:text-gray-200 pr-2 py-3">';
            
            foreach ($data->result_cards as $cards) {
                $return .=  $cards. '<br>';
            }
            $return .= '</td></tr>';
           
        }
        if (count($data->orderItems) > 0) {
            $return .= '<tr>
                <td class="dark:text-gray-200 font-medium">بيانات إضافية :</td>
                <td class="text-sm pb-2"></td>
            </tr>';
            foreach ($data->orderItems as $orderItem) {
                $return .= '<tr class=" ">
                    <td class="text-sm py-1 flex copy_to items-center gap-1">
                        <span>'.$orderItem->value.'</span>
                        <svg class="w-5 h-5 cursor-pointer  text-indigo-500 hover:text-gray-500 duration-200" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"></path>
                        </svg>
                    </td>

                </tr>';
            }
            
        }
      
        // if ($data->product->company->type == "numbers" && !empty($data->api_orderid)) {
        //     $return .= '<tr>
        //         <td class="dark:text-gray-200 font-medium"> كود التحقق :</td>
        //         <td class="dark:text-gray-200 pb-3 copy_to" style="direction: ltr; text-align: right;justify-content: end;">'.(!empty($data->number_smscode) ? $data->number_smscode . '<img class="dark:invert ml-1" src="'.asset('assets/images/icons/copy.png').'" alt="copy">' : ($data->status == 'reject' ? 'تم إلغاء الطلب' : 'في إنتظار الرسالة ...')).'</td>
        //     </tr>';
        // }
       
        $return .= '</table>';
        return $return;
    }
    public static function payment_method_details($data = null, $atttr = '')
    {
      //
        $return = '<input type="text" class="bank_id hidden w-2 opacity-0" name="bank_id" value="'.$data->id.'" data-value="'.$data->comission.'"> ';
        if (!empty($data->description)) {
            $return .= '<div class="mb-3">
                            <p class="my-3">
                                '. $data->description .'
                            </p>
                        </div>';
        }
        if (!empty($data->value)) {
            $return .= '<div class="mb-3">
            <label for="value" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">يرجى تحويل المبلغ المراد شحنه الى المحفظة التالية:                        </label>
            <input type="text" id="value" disabled value="'.$data->value.'" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-sm-light">
        </div>';
        }
        return $return;
    }

     public static function invoice_details($data = null)
    {
        $return = '';
        foreach ($data as $item) {
            $return .= '<div class="-intro-x odd:bg-gray-200 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 rounded-xl dark:text-gray-200 md:p-0 p-2 overflow-auto">
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-1 md:py-2 items-center  cursor-pointer ">
                            <div class=" md:w-12 w-3">
                                <svg class="order-more duration-500 w-3 h-3 md:w-5 md:h-5 m-auto" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
                                </svg>
                            </div>
                            <div class="order-product md:w-44 w-9 text-center hidden md:block">
                                <a href="javascript:void(0)" ><img class="m-auto rounded-lg gallery " style="cursor: zoom-in; height: 40px; width: 40px;" src="'.$item->image_url.'" alt=""></a>
                            </div>
                            <div class="order-product md:w-44 w-20 text-center ">
                                <span class="text-xs" style="direction: ltr;">#'.$item->tracking.'</span>
                            </div>
                            <div class="order-total md:w-44 w-24">
                                <span class="text-xs md:text-base">'.$item->payment->name.'</span>
                            </div>
                            <div class="order-total md:w-28 w-14">
                              <span class="text-xs md:text-base">'.num_s(p_b_currency($item->total)) . currency() .'</span>
                            </div>
                            
                            <div class="order-status md:w-16 w-7">
                                <span>'. get_invoice_status($item->status) .'</span>
                            </div>
                            <div class="order-createdat w-44 hidden lg:block text-center">
                                
                            <div>'. $item->created_at->format('Y/m/d') .'</div>
                            <div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                            </div>
                        </div>
                        <div class="p-4 hidden order-more-details">
                            <div class="grid grid-cols-3 gap-3">
                                <div class="sm:hidden block">
                                    <a href="javascript:void(0)" ><img class="w-full rounded-lg gallery " style="cursor: zoom-in;" src="'.$item->image_url.'" alt=""></a>
                                </div>
                                <div class="col-span-2 md:col-span-3 ">
                                    <table>
                                        <tr>
                                            <td class="md:w-48 w-28 md:text-sm text-xs pb-2">رقم العملية :</td>
                                            <td class="text-sm pb-2" style="direction: ltr;text-align: right;"> #<span >'.$item->tracking.'</span></td>
                                        </tr>
                                        <tr>
                                            <td class="md:w-48 w-28 md:text-sm text-xs pb-2">المبلغ المدفوع :</td>
                                            <td class="text-sm pb-2">'.num_s(p_b_currency($item->amount)) . $item->currencies->code .'</td>
                                        </tr>
                                        <tr>
                                            <td class="md:w-48 w-28 md:text-sm text-xs pb-2">العمولة :</td>
                                            <td class="text-sm pb-2">'.num_s($item->taxes) . $item->currencies->code .'</td>
                                        </tr>
                                        <tr>
                                            <td class="md:w-48 w-28 md:text-sm text-xs pb-2">المبلغ المستلم :</td>
                                            <td class="text-sm pb-2">'.num_s(p_b_currency($item->total)) . currency().'</td>
                                        </tr>
                                        <tr>
                                            <td class="md:w-48 w-28 md:text-sm text-xs pb-2">بتاريخ :</td>
                                            <td class="text-sm pb-2">
                                            <div>'. $item->created_at->format('Y/m/d') .'</div>
                                            <div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>';
        }
        $return .= '<div class="">'.$data->onEachSide(0)->links().'</div>';
        return $return;
    }
    public static function company_search($data = null, $atttr = '')
    {
      
        $return = '';
        $usercity = Auth::user()->city;
        if (count($data) > 0) {
           foreach ($data as $value) {
                if ($value->cities_visibility == 'all' || ($value->cities_visibility == 'only_for' && in_array($usercity,$value->selected_cities)) || ($value->cities_visibility == 'all_except' && !in_array($usercity,$value->selected_cities)) ){
                    $return .= '<div class="relative px-1 lg:px-2 md:pt-3 pt-2 pb-1 '. ($value->status == 'active' ? 'get_products' : 'grayscale') .' " data-value="'.$value->id.'">
                        <a href="javascript:void(0)" class="product group">
                            <div class="z-[-1] bg-white dark:bg-gray-800 shadow-xl top-1/4 left-0 right-0 bottom-0 rounded-2xl absolute"></div>
                            <div class="flex items-center ">
                                <img class="relative w-100 bottom-0 rounded-2xl group-hover:bottom-2 duration-500" src="'.$value->image_url.'" alt="">
                            </div>
                            <div class="text-center">
                                <h2 class="font-semibold sm:text-base text-xs dark:text-gray-300">'.$value->name.'</h2>
                            </div>
                        </a>
                    </div>';
                }
            }
        }else{
            $return .= '<div class="col-span-7 flex justify-center md:p-4 p-2 text-gray-600 dark:text-gray-200">
                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                </svg>
                <span class="block">لايوجد نتائج لعرضها</span>
            </div>';
        }
        
                 
        return $return;
    }
  
}
