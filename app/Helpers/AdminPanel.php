<?php
/**
 * AdminPanel Helper
 *
 * This class for manage admin panel data etc.
 */
namespace App\Helpers;

use App\Models\PaymentMethods;

class AdminPanel {

    public static function order_details($data = null)
    {
        $return = '';
        foreach ($data as $item) {
            $return .= '<div class="" style="background:var(--'.$item->status.');border-bottom: 1px solid #0000002b;">
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="">
                                <input style="border: 1px solid #6366f1" type="checkbox" class="ti-form-checkbox mt-0.5 note_checkbox" value="'.$item->id .'">
                            </div>
                            <div class="order-tracking"><div class="flex items-center gap-1 justify-center">';
                            if ($item->by_api == 'api') {
                                $return .= '<span class="bg-green-500 w-2 h-2 rounded-full" style=" display: inline-block;"></span>';
                            }elseif ($item->by_api == 'mobile') {
                                $return .= '<span style=" display: inline-block;"><svg class="w-4 h-4" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"></path> </svg></span>';
                            }
                            $return .= '<span class="">#'.(!empty($item->tracking) ? $item->tracking : $item->id).' </span></div>
                                <span class="text-gray-500">'.($item->type == 'manually' ? 'تعامل يدوي' : ($item->type == 'apis' ? 'API' : ($item->type == 'numbers' ? 'أرقام' : ($item->type == 'cards' ? 'قسائم' : '')))).' </span><br>
                            </div>
                            <div class="order-tracking">
                                <span class="text-xs">'.$item->user->name.' </span>
                            </div>
                            <div class="order-product">
                                <a href="javascript:void(0)" ><img class="m-auto rounded-md w-10 h-10" src="'.$item->product->company->image_url.'" alt=""></a>
                                <span class="text-xs ">'.strlen_more($item->product->name,30).'</span>
                                
                            </div>
                            
                            <div class="order-total" style=" overflow: auto; ">';
                                if (!empty($item->custom_field)) {
                                    $return .= '<span class="block font-semibold">'.$item->product->company->custom_field.':</span><span style="white-space: nowrap;" class="block">'.strlen_more($item->custom_field,15). '</span>';
                                }
                                if (!empty($item->field_name)) {
                                $return .= '<span style="white-space: nowrap;" class="text-[10px] md:text-base block">'. $item->field_name . '</span>';
                                }
                                    
                            $return .= '</div>
               
                            <div class="" style=" line-height: 13px; ">
                                <p class="font-semibold">'.$item->total.'</p>
                                <span class="text-danger text-xs">'.num_s($item->prev_balance).'</span>
                                <span class="text-success text-xs">'.num_s($item->new_balance).'</span>
                            </div>
                            
                            <div class="order-status">
                                <span><img class="m-auto" src="'.asset('assets/images/icons/admin_'. $item->status .'.png').'?v=0.1" width="25px" alt="'.$item->status.'"></span>
                            </div>
                            <div class="order-createdat">
                            <div>'. $item->created_at->format('Y/m/d') .'</div>
                            <div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                            </div>
                        </div> 
                        <div class="p-4 hidden order-more-details">
                            <table style="table-layout: fixed;width: 100%;">
                            <tr>
                                    <td class="w-32 text-xs pb-2 font-semibold">إجراءات :</td>
                                    <td class="text-xs pb-2 flex">
                                    <a target="_blank" href="'.route('admin.order_details',$item->id).'" data-id="'.$item->id.'" class="show_details ml-2 inline-block p-2 focus:ring-2 focus:ring-gray-300 hover:bg-gray-400 duration-200 bg-gray-500 rounded-md">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                          </svg>
                                        </a>';
                                    if ($item->status != 'completed') {
                                        $return .= '<button data-value="'.$item->id.'" class="confirm_order ml-2 rounded-md w-8 h-8 font-bold text-lg bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>';
                                    }
                                    if ($item->status != 'reject') {
                                        $return .= '<button data-value="'.$item->id.'" class="reject_order ml-2 rounded-md w-8 h-8 font-bold text-lg bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>';

                                    }
                                    $return .= '</td>
                                </tr>
                                ';
                                if (($item->type == 'apis' || $item->type == 'numbers') && !empty($item->api_orderid)) {
                                    $return .= '<tr>
                                         <td class="w-32 text-xs pb-2 font-semibold">رقم الطلب API:</td>
                                         <td class="text-xs  pb-2">
                                         <span class=" copy_this flex">'.$item->api_orderid.'<svg style="cursor:pointer" class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                         <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"></path>
                                         </svg>
                                         </span>
                                         <span class=" ">'.$item->product->selected_api.'</span>
                                         </td>
                                     </tr>';
                                    } 
                                
                                $return .= '<tr>
                                    <td class="w-32 text-xs font-semibold pb-2">المنتج :</td>
                                    <td class="text-xs  pb-2 flex">
                                    <span>'.$item->product->name.'</span>
                                    <span class="p-1 bg-gray-500 text-white rounded-md mr-1">'.$item->quantity.'</span>
                                    <a data-value="product" data-id="'.$item->product->id.'" title="عرض طلبات المنتج" href="javascript:void(0)" class="search_by_icon"><svg style="cursor:pointer" class=" w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"></path>
                                  </svg></a>
                                  <a title="عرض التفاصيل" target="_blank" href="'.route('admin.products.edit',$item->product->id).'"><svg style="cursor:pointer" class="w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
                                </svg></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-32 text-xs pb-2 font-semibold">المستخدم:</td>
                                    <td class="text-xs  pb-2">
                                    <span class="flex">'.$item->user->name.'
                                    <a data-value="user" data-id="'.$item->user->id.'" title="عرض طلبات المستخدم" href="javascript:void(0)" class="search_by_icon"><svg style="cursor:pointer" class=" w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"></path>
                                  </svg></a>
                                  <a title="عرض التفاصيل" target="_blank" href="'.($item->user->role_as == 'customer' ? route('admin.users.edit',$item->user_id) : route('admin.distributor.edit',$item->user_id)) .'"><svg style="cursor:pointer" class="w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
                                </svg></a>
                                    </span>
                                    </td>
                                </tr>';
                                if (!empty($item->custom_field)) {
                                    $return .= '<tr>
                                    <td class="w-32 text-xs pb-2 font-semibold"> '.$item->product->company->custom_field.':</td>
                                    <td class="text-xs pb-2 flex">
                                   
                                    <span style="word-wrap: break-word" class="copy_this flex overflow-auto">
                                      <svg style="cursor:pointer" class="w-5 h-5" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"></path>
                                    </svg>
                                    '.$item->custom_field.'
                                    
                                    </span>
                                    <a data-value="field" data-id="'.$item->custom_field.'" title=" " href="javascript:void(0)" class="search_by_icon mr-2"><svg style="cursor:pointer" class=" w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"></path>
                                      </svg></a>
                                    
                                    </td>
                                </tr>';
                                }
                                
                            $return .= '</table>
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$data->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    
   public static function products_table($products){
        $return = '';
        foreach ($products as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 item_drag_company" data-id="'.$item->id.'">

                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="order-tracking">
                                <span class="">#'.$item->id.' </span><br>
                            </div>
                            <div class="order-tracking">
                                <span class=""><input '. ($item->visibility == 'active' ? "checked" : '') .' name="status" value="active" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_visibility"> </span><br>
                            </div>
                            <div class="order-product">
                                <span class="text-xs ">'.$item->name.' </span>
                            </div>
                            <div class="flex items-center">
                                <a href="javascript:void(0)" style="cursor: zoom-in;"><img width="40px" class="show_img_company ml-3 rounded-full gallery " src="'.$item->company->image_url.'" alt=""></a>  
                                <a href="'.route('admin.companies.edit', $item->company->id).'" target="_blank">'.$item->company->name.'</a>
                            </div>
                            <div class="order-product">';
                            if ($item->type == 'manually') {
                                $return .= '<span>تعامل يدوي</span>';
                            }elseif ($item->type == 'apis') {
                                $return .= '<span>apis</span><br><span>'.$item->selected_api.'</span>';
                            }elseif ($item->type == 'numbers') {
                                $return .= '<span>أرقام</span><br><span>'.$item->selected_api.'</span>';
                            }elseif ($item->type == 'cards') {
                                $return .= '<span >قسائم</span><br><span class="'. ($item->productcards->where('status','new')->count() == 0 ? 'text-danger' : 'text-success') .'">'.$item->productcards->where('status','new')->count() . '/' . $item->productcards->count().'</span>';
                            }

                            $return .='</div>
                            <div class="order-product flex items-center">
                                <span class="text-xs ">'.fix_number($item->cost_price).' 
                                </span>
                                <span ><i data-hs-overlay="#hs-focus-management-modal" class="edit_product_price text-lg ri-edit-2-fill text-blue-500 " data-value="'.fix_number($item->cost_price).'" data-id="'.$item->id.'" ></i></span>
                                
                            </div>
                            <div class="order-product">
                                <span class="text-xs ">'.fix_number($item->sale_price).'</span>
                            </div>
                        </div> 
                        <div class="p-4 hidden order-more-details">
                        <div class="grid  grid-cols-2 md:grid-cols-4 gap-3">
                            <div class="">
                                    <span>عرض/إخفاء : </spn><span><input '. ($item->status == 'active' ? "checked" : '') .' name="status" data-model="App\Models\Products" value="active" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"> </spn>
                            </div>
                            <div class="">
                                    <span>متوفر : </spn><span><input '. ($item->visibility == 'active' ? "checked" : '') .' name="visibility" value="active" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_visibility"> </spn>
                            </div>
                            <div class="col-span-4">
                                    <div class="flex">
                                    <a href="javascript:void(0)" style="cursor: zoom-in;"><img width="95px" class=" ml-3  " src="'.$item->company->image_url.'" alt=""></a>  
                                    <div class="mr1" style="font-size: 12px;">
                                        <span>الشركة : </span>
                                        <a class="text-bold font-md" style="font-size: 14px; font-weight: 600;text-decoration: underline; color: #2196F3;" href="'.route('admin.companies.edit', $item->company->id).'" target="_blank">'.$item->company->name.'</a><br>';
                                        
                                        if ($item->company->type == 'manually') {
                                            $return .= '<span>الفئة : تعامل يدوي</span>';
                                        }elseif ($item->company->type == 'apis') {
                                            $return .= '<span>الفئة : apis</span><br><span> مزود الخدمة :'.$item->selected_api.'</span>';
                                        }elseif ($item->company->type == 'numbers') {
                                            $return .= '<span>الفئة : أرقام</span><br><span> مزود الخدمة :'.$item->selected_api.'</span>';
                                        }else {
                                            $return .= '<span >الفئة : قسائم</span><br><span class="'. ($item->productcards->where('status','new')->count() == 0 ? 'text-danger' : 'text-success') .'">'.$item->productcards->where('status','new')->count() . '/' . $item->productcards->count().'</span>';
                                        }
                                        $return .= '<br>
                                        <span>إجمالي الطلبات : '.  $item->orders->count() .'</span><br>
                                       
                                    </div>
                                    </div>
                            </div>
                            <div class="col-span-2 flex justify-end">';
                            if ($item->company->type == 'cards' || $item->selected_api == 'bot_pubg') {
                                $return .= '<a href="'.route('admin.productsdata.show',$item->id).'" target="_blank" class="w-8 h-8 font-bold text-lg ti-btn bg-success text-white dark:focus:ring-offset-white/10"><i class="ri-upload-cloud-2-line"></i></a>';
                            }
                            $return .= '<a href="'.route('admin.products.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                            if (count($item->orders) < 1) {
                                    $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                    <form id="destroy-form" action="'.route('admin.products.destroy', $item->id).'" method="POST" style="display: none;">
                                    <input name="_method" type="hidden" value="delete" />
                                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                                    </form>';
                            }              
                            
                            $return .= '</div>
                        </div>
                            
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$products->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }

    public static function companies_table($companies){
        $return = '';
        foreach ($companies as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 item_drag_company" data-id="'.$item->id.'">
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="order-tracking">
                                <span class="">#'.$item->id.' </span><br>
                            </div>
                            <div class="order-tracking">
                            <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\Company" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"> </span>
                            </div>
                            <div class="flex items-center">
                            <a style="cursor: zoom-in;" href="'.$item->image_url.'" class="cursor-zoom-in md:block hidden" target="_blank"> <img class="gallery w-10 cursor-zoom-in rounded-full" src="'.$item->image_url.'" alt="'.$item->name.'"></a>
                            <span class="mr-1">'.$item->name.'</span>
                            </div>
                            <div class="">';
                            if ($item->type == 'manually') {
                                $return .= '<span>تعامل يدوي</span>';
                            }elseif ($item->type == 'apis') {
                                $return .= '<span>apis</span>';
                            }elseif ($item->type == 'numbers') {
                                $return .= '<span>أرقام</span>';
                            }else {
                                $return .= '<span >قسائم</span>';
                            }
                            $return .='
                            </div>
                            <div class="">';
                                if ($item->enable_qty == 'on') {
                                    $return .='<span class="block text-green-500">مفعلة</span>';
                                    $return .='<span>'.$item->minimum.'</span> - <span class="">'.$item->maximum.'</span>';
                                }else {
                                    $return .='<span class=" text-red-600">غير مفعلة</span>';
                                }
                                
                                $return .=' </span><br>
                            </div>
                            <div class="order-tracking">
                            <span class="">'.(!empty($item->category->name) ? $item->category->name : '') .' </span><br>
                            </div>
                        </div> 
                        <div class="p-4 hidden order-more-details">
                        <div class="grid  grid-cols-2 md:grid-cols-4 gap-3">
                            <div class="">
                                    <span>عرض/إخفاء : </spn><span><input '. ($item->status == 'active' ? "checked" : '') .' name="status" data-model="App\Models\Company" value="active" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"> </spn>
                            </div>
                            <div class="col-span-4">
                                    <div class="flex">
                                    <a href="javascript:void(0)" class="block md:hidden" style="cursor: zoom-in;"><img width="95px" class=" ml-3  " src="'.$item->image_url.'" alt=""></a>  
                                    
                                    <div class="mr-1" style="font-size: 12px;">
                                    <span>التصنيف : '. (!empty($item->category->name) ? $item->category->name : '') .'</span><br>
                                    ';
                                        if ($item->type == 'manually') {
                                            $return .= '<span>الفئة : تعامل يدوي</span>';
                                        }elseif ($item->type == 'apis') {
                                            $return .= '<span>الفئة : apis</span>';
                                        }elseif ($item->type == 'numbers') {
                                            $return .= '<span>الفئة : أرقام</span>';
                                        }else {
                                            $return .= '<span >الفئة : قسائم</span>';
                                        }
                                        $return .= '<br>
                                        <div class="">';
                                            if ($item->enable_qty == 'on') {
                                                $return .='<span class="block text-green-500">الكمية مفعلة</span>';
                                                $return .='<span>أقل عدد: '.$item->minimum.'</span> - <span class="">أكبر عدد: '.$item->maximum.'</span>';
                                            }else {
                                                $return .='<span class=" text-red-600">الكمية غير مفعلة</span>';
                                            }
                                            
                                            $return .=' </span><br>
                                        </div>
                                        <span>إجمالي المنتجات : '.  $item->products->count() .'</span>
                                    </div>
                                    </div>
                            </div>
                            <div class="col-span-2 flex justify-end">';
                           
                            $return .= '
                            <a href="'.route('admin.companies.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                            if (count($item->products) < 1) {
                                    $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                    <form id="destroy-form" action="'.route('admin.companies.destroy', $item->id).'" method="POST" style="display: none;">
                                    <input name="_method" type="hidden" value="delete" />
                                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                                    </form>';
                            }              
                           
                            $return .= '</div>
                        </div>
                            
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$companies->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function companiesNotes_table($notes){
        $return = '';
        foreach ($notes as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="">
                                <span class=""><input type="checkbox" class="ti-form-checkbox mt-0.5 note_checkbox" value="'.$item->id.'"> </span><br>
                            </div>
                            <div class="">
                            <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\CompanyNotes" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"> </span><br>
                            </div>
                            
                            <div>
                            <span class="text-'.$item->type.'">'. $item->text .' </span><br>
                            </div>
                        </div> 
                        <div class="p-4 hidden order-more-details">
                        <div>
                            
                            <div class="col-span-2 flex justify-end">
                            <a href="'.route('admin.notes.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                                    $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                    <form id="destroy-form" action="'.route('admin.notes.destroy', $item->id).'" method="POST" style="display: none;">
                                    <input name="_method" type="hidden" value="delete" />
                                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                                    </form>';
                            $return .= '</div>
                        </div>
                            
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$notes->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function productData_table($pins){
        $return = '';
        $icon = '<svg style="cursor:pointer" class="w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
      </svg>';
        foreach ($pins as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="">
                                <span class="">'. $item->id .'</span><br>
                            </div>
                            <div class="">
                                <span class="">'. ($item->status == 'new' ? '<span class=" w-7 h-7 md:w-8 md:h-8 font-medium rounded-full text-lg ti-btn bg-warning/40 text-dark dark:text-white dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></span>' : '<span class="w-7 h-7 md:w-8 md:h-8 font-medium rounded-full text-lg ti-btn bg-success/40 text-dark dark:text-white text-white dark:focus:ring-offset-white/10"><i class="ri-check-double-line"></i></span>') .'</span><br>
                            </div>
                            <div class="">
                                <span class="text-xs md:text-base">'. $item->code .'</span><br>
                            </div>
                            <div class="">
                                <span class="">'. (!is_null($item->product) ? '<a href="'.route('admin.productsdata.show',$item->product->id).'" class="text-primary">'.$item->product->name.'</a>' : '') .'</span><br>
                            </div>
                            <div class="">
                                <div>'. $item->created_at->format('Y/m/d') .'</div>
                                <div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                            </div>
                            <div class="">
                                <span class="">'. (!is_null($item->user) ? $item->user->name : '') .'</span><br>
                            </div>
                            <div class="">';
                                if (!empty($item->used_in)) {
                                   $return .='<div>'. $item->used_in->format('Y/m/d') .'</div><div>'. $item->used_in->isoFormat('h:mm a') .'</div>';
                                }
                            $return .='
                                
                            </div>

                            
                        </div> 
                        <div class="p-4 hidden order-more-details">
                        <div class="flex mb-2"><span class="font-semibold text-xs">المنتج : </span> <span class="flex">'. (!is_null($item->product) ? $item->product->name .'<a class="inline-block" href="'.route('admin.productsdata.show',$item->product->id).'" target="_blank" class="text-primary">'.$icon.'</a>' : '') .'</span></div>
                      <div class="mb-2"><span class="font-semibold text-xs">تاريخ الرفع : </span> '.$item->created_at->format('Y/m/d'). ' '. $item->created_at->isoFormat('h:mm a').'</div>
                      
                      '. (!is_null($item->user) ?  '<div class="flex mb-2"><span class="font-semibold text-xs">المشتري : </span> '.$item->user->name . '<a class="inline-block" href="'.route('admin.users.edit',$item->user->id).'" target="_blank" class="text-primary">'.$icon.'</a></div>' : '') .'
                       '. (!empty($item->used_in) ? '<div class="mb-2"><span class="font-semibold text-xs">تاريخ الشراء : </span>'. $item->used_in->format('Y/m/d'). ' '. $item->used_in->isoFormat('h:mm a') . '</div>' : '') .'
                            
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$pins->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function admins_table($admins){
        $return = '';
        foreach ($admins as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                        <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            <div class="">
                                <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\User" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></span><br>
                            </div>
                            <div class="">
                                <span class="">'. $item->name .'</span><br>
                            </div>
                            <div class="">
                                <span class="">'. $item->email .'</span><br>
                            </div>
                            <div class="">
                                <span class="">'. $item->phone .'</span><br>
                            </div>
                            <div class="">
                                <span class="">'. (isset($item->permissions) ? $item->permissions->name : 'بدون') .'</span><br>
                            </div>
                            <div class="">';
                            if (!empty($item->lastSeen)) {
                                $return .= '<div>'. $item->lastSeen->format('Y/m/d') .'</div><div>'. $item->lastSeen->isoFormat('h:mm a') .'</div>';
                            }
                                
                            $return .= '</div>
                            
                        </div> 
                        <div class="p-4 hidden order-more-details">
                            <div class="block md:hidden">
                                <div class="text-md mb-2"><span class="font-semibold">الإيميل : </span>'. $item->email .'</div>
                                <div class="text-md mb-2"><span class="font-semibold">الهاتف : </span>'. $item->phone .'</div>
                                <div class="text-md mb-2"><span class="font-semibold">الصلاحية : </span>'.(isset($item->permissions) ? $item->permissions->name : 'بدون').'</div>
                                <div class="text-md mb-2"><span class="font-semibold">أخر إتصال : </span> '. (!empty($item->LastSeen) ? '<div>'. $item->lastSeen->format('Y/m/d') .'</div><div>'. $item->lastSeen->isoFormat('h:mm a') .'</div>' : '') .'</div>
                            </div>
                            <div class="col-span-2 flex justify-end">
                            <a href="'.route('admin.admins.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                                $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                <form id="destroy-form" action="'.route('admin.admins.destroy', $item->id).'" method="POST" style="display: none;">
                                <input name="_method" type="hidden" value="delete" />
                                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                                </form>';
                        $return .= '</div>
                        </div>
                    </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$admins->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function users_table($users){
        $return = '';
        foreach ($users as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class="">'. $item->id .'</span><br>
                                </div>
                                <div class="">
                                    <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\User" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></span><br>
                                </div>
                                <div class="">
                                    <span class=""><a style="cursor: zoom-in;" href="'.$item->image_url.'" class="cursor-zoom-in inline-block " target="_blank"> <img class="gallery w-10 cursor-zoom-in rounded-full" src="'. $item->image_url.'" alt="'.$item->name.'"></a></span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->email .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->phone .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. num_s($item->balance) .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->level->name.'<br>'.num_s($item->level_score) .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. (isset($item->dist) ? $item->dist->name : 'بدون') .'</span><br>
                                </div>
                                <div class="">';
                                if (!empty($item->lastSeen)) {
                                    $return .= '<div>'. $item->lastSeen->format('Y/m/d') .'</div><div>'. $item->lastSeen->isoFormat('h:mm a') .'</div>';
                                }
                                    
                                $return .= '</div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="col-span-2 flex justify-end">
                                        <a href="'.route('admin.users.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                                           if ($item->orders->count() < 1) {
                                                $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                            <form id="destroy-form" action="'.route('admin.users.destroy', $item->id).'" method="POST" style="display: none;">
                                            <input name="_method" type="hidden" value="delete" />
                                                <input type="hidden" name="_token" value="'.csrf_token().'" />
                                            </form>';
                                            }
                                        $return .= '</div>
                                        <div class="block md:hidden ">
                                        <a style="cursor: zoom-in;" href="'.$item->image_url.'" class="cursor-zoom-in inline-block " target="_blank"> <img class="rounded-md gallery w-1/2 cursor-zoom-in" src="'. $item->image_url.'" alt="'.$item->name.'"></a>
                                        </div>
                                        <div>
                                            <div class="">
                                            <div class="mb-2 "><span class="text-xs font-semibold">الإيميل : </span>'. $item->email .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الهاتف : </span>'. $item->phone .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الرصيد : </span>'. num_s($item->balance) .'$</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">المستوى : </span>'. $item->level->name.'/'.num_s($item->level_score) .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الوكيل : </span>'. (isset($item->dist) ? $item->dist->name : 'بدون') .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">عدد الطلبات : </span>'. $item->orders->where('status','completed')->count() .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">أخر إتصال : </span> '. (!empty($item->lastSeen) ? $item->lastSeen->format('Y/m/d') . ' - ' . $item->lastSeen->isoFormat('h:mm a') : '') .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">م. الإيداع : </span>'. $item->deposit->where('status','completed')->sum('total') .'$</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">م. الشحن بقسيمة : </span>'. $item->vouchers->where('status','used')->sum('amount') .'$</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$users->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function dist_table($users){
        $return = '';
        foreach ($users as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class="">'. $item->id .'</span><br>
                                </div>
                                <div class="">
                                    <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\User" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></span><br>
                                </div>
                                <div class="">
                                    <span class=""><a href="'.$item->image_url.'" class="cursor-zoom-in inline-block " target="_blank"> <img class="gallery w-10 cursor-zoom-in rounded-full" src="'. $item->image_url.'" alt="'.$item->name.'"></a></span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->email .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->phone .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. num_s($item->balance) .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. num_s($item->dist_profit) .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. ($item->dists ? $item->dists->count() : 0) .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->commission .'%</span><br>
                                </div>
                                <div class="">';
                                if (!empty($item->lastSeen)) {
                                    $return .= '<div>'. $item->lastSeen->format('Y/m/d') .'</div><div>'. $item->lastSeen->isoFormat('h:mm a') .'</div>';
                                }
                                    
                                $return .= '</div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="col-span-2 flex justify-end mb-2">
                                        <a href="'.route('admin.distributor.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                                            
                                           if ($item->orders->count() == 0 && ($item->dists && $item->dists->count() == 0) && $item->buying_voucher->count() == 0) {
                                            $return .= '<button data-value="'.$item->id.'" class="delete_item w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-delete-bin-4-line"></i></button>
                                            <form id="destroy-form" action="'.route('admin.distributor.destroy', $item->id).'" method="POST" style="display: none;">
                                            <input name="_method" type="hidden" value="delete" />
                                                <input type="hidden" name="_token" value="'.csrf_token().'" />
                                            </form>';
                                        }
                                        $return .= '</div>
                                        <div class="block md:hidden mb-2">
                                        <a style="cursor: zoom-in;" href="'.$item->image_url.'" class="cursor-zoom-in inline-block " target="_blank"> <img class="rounded-md gallery w-1/2 cursor-zoom-in" src="'. $item->image_url.'" alt="'.$item->name.'"></a>
                                        </div>
                                        <div>
                                            <div class="">
                                            <div class="mb-2 "><span class="text-xs font-semibold">الإيميل : </span>'. $item->email .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الهاتف : </span>'. $item->phone .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الرصيد : </span>'. num_s($item->balance) .'$</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">الأرباح : </span>'. num_s($item->dist_profit) .'$</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">نسبة الربح : </span>'. $item->commission .' % '. ($item->earningSystem == 'on' ? 'نضام الربح الخاص مفعل' : '') .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">عدد المستخدمين : </span>'. ($item->dists ? $item->dists->count() : 0) .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">قسائم تم شراءها : </span>'. $item->buying_voucher->count() .'</div>
                                            <div class="mb-2 "><span class="text-xs font-semibold">أخر إتصال : </span> '. (!empty($item->lastSeen) ? $item->lastSeen->format('Y/m/d') . ' - ' . $item->lastSeen->isoFormat('h:mm a') : '') .'</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$users->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
       public static function deposit_requests_table($transactions){
        $return = '';
        foreach ($transactions as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            
                                <div class="">
                                    <span class="">'. $item->tracking .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->user->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->payment->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->amount . $item->currencies->code .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->taxes . $item->currencies->code .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->total .'$</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. ($item->amount - $item->taxes) . $item->currencies->code .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">';
                                        if ($item->status == 'pending'){
                                            $return .='<span class=" text-warning text-xl font-medium "><i class="ri-time-line"></i></span>';
                                        }elseif ($item->status == 'completed'){
                                            $return .='<span class=" text-success text-xl font-medium "><i class="ri-check-line"></i></span>';
                                        }elseif ($item->status == 'reject'){
                                            $return .='<span class=" text-danger text-xl font-medium "><i class="ri-forbid-2-line"></i></span>';
                                        }
                                    
                                    $return .='</span><br>
                                </div>
                                <div class="">
                                <div>'. $item->created_at->format('Y/m/d') .'</div><div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div >';
                                        if (request()->user()->can('requestupdate', PaymentMethods::class)) {
                                        
                                        $return .='<div class="text-left mb-1">'. 
                                            ( $item->status != 'completed'  ? '<button data-value="'.$item->id.'" class="confirm_order rounded-full w-8 h-8 font-bold text-lg ti-btn bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>' : '')
                                            
                                            . ( $item->status != 'reject' ? '<button data-value="'.$item->id.'" class="reject_order rounded-full w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>' : '');
                                        }
                                        $return .='</div>
                                        <div class="mb-2 flex items-center"><span class="text-xs font-semibold ml-2">الصورة : </span><a href="javascript:void(0)" class="" style="cursor: zoom-in;"><img width="32px" height="32px" class="w-8 h-8 ml-2 gallery " src="'.$item->image_url.'" alt=""></a></div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">وسيلة الدفع : </span>'. $item->payment->name .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">العملة : </span>'. $item->currencies->name .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">المبلغ المدفوع : </span>'. $item->amount .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">العمولة : </span>'. $item->taxes .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">المجموع : </span>'. $item->total .'$</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">المبلغ المستلم : </span>'. ($item->amount - $item->taxes) .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">ملاحضات : </span>'. $item->notes .'</div>
                                        ';
                                        if (!empty($item->reason) && $item->status == 'reject') {
                                            $return .= '<div class="mb-2 "><span class="text-xs font-semibold">سبب الرفض : </span>'. $item->reason .'</div>';
                                        }
                                        $return .= '<div class="mb-2 "><span class="text-xs font-semibold">تاريخ الطلب : </span>'. $item->created_at->format('Y/m/d') .' - '. $item->created_at->isoFormat('h:mm a') .'</div>

                                    </div>
                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$transactions->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
     public static function withdraws_requests_table($withdrawals){
        $return = '';
        foreach ($withdrawals as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                            
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->tracking .'</span>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->user->name .'</span>
                                </div>
                                <div class="">
                                    <p class="font-semibold">'. num_s($item->amount) .'$</p>
                                    <span class="text-danger text-xs">'. num_s($item->prev_balance) .'</span>
                                    <span class="text-success text-xs">'. num_s($item->new_balance) .'</span>
                                   
                                </div>
                                <div class="">
                                    <span class="">'. $item->notes .'</span>
                                </div>
                                <div class="">
                                    <span class="">';
                                        if ($item->status == 'waiting'){
                                            $return .='<span class=" text-warning text-xl font-medium "><i class="ri-time-line"></i></span>';
                                        }elseif ($item->status == 'completed'){
                                            $return .='<span class=" text-success text-xl font-medium "><i class="ri-check-line"></i></span>';
                                        }elseif ($item->status == 'rejected'){
                                            $return .='<span class=" text-danger text-xl font-medium "><i class="ri-forbid-2-line"></i></span>';
                                        }
                                    
                                    $return .='</span><br>
                                </div>
                                <div class="">
                                <div>'. $item->created_at->format('Y/m/d') .'</div><div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div >';
                                        if (request()->user()->can('update', $item)) {
                                        
                                        $return .='<div class="text-left mb-1">'. 
                                            ( $item->status != 'completed'  ? '<button data-value="'.$item->id.'" class="confirm_order rounded-full w-8 h-8 font-bold text-lg ti-btn bg-green-500 text-white hover:bg-green-600 focus:ring-green-500 dark:focus:ring-offset-white/10"><i class="ri-check-line"></i></button>' : '')
                                            . ( $item->status != 'rejected' ? '<button data-value="'.$item->id.'" class="reject_order rounded-full w-8 h-8 font-bold text-lg ti-btn bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>' : '');
                                        }
                                        $return .='</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">رقم العملية : </span>'. $item->tracking .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">المستخدم : </span>'. $item->user->name .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">المبلغ : </span>'. num_s($item->amount) .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">ملاحضات : </span>'. $item->notes .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">تاريخ الطلب : </span>'. $item->created_at->format('Y/m/d') .' - '. $item->created_at->isoFormat('h:mm a') .'</div>

                                    </div>
                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$withdrawals->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function payment_methods_table($payments){
        $return = '';
        foreach ($payments as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class=""><input '. ($item->status == 'active' ? 'checked' : '') .' name="status" value="active" data-model="App\Models\PaymentMethods" data-id="'.$item->id.'" type="checkbox" id="hs-small-switch" class="ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5 change_data_status"></span><br>
                                </div>
                                <div class="">
                                <a href="'.$item->image_url.'" class="inline-block " target="_blank"> <img class=" w-10 h-10" src="'.$item->image_url.'" alt="'.$item->name.'"></a>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->value .'</span><br>
                                </div>
                                <div class="">
                                    <span class="">'. $item->comission .'</span><br>
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">معلومات الدفع : </span>'. $item->value .'</div>
                                        <div class="mb-2 "><span class="text-xs font-semibold">ملاحظات : </span>'. $item->description .'</div>
                                        <div class="flex justify-end">';
                                        $return .= '
                                        <a href="'.route('admin.payments.edit',$item->id).'" target="_blank" data-value="'.$item->id.'" class="w-8 h-8 font-bold text-lg ti-btn bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-white/10"><i class="ri-edit-line"></i></a>';
                                        $return .= '</div>
                                    </div>

                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$payments->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
     public static function charge_table($payments){
        $return = '';
        foreach ($payments as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->tracking .'</span><br>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->user->name .'</span><br>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. ($item->user->role_as == 'customer' ? 'مستخدم' : 'وكيل') .'</span><br>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. ($item->type == 'add' ? ' إضافة ' : ' سحب ')  .'</span><br>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs '.($item->type == 'add' ? ' text-success ' : ' text-danger ') .'">'. $item->amount .'</span>
                                </div>
                                <div class="">
                                   <div class="text-green-600">'.num_s($item->prevbalance).'</div> <div class="text-danger">'.num_s($item->new_balance).'</div>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->notes .'</span>
                                </div>
                                <div class="">
                                     <div>'. $item->created_at->format('Y/m/d') .'</div><div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">نوع المستخدم : </span>'. ($item->user->role_as == 'customer' ? 'مستخدم' : 'وكيل') .'</div>
                                        <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">الرصيد : </span><span class="text-green-600">'.num_s($item->prevbalance).'</span> <span class="text-danger">'.num_s($item->new_balance).'</span></div>
                                        <div class="mb-2"><span class="text-xs font-semibold">ملاحظات : </span>'. (!empty($item->notes) ? $item->notes : 'بدون') .'</div>
                                        <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">تاريخ الإضافة : </span>'. $item->created_at->format('Y/m/d') .' - '. $item->created_at->isoFormat('h:mm a') .'</div>

                                    </div>
                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$payments->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
    public static function userlogs_table($payments){
        $return = '';
        $arr = ['neworder','canceldeposit','substractsolde'];
        $status_arr = [
            'neworder' => 'طلب جديد',
            'rejectedorder' => 'تعويض على طلبية',
            'byvoucher' => 'الشحن بقسيمة',
            'addsolde' => 'إضافة رصيد',
            'substractsolde' => 'سحب رصيد',
            'newdeposit' => 'إيداع جديد',
            'canceldeposit' => 'إيداع ملغى تم قبوله مسبقا',
            'complteRorder' => 'طلب مكتمل تم رفضه مسبقا'
        ];
        foreach ($payments as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class="md:text-base text-xs">#'. $item->action_id .'</span>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->user->name .'</span>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs '. (in_array($item->action , $arr) ? 'text-danger' : 'text-success') .' ">'. num_s($item->amount) .'$</span>
                                    <div class="text-xs md:hidden block"><span class="text-green-600">'.num_s($item->prev_balance).'</span> <span class="text-danger">'.num_s($item->new_balance).'</span></div>
                                </div>
                                <div class="">
                                    <div class="text-green-600">'.num_s($item->prev_balance).'</div> <div class="text-danger">'.num_s($item->new_balance).'</div>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs" >'. ( $status_arr[$item->action] ?? '') .'</span>
                                </div>
                                <div class="">
                                     <div>'. $item->created_at->format('Y/m/d') .'</div><div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">بتاريخ : </span>'. $item->created_at->format('Y/m/d') .' - '. $item->created_at->isoFormat('h:mm a') .'</div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$payments->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
      public static function vouchers_table($vouchers){
        $return = '';
        
        foreach ($vouchers as $item) {
            $return .= '<div class="odd:bg-gray-100 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800" >
                            <div data-id="'.$item->id.'" class="order-wrapper flex justify-around py-2 items-center  cursor-pointer px-2 order-datatable-td">
                                <div class="">
                                    <span class="copy_this md:text-base text-xs">'. $item->code .'</span>
                                    <span class="text-xs block">'. (!empty($item->dist) ? 'المشتري : '. $item->dist->name : '') .'</span>
                                  
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. $item->amount .'</span>
                                    ' . (!empty($item->dist) ? '<div class="text-xs "><span class="text-green-600">'.num_s($item->prev_balance).'</span> <span class="text-danger">'.num_s($item->new_balance).'</span></div>' : '')  .'
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. ($item->status == 'new' ? '<span class="w-8 h-8 font-medium rounded-full text-lg ti-btn bg-warning/40 text-dark dark:text-white dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></span>' : '<span class="w-8 h-8 font-medium rounded-full text-lg ti-btn bg-success/40 text-dark dark:text-white text-white dark:focus:ring-offset-white/10"><i class="ri-check-double-line"></i></span>') .'</span>
                                </div>
                                <div class="">
                                     <div>'. $item->created_at->format('Y/m/d') .'</div><div>'. $item->created_at->isoFormat('h:mm a') .'</div>
                                </div>
                                <div class="">
                                    <span class="md:text-base text-xs">'. (!empty($item->user) ? $item->user->name : '-') .'</span>
                                </div>
                                <div class="">';
                                if ($item->used_in) {
                                    $return .= '<span class="md:text-base text-xs">
                                    <div>'. $item->used_in->format('Y/m/d') .'</div><div>'. $item->used_in->isoFormat('h:mm a') .'</div>
                                    </span>';
                                }
                                $return .='
                                    
                                </div>
                            </div> 
                            <div class="p-4 hidden order-more-details">
                                <div class="grid md:grid-cols-2 grid-cols-1 gap-2">
                                    <div>
                                        <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">تاريخ الإنشاء : </span>'. $item->created_at->format('Y/m/d') .' - '. $item->created_at->isoFormat('h:mm a') .'</div>
                                        ';

                                        if (!empty($item->used_in) && !empty($item->user)) {
                                            $return .= '
                                            <div class="mb-2 md:hidden flex"><span class="text-xs font-semibold">المستخدم : </span>'. $item->user->name . '<a title="عرض التفاصيل" target="_blank" href="'.($item->user->role_as == 'customer' ? route('admin.users.edit',$item->user->id) : route('admin.distributor.edit',$item->user->id)) .'"><svg style="cursor:pointer" class="w-5 h-5 mr-1" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"> <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path> </svg></a>' .'</div>
                                            <div class="mb-2 md:hidden block"><span class="text-xs font-semibold">تاريخ الإستخدام : </span>'. $item->used_in->format('Y/m/d') .' - '. $item->used_in->isoFormat('h:mm a') .'</div>';
                                        }
                                        $return .= '
                                    </div>
                                </div>
                            </div>
                        </div>';
        }
            $return .= '<div class="pagination_orders overflow-auto"> 
                    '.$vouchers->onEachSide(1)->links().'
                </div>';
        
        return $return;
    }
}