<?php

namespace App\Http\Controllers\api;

use App\Models\Categories;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{ 
    public function index(Request $request, $id){

        $user = $request->user();

        $company = Company::find($id);

        if (!$company || $company->status != 'active') {
            return response()->json(['message' => 'Company not found'] , 404);
        }

        $products = $company->products()->where('status','active')->orderBy('sortBy')->get();

        $data = $products->map(function ($product) use ($user) {

            if ($product->cities_visibility == 'all' || ($product->cities_visibility == 'only_for' && in_array($user->city, $product->selected_cities)) || ($product->cities_visibility == 'all_except' && !in_array($user->city, $product->selected_cities))) {
                
                $status = 'active';
                if ($product->visibility != 'active') {
                    $status = 'inactive';
                }elseif ($product->company->type == 'cards' && $product->productcards->where('status','new')->count() == 0) {
                    $status = 'inactive';
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => fix_number(sale_price($product,$user)),
                    'quantite' => $product->company->enable_qty == 'on' ? [
                        'min' => $product->company->minimum,
                        'max' => $product->company->maximum,
                    ] : null,
                    'field' => $product->company->enable_field == 'on' ? [
                        'name' => $product->company->custom_field,
                        'field_check' => $product->company->check_player_enable == 'on' ? true : false,
                        'field_check_type' => $product->company->check_player_enable == 'on' ? $product->company->check_player_type : '',
                        'field_check_required' => $product->company->check_player_enable == 'on' && $product->company->check_player_required == 'yes' ? true : false,
                    ] : null,
                    'status' => $status,
                    'image' => $product->company->image_url
                ];
            }
            
            return null;
        })->filter();

        return response()->json($data->values());

    }

}
