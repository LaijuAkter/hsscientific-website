<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\Finder\Iterator\CustomFilterIterator;

class OrderDetailController extends Controller
{
    
public function invoice($id)
{
    $shippinginfo = Order::findOrFail($id);
$customerDetails = Customer::findOrFail($id);

    return view('backend.print.invoice_print', compact('shippinginfo'));
}



}
