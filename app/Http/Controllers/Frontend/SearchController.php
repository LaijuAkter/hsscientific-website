<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SearchController extends Controller

{ 
    
    public function index(Request $request)
{
    $keyword = trim($request->input('keyword'));

    if (!$keyword) {
        $products = collect();
        $categories = collect();
        $subcategories = collect();
    } else {
        // Get matching categories and subcategories by name
        $categories = Category::where('name', 'LIKE', $keyword . '%')->get();
        $subcategories = SubCategory::where('name', 'LIKE', $keyword . '%')->get();

        // Get products matching the keyword by name
        $products = Product::where('name', 'LIKE', $keyword . '%');

        // Also get products under matched categories
        if ($categories->isNotEmpty()) {
            $categoryIds = $categories->pluck('id')->toArray();
            $products = $products->orWhereIn('category_id', $categoryIds);
        }

        // Also get products under matched subcategories
        if ($subcategories->isNotEmpty()) {
            $subcategoryIds = $subcategories->pluck('id')->toArray();
            $products = $products->orWhereIn('sub_category_id', $subcategoryIds);
        }

        $products = $products->get();
    }

    return view('frontend.pages.search', compact('keyword', 'products', 'categories', 'subcategories'));
}

}