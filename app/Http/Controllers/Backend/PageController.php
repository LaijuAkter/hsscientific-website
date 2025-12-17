<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpParser\ErrorHandler\Throwing;
use Throwable;

class PageController extends Controller
{
    public function index()
    {
        $page = Page::all();
        return view('backend.pages.pageManage.page_management', compact('page'));
    }



    public function store(Request $request)
    {

        $validation = Validator::make($request->all(), [
            // 'page_id' => 'required|integer',
            'page_name' => 'required|string',
            'slug' => 'required|string',
        ]);

        if ($validation->fails()) {
            return redirect()->back()
                ->withErrors($validation)
                ->withInput()
                ->with('PageUpdateError', 'Validation failed. Please check the inputs.');
        }

        $pages = new Page();
        // $pages->page_id = $request->page_id;
        $pages->page_name = $request->page_name;
        $pages->slug = $request->slug;
        $pages->save();

        return redirect()->route('admin.page.index')
            ->with('PageAddSuccess', 'Page content inserted successfully!');
    }



    public function showMenu()
    {
        $pages = Page::all();
        return view('frontend.layouts.header', compact('pages'));
    }



    public function edit($id)
    {
        $page = Page::findOrFail($id); // ✅ single model
        return view('backend.pages.pageManage.edit', compact('page')); // pass as $page
    }


    public function update(Request $request, $id)
    {
        $validation = Validator::make($request->all(), [
            // 'page_id' => 'required|integer',
            'page_name' => 'required|string',
            'slug' => 'required|string',
        ]);

        if ($validation->fails()) {
            return redirect()->back()
                ->withErrors($validation)
                ->withInput()
                ->with('PageUpdateError', 'Validation failed. Please check the inputs.');
        }

        $page = Page::find($id);
        if (!$page) {
            return redirect()->back()
                ->with('PageUpdateError', 'Page not found.');
        }

        // $page->page_id = $request->page_id;
        $page->page_name = $request->page_name;
        $page->slug = $request->slug;
        $page->save();

        return redirect()->route('admin.page.index')
            ->with('PageUpdateSuccess', 'Page content updated successfully!');
    }


       public function destroy($id)
    {
    $page = Page::findOrFail($id);
    $page->delete();

    return redirect()->back()->with('PageDeleteSuccess', 'Page deleted successfully!');
   }



public function show($slug)


{
    $page = Page::where('slug', $slug)->firstOrFail();

    $page_cont = PageContent::where('page_id', $page->id)
        ->where('image_only', '0')
        ->get();

    $page_img = PageContent::where('page_id', $page->id)
        ->where('image_only', 1)
        ->get();

    $category = Category::where('status', 'active')->get();
    return view('frontend.pages.allpage', compact('page', 'page_cont', 'page_img','category'));
}


    
}
