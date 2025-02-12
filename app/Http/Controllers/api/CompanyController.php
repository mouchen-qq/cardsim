<?php

namespace App\Http\Controllers\api;

use App\Models\Company;
use App\Models\CompanyNotes;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class CompanyController extends Controller
{ 
    public function index(Request $request){

        

        $token = $request->bearerToken();
        $accessToken = PersonalAccessToken::findToken($token);

        $companies = Company::Query(); 
        
        $search = $request->search;
        if ($search) {
            $companies->where('name','LIKE', "%{$search}%");
        }

        $category = $request->category;
        if ($category) {
            $companies->whereHas('category', function ($query) use ($category) {
                $query->where('name', 'LIKE', "%{$category}%");
            });
        } 
        if ($accessToken) {
            $user = $accessToken->tokenable;
            $companies = $companies->whereHas('products', function($query){
                $query->where('status', 'active');
            })->visible($user->role_as)->orderBy('sortby')->get();
            $data = $companies->map(function ($company) use ($user) {

                if ($company->cities_visibility == 'all' || ($company->cities_visibility == 'only_for' && in_array($user->city,$company->selected_cities)) || ($company->cities_visibility == 'all_except' && !in_array($user->city,$company->selected_cities))) {
                    $notes = CompanyNotes::where('companies_id','LIKE','%"'.$company->id.'"%')->where('status','active')->get(['id', 'type', 'text'])->toArray();
                    return [
                        'id' => $company->id,
                        'name' => $company->name,
                        'category' => $company->category->name ?? null,
                        'image' => $company->image_url,
                        'status' => $company->status,
                        'notes' => $notes
                    ];
                }
                return null;
            })->filter();
        }else{

            $companies = $companies->whereHas('products', function($query){
                $query->where('status', 'active');
            })->where('cities_visibility','all')->orderBy('sortby')->get();

            $data = $companies->map(function ($company) {

                    $notes = CompanyNotes::where('companies_id','LIKE','%"'.$company->id.'"%')->where('status','active')->get(['id', 'type', 'text'])->toArray();
                    return [
                        'id' => $company->id,
                        'name' => $company->name,
                        'category' => $company->category->name ?? null,
                        'image' => $company->image_url,
                        'status' => $company->status,
                        'notes' => $notes
                    ];
            })->filter();
        }
        
        
        
        
        if (count($data->values()) > 0) {
            return response()->json([
                'status' => true,
                'data' => $data->values()
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'no companies found' 
            ]);
        }
        
 

    }

}
