<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactUsMail;
use App\Models\Category;
use App\Models\Contact;
// use GuzzleHttp\Psr7\Request;
use Throwable;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WebContactController extends Controller
{
    public function contact()
    {
        try {
            $category = Category::where('status', 'active')->get();
            return view('frontend.pages.contact',compact('category'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load the contact page. Please try again.');
        }
    }


    



public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:20',
        'message' => 'required|string',
    ]);

    $contact = new Contact();
    $contact->name = $request->name;
    $contact->email = $request->email;
    $contact->phone = $request->phone;
    $contact->message = $request->message;
    $contact->save();

    // Send email notification
    Mail::to('test_test@example.com')->send(new ContactUsMail($contact));

    return redirect()->back()->with('success', 'Sent Successfully');
}

}




