<?php

namespace App\Http\Controllers\api;

use App\Models\Categories;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{ 
    public function index(){

        $categoriesData = Categories::where('status','active')->get();

        $data = $categoriesData->map(function ($category) {

            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'image' => $category->image_url,
            ];
        });

        return response()->json($data);

    }

}
