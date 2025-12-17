<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\OrderPlaceMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Flasher\Prime\FlasherInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;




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

    public function addToCart($slug, FlasherInterface $flasher)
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


             $flasher->addSuccess('Product added to cart!');
            return redirect()->back();



            // return redirect()->back()->with('success', 'Product added to cart!');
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



public function buynow($slug)
{
    
    $products = Product::where('status', 'active')->where('slug', $slug )->first();

    // Prepare cart array for the view
    // $cart = [];
    // foreach ($products as $product) {
    //     $cart[] = [
    //         'id' => $product->id,
    //         'name' => $product->name,
    //         'price' => $product->offer_price ?? $product->price,
    //         'quantity' => 1,  // you can get quantity from order_details if needed
    //         'image' => $product->image,
    //     ];
    // }

    // $customerId = auth('customerGuard')->check()
    //     ? auth('customerGuard')->user()->id
    //     : 'guest_' . uniqid();

    // session(['temp_customer_id' => $customerId]);

    return view('frontend.pages.buynowform', compact('products'));
}



// public function buynowstore(Request $request)
// {
   

// $customerId = $request->customer_id ?? '999';  // fixed customer id = 999

// $receiverEmail = $request->receiver_email ?? 'info@gmail.com';  // fixed email

//     // Save order
//     $order = Order::create([
//         'customer_id' => $customerId,
//         'receiver_name' => $request->receiver_name,
//         'receiver_email' => $receiverEmail,
//         'receiver_phone' => $request->receiver_phone,
//         'receiver_address' => $request->receiver_address,
//         'payment_method' => $request->payment_method,
//         'sub_total' => $request->sub_total,
//         'product_id' => $request->product_id,
//     ]);

  
//     $product = Product::findOrFail($request->product_id);

//     $cart = [
//         [
//             'id' => $product->id,
//             'name' => $product->name,
//             'price' => $product->offer_price ?? $product->price,
//             'quantity' => 1,
//             'image' => $product->image,
//         ]
//     ];

//     $customerId = $customerId; // reuse

//     // Redirect with success message or return the view again
//     return redirect()->route('buynow.page', ['productId' => $product->id])
//                      ->with('success', 'Order placed successfully!');
// }

  // for generating random strings


public function buynowstore(Request $request)
{
    if (auth('customerGuard')->check()) {
        $customerId = auth('customerGuard')->user()->id;
    } else {
        $guestEmail = 'guest_' . Str::random(10) . '@example.com';

        $guestCustomer = Customer::create([
            'name' => 'Guest User',
            'country' => 'Unknown',
            'address' => 'N/A',
            'city' => 'N/A',
            'phone' => '0000000000',
            'email' => $guestEmail,
            'password' => bcrypt(Str::random(10)),
        ]);

        $customerId = $guestCustomer->id;
    }

    $receiverEmail = $request->receiver_email ?? 'info@gmail.com';
    $subTotal = $request->sub_total ?? 0;

    $order = Order::create([
        'customer_id' => $customerId,
        'receiver_name' => $request->receiver_name,
        'receiver_email' => $receiverEmail,
        'receiver_phone' => $request->receiver_phone,
        'receiver_address' => $request->receiver_address,
        'payment_method' => $request->payment_method,
        'sub_total' => $subTotal,
    ]);

    // Randomly generate order detail values
  $product = Product::inRandomOrder()->first();

if ($product) {
    $randomProductId = $product->id;
    $randomProductName = $product->name;
    $randomQuantity = 1;
    $randomPrice = ($product->offer_price && $product->offer_price < $product->price)
                    ? $product->offer_price
                    : $product->price;

    OrderDetail::create([
        'order_id' => $order->id,
        'product_id' => $randomProductId,
        'product_name' => $randomProductName,
        'product_quantity' => $randomQuantity,
        'product_price' => $randomPrice,
        'sub_total' => $randomPrice * $randomQuantity,
    ]);
}
 else {
    return redirect()->back()->with('error', 'No products available to create an order.');
}

    return redirect()->back()->with('success', 'Order placed successfully!');
}

}
