<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class WebDashboardController extends Controller
{
    public function index()
    {
        return view('frontend.pages.dashboard');
    }

    public function ordertable()
    {
        $orders = Order::with('orderDetails')
            ->where('customer_id', auth('customerGuard')->id())
            ->latest()
            ->get();

        return view('frontend.pages.customerOrders', compact('orders'));
    }

     public function customerOrderDetail($id)
    {
        $order = Order::with('orderDetails', 'customer')->findOrFail($id);

        // Optional security check: Ensure the logged-in customer owns the order
        if ($order->customer_id !== auth('customerGuard')->id()) {
            abort(403, 'Unauthorized action.');
        }

          $detail = Order::with('orderDetails')->findOrFail($id); 
        return view('frontend.pages.customerOrderDetail', compact('order','detail'));
    }


}
