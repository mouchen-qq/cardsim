<?php

namespace App\Http\Controllers\api;

use App\Models\Company;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{ 
    public function index(Request $request){

        $user = $request->user();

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

        $perPage = $request->perPage ?? 12;

        $companies = $companies->whereHas('products', function($query){
            $query->where('status', 'active');
        })->visible($user->role_as)->orderBy('sortby')->paginate($perPage);
        
        
        $data = $companies->map(function ($company) use ($user) {

            if ($company->cities_visibility == 'all' || ($company->cities_visibility == 'only_for' && in_array($user->city,$company->selected_cities)) || ($company->cities_visibility == 'all_except' && !in_array($user->city,$company->selected_cities))) {
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                    'category' => $company->category->name ?? null,
                    'image' => $company->image_url
                ];
            }
        });
       
        return [
            'total' => $companies->total(),
            'companies' => $data,
            'current_page' => $companies->currentPage(),
            'last_page' => $companies->lastPage(),
            'per_page' => $companies->perPage(),
            'from' => $companies->firstItem(),
            'to' => $companies->lastItem(),
        ];
 

    }

}
