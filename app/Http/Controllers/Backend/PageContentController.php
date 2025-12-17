<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Page_content;
use App\Models\PageContent;
use Illuminate\Http\Request;

use App\Services\FileUploadService;
use Illuminate\Support\Facades\Validator;
use Throwable;

class PageContentController extends Controller
{
    public function index()

    {
        $pages = Page::all();
        $page_content = PageContent::orderBy('id', 'asc')->get();
        return view('backend.pages.pageContent.pageContentManage', compact('page_content', 'pages'));
    }


   public function store(Request $request)
{
    $validation = Validator::make(
        $request->all(),
        [
            'page_id' => 'required|exists:pages,id',
            'para_title' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'pdf_link' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]
    );

    if ($validation->fails()) {
        return redirect()->back()
            ->withErrors($validation)
            ->withInput()
            ->with('PageAddError', 'Validation failed. Please check the inputs.');
    }

    try {
        $image = FileUploadService::fileUpload($request->file('image'), 'page_content');
        $file = FileUploadService::pdfUpload($request->file('pdf_link'), 'page_content/pdf');

        // $page = Page::findOrFail($request->page_id);

        PageContent::create([
            'page_id' => $request->page_id,
            'para_title' => $request->para_title,
            'detail' => $request->detail,
            'image' => $image,
            'pdf_link' => $file,
            'image_only' => $request->has('image_only') ? 1 : 0,
        ]);

        return redirect()->route('admin.page_content.index')
            ->with('PageAddSuccess', 'Page content inserted successfully!');
    } catch (Throwable $e) {
        return redirect()->back()
            ->withInput()
            ->with('PageAddError', 'Something went wrong: ' . $e->getMessage());
    }
}

    public function edit($id)
    {
        $page_content = PageContent::all();
        $page = PageContent::where('id', $id)->first();
        $pages = Page::all();
        return view('backend.pages.pageContent.edit', compact('page_content', 'page', 'pages'));
    }


    public function update(Request $request, $id)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'page_id' => 'required|exists:pages,id',
                'para_title' => 'max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'pdf_link' => 'nullable|mimes:pdf,doc,docx|max:5120'
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()
                ->withErrors($validation)
                ->withInput()
                ->with('PageUpdateError', 'Validation failed. Please check the inputs.');
        }

        try {
            $page_content = PageContent::findOrFail($id);
            $page = Page::findOrFail($request->page_id);

            // Handle image
            if ($request->hasFile('image')) {
                if (!empty($page_content->image)) {
                    FileUploadService::deleteFile($page_content->image, 'page_content/');
                }
                $image = FileUploadService::fileUpload($request->file('image'), 'page_content');
            }  else {
                if (!empty($page_content->image)) {
                     $image = $page_content->getRawOriginal('image');                   
                }
                else{
                    $image = null;
                }
            }

            // Handle PDF/file
            if ($request->hasFile('pdf_link')) {
                if (!empty($page_content->pdf_link)) {
                    FileUploadService::deleteFile($page_content->pdf_link, 'page_content/');
                }
                $file = FileUploadService::fileUpload($request->file('pdf_link'), 'page_content');
            } else {
                if (!empty($page_content->pdf_link)) {
                    FileUploadService::deleteFile($page_content->pdf_link, 'page_content/');
                }
                $file = null;
            }

            // Update the content
            $page_content->update([
                'page_id' => $request->page_id,
                'para_title' => $request->para_title,
                'detail' => $request->detail,
                'image' => $image,
                'pdf_link' => $file,
                'image_only' => $request->has('image_only') ? 1 : 0,
            ]);

            return redirect()->route('admin.page_content.index')
                ->withInput()
                ->with('PageUpdateSuccess', 'Page updated successfully.');
        } catch (Throwable $e) {
            return redirect()->back()
                ->with('PageUpdateError', 'Something went wrong. Please try again!');
        }
    }




    public function destroy($id)
    {
        try {
            $page = PageContent::findOrFail($id);

            if ($page->image) {
                FileUploadService::deleteFile($page->image, 'images/page_content/');
            }

            $page->delete();

            return redirect()->route('admin.page.create')
                ->with('PageDeleteError', 'Failed to delete the page. Please try again.');
        } catch (Throwable $e) {
            return redirect()->back()
                ->with('PageDeleteSuccess', 'Page deleted successfully!');
        }
    }
}
