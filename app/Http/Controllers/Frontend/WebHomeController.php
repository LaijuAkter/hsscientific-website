<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\PageContent;
use Illuminate\Support\Facades\Mail;
use Laravel\Prompts\Prompt;
use Throwable;

class WebHomeController extends Controller
{
    // public function home()
    // {
    //     try {
    //         $category = Category::where('status', 'active')->get();
    //         $product = Product::where('status', 'active')->get();
    //         return view('frontend.pages.home', compact('category', 'product'));
    //     } catch (Throwable $e) {
    //         return redirect()->back()->with('error', 'Failed to load the homepage. Please try again later.');
    //     }
    // }


    public function home()
{    
    // $pagecontent = PageContent::all();
    $pagecontent = PageContent::where('page_id', 29)->get();
    $page_content = PageContent::where('page_id', 30)->get();
    try {
        $category = Category::where('status', 'active')->get();
        $product = Product::where('status', 'active')->get();
        $trendingProducts = Product::where('status', 'active')->where('trending', 1)->latest()->take(6)->get();
        $bestSellerProducts = Product::where('status', 'active')->where('best_seller', 1)->latest()->take(6)->get();
        $featureProducts = Product::where('status', 'active')->where('feature', 1)->latest()->take(6)->get();


        return view('frontend.pages.home', compact('category', 'product', 'trendingProducts','bestSellerProducts','featureProducts','pagecontent','page_content'));
    } catch (Throwable $e) {
        return redirect()->back()->with('error', 'Failed to load the homepage. Please try again later.');
    }
}

public function faq(){
     $category = Category::where('status', 'active')->get();
    return view('frontend.pages.faq',compact('category'));
}

public function allcategory(){
    
    $category = Category::where('status', 'active')->get();
    return view('frontend.pages.allcategories',compact('category'));
}


public function shop(){
    $products = Product::all();
    return view('frontend.pages.product_shop', compact('products'));
}

// public function sendContactMail(Request $request)
// {
//     $data = $request->only(['name','email','message']);

//     Mail::send([], [], function ($message) use ($data) {
//         $message->to('tender@hsscientific.com')
//             ->subject('New Contact Form Submission')
//             ->setBody(
//                 "Name: {$data['name']}<br>
//                  Email: {$data['email']}<br>
//                  Message: {$data['message']}",
//                 'text/html'
//             );
//         $message->from('tender@hsscientific.com', 'HSS Scientific Website');
//     });

//     return back()->with('success', 'Your message has been sent successfully!');
// }


}
