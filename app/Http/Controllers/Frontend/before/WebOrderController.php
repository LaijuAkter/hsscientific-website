<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\OrderPlaceMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Throwable;

class WebOrderController extends Controller
{
    public function cart()
    {
        try {
            return view('frontend.pages.shop_cart');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load the cart page. Please try again.');
        }
    }

    public function addToCart($slug)
    {
        try {
            $product = Product::where('slug', $slug)->firstOrFail();

            $cart = session()->get('cart', []);

            // Check if product already in cart
            if (isset($cart[$slug])) {
                return redirect()->back()->with('warning', 'Product already in cart. Please update the quantity in cart page.');
            }

            // Add product to cart
            $cart[$slug] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];

            session(['cart' => $cart]);
            session(['cart_count' => count(array_keys($cart))]);

            return redirect()->back()->with('success', 'Product added to cart!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add product to cart.');
        }
    }

    public function checkout()
    {
        try {
            $cart = session('cart', []);
            return view('frontend.pages.checkout', compact('cart'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load the checkout page. Please try again.');
        }
    }


    public function removeFromCart($slug)
    {
        try {
            $cart = session()->get('cart', []);
            if (isset($cart[$slug])) {
                unset($cart[$slug]);
                session(['cart' => $cart]);
                session(['cart_count' => count(array_keys($cart))]);
            }

            return redirect()->back()->with('success', 'Product removed from cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error removing product');
        }
    }

    public function updateCart(Request $request)
    {
        try {
            $cart = session()->get('cart', []);
            $quantities = $request->input('quantities', []);

            foreach ($quantities as $slug => $quantity) {
                if (isset($cart[$slug])) {
                    $cart[$slug]['quantity'] = max(1, intval($quantity));
                }
            }

            session(['cart' => $cart]);
            session(['cart_count' => count(array_keys($cart))]);

            return redirect()->back()->with('success', 'Cart updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update cart.');
        }
    }

    public function shippingInfo()
    {
        try {
            $cart = session('cart', []);
            return view('frontend.pages.shippingInfo', compact('cart'));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load the page. Please try again.');
        }
    }

    public function placeOrder(Request $request)
    {
        // dd($request->all());
        try {
            $checkValidation = Validator::make($request->all(), [
                'customer_id' => 'required',
                'receiver_name' => 'required',
                'receiver_email' => 'required',
                'receiver_phone' => 'required',
                'receiver_address' => 'required',
                'payment_method' => 'required',
                'sub_total' => 'required',
            ]);

            if ($checkValidation->fails()) {
                return redirect()->back()->with('error', 'Validation failed. Please fill in all required fields.');
            }

            // Create Order
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'receiver_name' => $request->receiver_name,
                'receiver_email' => $request->receiver_email,
                'receiver_phone' => $request->receiver_phone,
                'receiver_address' => $request->receiver_address,
                'payment_method' => $request->payment_method,
                'sub_total' => $request->sub_total,
            ]);


            $cart = session('cart', []);
            // dd($cart);
            if (!empty($cart)) {
                foreach ($cart as $cartItem) {
                    OrderDetail::create([
                        'product_id' => $cartItem['id'] ?? null,
                        'order_id' => $order->id,
                        'product_name' => $cartItem['name'] ?? null,
                        'product_quantity' => $cartItem['quantity'] ?? 1,
                        'product_price' => $cartItem['price'] ?? 0,
                        'sub_total' => $request->sub_total ?? 0,
                    ]);
                }

                session()->forget('cart');
                
                $customer = Customer::find($request->customer_id);
                if ($customer) {
                    Mail::to($customer->email)->send(new OrderPlaceMail($order));
                }
            }

            return redirect()->route('customer.order.detail', ['id' => $order->id])->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    // public function clearCart()
    // {
    //     try {
    //         Session::forget('cart');
    //         Session::forget('cart_count');
    //         return redirect()->back()->with('success', 'Cart cleared successfully.');
    //     } catch (Throwable $e) {
    //         return redirect()->back()->with('error', 'Failed to clear the cart.');
    //     }
    // }



    public function invoice($id)
{
    $shippinginfo = Order::findOrFail($id);
   $customerDetails = Customer::findOrFail($id);

    return view('backend.print.invoice_print', compact('shippinginfo'));
}



}
