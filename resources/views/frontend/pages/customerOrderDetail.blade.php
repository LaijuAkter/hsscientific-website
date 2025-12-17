@extends('frontend.master')

@section('content')
<div id="printable-area" class="container py-5" style="background-color: #f0f8ff; min-height: 100vh;">
    <div class="mb-4">
        <h2 class="text-primary fw-bold text-center">Order Details</h2>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    @php
        $subTotal = (float) str_replace(',', '', $order->sub_total);
        $deliveryCharge = (float) str_replace(',', '', $order->delivery_charge);
        $grandTotal = $subTotal + $deliveryCharge;

        $printableStatuses = ['confirmed', 'processing', 'delivered', 'canceled', 'return'];
        $statusLower = strtolower($order->status ?? '');
        $canPrint = in_array($statusLower, $printableStatuses);
    @endphp

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">

                    <h5 class="card-title fw-bold mb-4 text-primary">
                        <i class="bi bi-person-circle me-2"></i> Customer Information & Order Summary
                    </h5>

                    <!-- Customer Info -->
                    <p><i class="bi bi-person-fill me-2"></i> <strong>Name:</strong> {{ $order->customer->name ?? 'N/A' }}</p>
                    <p><i class="bi bi-envelope-fill me-2"></i> <strong>Email:</strong> {{ $order->customer->email ?? 'N/A' }}</p>
                    <p><i class="bi bi-telephone-fill me-2"></i> <strong>Phone:</strong> {{ $order->customer->phone ?? 'N/A' }}</p>

                    <hr>

                    <!-- Order Summary -->
                    <p><i class="bi bi-cash-stack me-2"></i> <strong>Sub Total:</strong> BDT {{ number_format($subTotal, 2) }}</p>
                    <p><i class="bi bi-truck me-2"></i> <strong>Delivery Charge:</strong> BDT {{ number_format($deliveryCharge, 2) }}</p>
                    <p><i class="bi bi-truck me-2"></i> <strong>Status:</strong> {{ $order->status ?? 'N/A' }}</p>

                    <hr>

                    <p class="fs-5 fw-bold text-dark">
                        <i class="bi bi-wallet2 me-2"></i> Grand Total:
                        <span class="text-success">BDT {{ number_format($grandTotal, 2) }}</span>
                    </p>

                </div>
            </div>
        </div>
    </div>

    @if ($canPrint)
    <div class="text-center mt-4">
 <a href="{{ url('invoice-print/'.$detail->id) }}" target="_blank" class="btn btn-primary">Print Invoice</a>

    </div>
    @endif
</div>

<style>
  @media print {
    body * {
      visibility: hidden !important;
    }

    #printable-area, #printable-area * {
      visibility: visible !important;
    }

    #printable-area {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
    }

    button {
      display: none !important;
    }
  }
</style>
@endsection
