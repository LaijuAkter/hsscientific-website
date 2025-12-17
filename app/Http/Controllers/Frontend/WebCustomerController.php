<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class WebCustomerController extends Controller
{
    public function signUp()
    {
        try {
            return view('frontend.pages.signUp');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load the registration page. Please try again later.');
        }
    }


    public function doSignUp(Request $request)
    {

        try {
            $checkValidation = Validator::make($request->all(), [
                'name'     => 'required',
                'country'  => 'required',
                'address'  => 'required',
                'city'     => 'required',
                'phone'    => 'required',
                'email'    => 'required|email|unique:customers,email',
                'password' => 'required|min:6'
            ]);

            if ($checkValidation->fails()) {
                return redirect()->back()->with('error', 'Validation failed. Please fill in all required fields.');
            }

            Customer::create([
                'name'     => $request->name,
                'country'  => $request->country,
                'address'  => $request->address,
                'city'     => $request->city,
                'phone'    => $request->phone,
                'email'    => $request->email,
                'password' => bcrypt($request->password)
            ]);

            return redirect()->route('sign.in')->with('success', 'Registration Successful.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }



    public function signIn()
    {
        try {
             $category = Category::where('status', 'active')->get();
            return view('frontend.pages.signIn',compact('category'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to load the login page. Please try again later.');
        }
    }

    public function doSignIn(Request $request)
    {
        try {
            $checkValidation = Validator::make(
                $request->all(),
                [
                    'email' => 'required',
                    'password' => 'required'
                ]
            );

            if ($checkValidation->fails()) {
                return redirect()->back()->with('error', 'Validation failed. Please fill in all required fields.');
            }

            $cartBeforeLogin = session('cart', []);

            $customerInput = $request->except('_token');
            $customerInput = ['email' => $request->email, 'password' => $request->password];
            $checklogin = auth()->guard('customerGuard')->attempt($customerInput);

            if ($checklogin) {
                session(['cart' => $cartBeforeLogin]);
                return redirect()->route('home')->with('success', 'Sign-in Successful.');
            }

            return redirect()->back()->with('error', 'Invalid Credentials.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Something went wrong during sign-in. Please try again.');
        }
    }

    public function signOut()
    {
        try {
            auth('customerGuard')->logout();
            return redirect()->route('home')->with('success', 'Sign-Out Successful.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Sign-Out Failed');
        }
    }
}
