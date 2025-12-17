<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $category = Category::all();
            $sub_category = SubCategory::all();
            $product = Product::orderBy('id', 'asc')->get();
            return view('backend.pages.product.product_management', compact('product', 'category', 'sub_category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load product list.');
        }
    }

    public function create()
    {
        try {
            $product = Product::all();
            $sub_category = SubCategory::all();
            $category = Category::all();
            return view('backend.pages.product.product_management', compact('product', 'category', 'sub_category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load product creation page.');
        }
    }

   public function store(Request $request)
{
    $validation = Validator::make(
        $request->all(),
        [
            'name' => 'required',
            'price' => 'required|numeric',
            'offer_price' => 'nullable|numeric',
            'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img4' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
        ]
    );

    if ($validation->fails()) {
        return redirect()->back()
            ->withErrors($validation)
            ->withInput()
            ->with('error', 'Validation failed. Please check the inputs.');
    }

    try {
        $image = FileUploadService::fileUpload($request->file('image'), '/products');
        $img2 = $request->hasFile('img2') ? FileUploadService::fileUpload($request->file('img2'), '/products') : null;
        $img3 = $request->hasFile('img3') ? FileUploadService::fileUpload($request->file('img3'), '/products') : null;
        $img4 = $request->hasFile('img4') ? FileUploadService::fileUpload($request->file('img4'), '/products') : null;

        Product::create([
    'name' => $request->name,
    'price' => $request->price,
    'offer_price' => $request->offer_price ?? 0,
    'stock' => $request->has('stock') ? 1 : 0,
    'category_id' => $request->category_id,
    'sub_category_id' => $request->sub_category_id,
    'slug' => str()->slug($request->name),
    'description' => $request->description,
    'model' => $request->model ?? null,
    'brand' => $request->brand ?? null,
    'warranty' => $request->warranty ?? null,
    'image' => $image,
    'img2' => $img2,
    'img3' => $img3,
    'img4' => $img4,
    'feature' => $request->has('feature') ? 1 : 0,
    'best_seller' => $request->has('best_seller') ? 1 : 0,
    'trending' => $request->has('trending') ? 1 : 0,
]);


        return redirect()->route('admin.product.create')->with('success', 'Product inserted successfully!');
    } catch (Throwable $e) {
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
}



    public function edit($id)
    {
        try {
            $category = Category::all();
            $sub_category = SubCategory::all();
            $product = Product::findOrFail($id);
            return view('backend.pages.product.product_edit', compact('product', 'category', 'sub_category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load product edit form.');
        }
    }

   public function update(Request $request, $id)
{
    $validation = Validator::make(
        $request->all(),
        [
            'name' => 'required',
            'price' => 'required|numeric',
            'offer_price' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
            'img4' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8048',
        ]
    );

    if ($validation->fails()) {
        return redirect()->back()
            ->withErrors($validation)
            ->withInput()
            ->with('error', 'Validation failed. Please check the inputs.');
    }

    try {
        $product = Product::findOrFail($id);

        // Handle image updates
        $image = $product->image;
        if ($request->hasFile('image')) {
            $image = FileUploadService::fileUpload($request->file('image'), '/products');
            FileUploadService::deleteFile($product->image, 'images/products/');
        }

        $img2 = $product->img2;
        if ($request->hasFile('img2')) {
            $img2 = FileUploadService::fileUpload($request->file('img2'), '/products');
            FileUploadService::deleteFile($product->img2, 'images/products/');
        }

        $img3 = $product->img3;
        if ($request->hasFile('img3')) {
            $img3 = FileUploadService::fileUpload($request->file('img3'), '/products');
            FileUploadService::deleteFile($product->img3, 'images/products/');
        }

        $img4 = $product->img4;
        if ($request->hasFile('img4')) {
            $img4 = FileUploadService::fileUpload($request->file('img4'), '/products');
            FileUploadService::deleteFile($product->img4, 'images/products/');
        }

    $product->update([
        'name' => $request->name,
        'price' => $request->price,
        'offer_price' => $request->offer_price ?? 0,
        'category_id' => $request->category_id,
        'sub_category_id' => $request->sub_category_id,
        'slug' => str()->slug($request->name),
        'description' => $request->description,
        'status' => $request->status,
        'model' => $request->model ?? null,
        'brand' => $request->brand ?? null,
        'warranty' => $request->warranty ?? null,
        'image' => $image,
        'img2' => $img2,
        'img3' => $img3,
        'img4' => $img4,
        'stock' => $request->has('stock') ? 1 : 0,
        'feature' => $request->has('feature') ? 1 : 0,
        'best_seller' => $request->has('best_seller') ? 1 : 0,
        'trending' => $request->has('trending') ? 1 : 0,
    ]);


        return redirect()->route('admin.product.create')->with('success', 'Product updated successfully!');
    } catch (Throwable $e) {
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
}


    public function destroy($id)
    { 
        // echo $id;
        // exit();
        try {
            $product = Product::findOrFail($id);

            if ($product->image) {
                FileUploadService::deleteFile($product->image, 'public/images/products/');
            }            

            $product->delete($id);

            return redirect()->back()->with('success', 'Product deleted successfully!');
            
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete the product. Please try again.');
        }
    }
}
