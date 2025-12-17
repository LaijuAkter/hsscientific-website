<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Throwable;

class WebProductController extends Controller 
{
  public function categoryProduct($slug)
{
    try {
        // Get the selected category
        $category = Category::where('slug', $slug)->firstOrFail();

        // Get products only for this category
        $products = $category->products()
        ->where('status', 'active')        
        ->where('category_id', $category->id)
        ->get();

        // Get all categories with subcategories for the sidebar
        $allCategories = Category::with('subcategories')
            ->where('status', 'active')
            ->get();

        // Pass to the view
        return view('frontend.pages.shops', compact('category', 'products', 'allCategories'));
    } catch (Throwable $e) {
        return redirect()->back()->with('error', 'Unable to load category products. Please try again.');
    }
}


public function productDetails($slug) 
{
    try {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $cata_id = $product->category_id;
        $subcata_id = $product->sub_category_id;

        $category = Category::where('id', $cata_id)->firstOrFail();

        // Only fetch subcategory if exists
        $subcategory = $subcata_id ? SubCategory::where('id', $subcata_id)->first() : null;

        // Related products query
        if ($subcata_id === null) {
            $related_products = Product::where('category_id', $cata_id)
                ->where('id', '!=', $product->id)
                ->where('status', 'active')
                ->take(8)
                ->get();
        } else {
            $related_products = Product::where('sub_category_id', $subcata_id)
                ->where('id', '!=', $product->id)
                ->where('status', 'active')
                ->take(8)
                ->get();
        }

        return view('frontend.pages.product_details', compact('product', 'related_products', 'category', 'subcategory'));

    } catch (Throwable $e) {
        return redirect()->back()->with('error', 'Unable to load product details. Please try again.');
    }
}


public function show($slug)
{
    $subcategory = SubCategory::where('slug', $slug)->firstOrFail();

    $products = $subcategory->products()
        ->where('status', 'active')
        ->get();

    return view('frontend.pages.sub_category', compact('subcategory', 'products'));
}


    
}
