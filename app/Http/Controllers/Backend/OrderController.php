<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Allstatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{


   public function list(Request $request)
{
    try {
        if ($request->ajax()) {
            $statuses = AllStatus::pluck('name', 'name')->toArray(); // assuming 'name' column in allstatuses

            $data = Order::with('customer')->latest()->select('orders.*');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', fn($row) => $row->customer->name ?? 'N/A')
                ->addColumn('email', fn($row) => $row->customer->email ?? 'N/A')
                ->addColumn('phone', fn($row) => $row->customer->phone ?? 'N/A')
                ->addColumn('delivery_charge', fn($row) => 'BDT ' . number_format($row->delivery_charge ?? 0, 2))
                ->addColumn('grand_total', function ($row) {
                    $subTotal = (float) str_replace(',', '', $row->sub_total);
                    $delivery = (float) str_replace(',', '', $row->delivery_charge);
                    return 'BDT ' . number_format($subTotal + $delivery, 2);
                })
                ->addColumn('status', function ($row) use ($statuses) {
                    $html = '<select class="status-dropdown" data-id="'.$row->id.'">';
                    foreach ($statuses as $status) {
                        $selected = $row->status === $status ? 'selected' : '';
                        $html .= "<option value=\"$status\" $selected>$status</option>";
                    }
                    $html .= '</select>';
                    return $html;
                })
                ->addColumn('action', function ($row) {
                    $viewUrl = route('admin.order.detail', $row->id);
                    return '<a href="' . $viewUrl . '" class="view btn btn-primary btn-sm">Details</a>';
                })
                ->rawColumns(['status', 'action']) // important to render dropdown HTML
                ->make(true);
        }

        return view('backend.pages.order.order_view');
    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json(['error' => 'Something went wrong.'], 500);
        }

        return redirect()->back()->with('error', 'Failed to load orders view page');
    }
}


    // public function list(Request $request)
    // {




    //     try {
    //         if ($request->ajax()) {
    //             $data = Order::select('orders.*');
    //             return DataTables::of($data)
    //                 ->addIndexColumn()
    //                 ->addColumn('name', function ($row) {
    //                     return $row->customer->name ?? 'N/A';
    //                 })
    //                 ->addColumn('email', function ($row) {
    //                     return $row->customer->email ?? 'N/A';
    //                 })
    //                 ->addColumn('phone', function ($row) {
    //                     return $row->customer->phone ?? 'N/A';
    //                 })
    //                 ->addColumn('action', function ($row) {
    //                     $viewUrl = route('admin.order.detail', $row->id);
    //                     return '<a href="' . $viewUrl . '" class="view btn btn-primary btn-sm">Details</a>';
    //                 })
    //                 ->rawColumns(['action'])
    //                 ->make(true);
    //         }

    //         return view('backend.pages.order.order_view');
    //     } catch (\Exception $e) {
    //         if ($request->ajax()) {
    //             return response()->json([
    //                 'error' => 'Something went wrong.',
    //                 // 'message' => $e->getMessage()
    //             ], 500);
    //         }

    //         return redirect()->back()->with('error', 'Failed to load orders view page');
    //     }
    // }


    public function updateStatus(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'status' => 'required|string'
    ]);

    $order = Order::findOrFail($request->order_id);
    $order->status = $request->status;
    $order->save();

    return response()->json(['message' => 'Order status updated successfully.']);
}


   public function detail($id)
{
    $detail = Order::with('orderDetails')->findOrFail($id);
    return view('backend.pages.order.order_detail', compact('detail'));
}


    public function applyDeliveryCharge(Request $request, $id)
    {
        $request->validate([
            'delivery_charge' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($id);
        $order->delivery_charge = $request->delivery_charge;
        $order->save();

        return response()->json(['message' => 'Delivery charge updated successfully.']);
    }


    
    public function invoice($id)
    { 
       
        $detail = Order::with('orderDetails')->findOrFail($id);     

        return view('backend.pages.invoice_print', compact('detail'));
    }


    public function downloadPdf($id)
{
    $detail = Order::with('orderDetails')->findOrFail($id);

    $pdf = Pdf::loadView('backend.pages.invoice_pdf', compact('detail'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('invoice_'.$id.'.pdf');
}



}
