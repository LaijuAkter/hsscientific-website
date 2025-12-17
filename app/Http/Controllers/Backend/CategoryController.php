<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Throwable;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $category = Category::orderBy('id', 'asc')->get();
            return view('backend.pages.category.category_management', compact('category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load categories.');
        }
    }

    public function create()
    {
        try {
            $category = Category::all();
            return view('backend.pages.category.category_management', compact('category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to load the category creation page.');
        }
    }

    public function store(Request $request)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:7048'
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()->with('error', 'Validation failed. Please check the inputs.');
        }

        try {
            $image = FileUploadService::fileUpload($request->file('image'), '/categories');

            Category::create([
                'name' => $request->name,
                'slug' => str()->slug($request->name),
                'description' => $request->description,
                'image' => $image
            ]);

            return redirect()->route('admin.category.create')->with('success', 'Category inserted successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        try {
            $categories = Category::all();
            $category = Category::findOrFail($id);
            return view('backend.pages.category.category_edit', compact('category', 'categories'));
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
            $category = Category::findOrFail($id);

            $image = $category->image;

            if ($request->hasFile('image')) {
                $image = FileUploadService::fileUpload($request->file('image'), '/categories');
                FileUploadService::deleteFile($category->image, 'images/categories/');
            }

            $category->update([
                'name' => $request->name,
                'slug' => str()->slug($request->name),
                'description' => $request->description,
                'status' => $request->status,
                'image' => $image
            ]);

            return redirect()->route('admin.category.create')->with('success', 'Category updated successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            $category->delete();

            if ($category->image) {
                FileUploadService::deleteFile($category->image, 'images/categories/');
            }

            return redirect()->route('admin.category.create')->with('success', 'Category deleted successfully!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete the category. Please try again.');
        }
    }

     public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        // $page_cont = Page_content::where('page_id', $page->page_id)
        //     ->where('image_only', '0')
        //     ->get();

        // $page_img = Page_content::where('page_id', $page->page_id)->where('image_only', 1)->get();


        return view('frontend.pages.category', compact('category'));
    }
    






}
