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

class SubCategoryController extends Controller
{
    public function index()
    {
        try {
            $sub_category = SubCategory::orderBy('id', 'asc')->get();
            return view('backend.pages.sub_category.sub_category_management', compact('sub_category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load sub-categories.');
        }
    }

    public function create()
    {
        try {
            $sub_category = SubCategory::orderBy('id', 'asc')->get();
            $category = Category::all();
            return view('backend.pages.sub_category.sub_category_management', compact('category', 'sub_category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load sub-category creation page.');
        }
    }

    public function store(Request $request)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif|max:7048'
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()->with('error', 'Validation failed. Please check the inputs.');
        }

        try {
            $image = FileUploadService::fileUpload($request->file('image'), '/sub_categories');

            SubCategory::create([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'slug' => str()->slug($request->name),
                'description' => $request->description,
                'image' => $image
            ]);

            return redirect()->route('admin.sub.category.create')->with('success', 'Sub-Category inserted successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        try {
            $categories = Category::all();
            $sub_category = SubCategory::findOrFail($id);
            return view('backend.pages.sub_category.sub_category_edit', compact('sub_category', 'categories'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load the edit form.');
        }
    }

    public function update(Request $request, $id)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:7048'
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()->with('error', 'Validation failed. Please check the inputs.');
        }

        try {
            $sub_category = SubCategory::findOrFail($id);

            $image = $sub_category->image;

            if ($request->hasFile('image')) {
                $image = FileUploadService::fileUpload($request->file('image'), '/sub_categories');
                FileUploadService::deleteFile($sub_category->image, 'images/sub_categories/');
            }

            $sub_category->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'slug' => str()->slug($request->name),
                'description' => $request->description,
                'status' => $request->status,
                'image' => $image
            ]);

            return redirect()->route('admin.sub.category.create')->with('success', 'Sub-Category updated successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $sub_category = SubCategory::findOrFail($id);

            $sub_category->delete();

            if ($sub_category->image) {
                FileUploadService::deleteFile($sub_category->image, 'images/sub_categories/');
            }

            return redirect()->route('admin.sub.category.create')->with('success', 'Sub-Category deleted successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete the sub-category. Please try again.');
        }
    
    }

       


    public function createSlug()
{
   
    $sub_categories = SubCategory::all();


    foreach ($sub_categories as $sub_category) {
        
        $slug = \Illuminate\Support\Str::slug($sub_category->name);

      
        $sub_category->update([
            'slug' => $slug
        ]);
    }

  
    return 'Slugs created successfully!';
}


// public function show($slug)
//     {
//         $subcategory = SubCategory::where('slug', $slug)->firstOrFail();
        
//         $products = $subcategory->products()
//         ->where('category_id ', $subcategory->id)
//         ->where('status', 'active')
//         ->get();

//         return view('frontend.pages.sub_category', compact('subcategory','products'));
//     }


}
