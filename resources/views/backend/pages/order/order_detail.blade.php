@extends('backend.master')

@push('styles')
    <style>
        @media print {

            /* Hide unwanted layout elements */
            #sidebar-area,
            .navbar,
            footer,
            .d-print-none {
                display: none !important;
            }

            body * {
                visibility: hidden;
            }

            #printable-area,
            #printable-area * {
                visibility: visible;
            }

            #printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .d-print-block {
                display: block !important;
            }
        }

        .d-print-block {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="border p-4 rounded"
            style="background-color: #f9f9f9; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); max-width: 800px; margin: 0 auto;"
            id="printable-area">

            <!-- Company Header -->
            <div class="text-center mb-4">
                <h1 style="font-size: 36px; color: #003366; font-weight: 800;">H. S. Scientific & Chemical Co.</h1>
                <h3 style="font-size: 20px; font-weight: bold; color: #555;">Order Number : #{{ $detail->id }}</h3>
            </div>

            <!-- Customer and Company Details -->
            <div class="row mb-4">
                <div class="col-6">
                    <div><strong>Customer</strong> : {{ $detail->customer->name }}</div>
                    <div><strong>Email</strong> : {{ $detail->customer->email }}</div>
                    <div><strong>Payment Method</strong> : {{ $detail->payment_method }}</div>
                    <div><strong>Phone</strong> : {{ $detail->customer->phone }}</div>
                    <div><strong>Receiver Name</strong> : {{ $detail->receiver_name }}</div>
                    <div><strong>Receiver Email</strong> : {{ $detail->receiver_email }}</div>
                    <div><strong>Receiver Phone</strong> : {{ $detail->receiver_phone }}</div>
                </div>
                <div class="col-6">
                    <div><strong>Company Location</strong> : Dhaka</div>
                    <div><strong>Company Email</strong> :  ajalil788@gmail.com</div>
                    <div><strong>Phone Number</strong> :  +88-01911-580686</div>
                    <div><strong>Status:</strong> {{ $detail->status ?? 'N/A' }}</div>
                    <div><strong>Printed By</strong> : Admin</div>
                </div>
            </div>

            <!-- Ordered Items -->
            <h4 class="text-center mb-4" style="font-weight: bold; color: #003366;">Ordered Items</h4>
            <table class="table table-bordered" style="font-size: 14px;">
                <thead style="background-color: #003366; color: #fff;">
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($detail->orderDetails && $detail->orderDetails->count())
                        @foreach ($detail->orderDetails as $details)
                            <tr>
                                <td>{{ $details->product_name ?? 'N/A' }}</td>
                                <td>BDT {{ number_format($details->product_price, 2) }}</td>
                                <td>{{ $details->product_quantity }}</td>
                                <td>BDT {{ number_format($details->product_price * $details->product_quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">No order details found.</td>
                        </tr>
                    @endif
                </tbody>

                @php
                    $subTotal = (float) str_replace([',', ' '], '', $detail->sub_total);
                    $deliveryCharge = floatval($detail->delivery_charge);
                    $grandTotal = $subTotal + $deliveryCharge;
                @endphp

                <tr>
                    <td colspan="3" class="text-end">
                        <strong>Sub Total</strong><br>
                        <strong>Delivery Charge</strong><br>
                        <div style="margin-top: 10px;"><strong>Grand Total</strong></div>
                    </td>
                    <td>
                        <strong>BDT {{ number_format($subTotal, 2) }}</strong><br>

                        <input type="number" name="delivery_charge" id="delivery_charge" step="0.01"
                            value="{{ $deliveryCharge }}" class="d-print-none"
                            style="background-color: transparent; border: none; width: 100px;">

                        <label class="d-print-none">
                            <input type="checkbox" name="apply_delivery_charge" id="apply_delivery_charge"> Apply
                        </label>

                        <br>
                        <strong id="grand_total_display" class="d-print-none">
                            BDT {{ number_format($grandTotal, 2) }}
                        </strong>

                     
                    </td>
                </tr>
            </table>

            <!-- Print Button -->
          <div class="text-center d-print-none mt-4">
   <a href="{{ url('invoice-print/'.$detail->id) }}" target="_blank" class="btn btn-primary">Print Invoice</a>

{{-- <a href="{{ route('invoice.download.pdf', $detail->id) }}" target="_blank" class="btn btn-primary">Download Invoice Pdf</a> --}}

</div>
            </div>
        </div>

        {{-- JavaScript --}}
        <script>
            document.getElementById('apply_delivery_charge').addEventListener('change', function() {
                if (this.checked) {
                    const charge = parseFloat(document.getElementById('delivery_charge').value);
                    if (isNaN(charge)) {
                        alert('Please enter a valid delivery charge before applying.');
                        this.checked = false;
                        return;
                    }

                    fetch("{{ route('orders.applyDeliveryCharge', $detail->id) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                delivery_charge: charge
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            alert(data.message || 'Delivery charge applied successfully.');
                            const subTotal = {{ floatval($detail->sub_total) }};
                            const grandTotal = subTotal + charge;
                            document.getElementById('grand_total_display').innerText = 'BDT ' + grandTotal.toFixed(
                                2);
                            document.getElementById('print_grand_total').innerText = grandTotal.toFixed(2);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Failed to apply delivery charge.');
                            this.checked = false;
                        });
                }
            });
        </script>
@endsection


{{-- 
    <!-- Print & Screen Specific CSS -->
    <style>
        .detail-line {
            display: flex;
            gap: 10px;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .detail-line strong {
            width: 180px;
            display: inline-block;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #printable-area,
            #printable-area * {
                visibility: visible;
            }

            #printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
                border: none !important;
                box-shadow: none !important;
                background: white !important;
                min-height: 100vh;
                overflow: visible;
            }

            .btn-success {
                display: none !important;
            }

            @page {
                margin: 10mm;
                size: A4;
                scale: 0.85;
            }

            h1 {
                font-size: 30px;
                font-weight: 800;
                color: #003366;
                margin-bottom: 5px;
            }

            h3 {
                font-size: 18px;
                font-weight: bold;
                color: #555;
                margin-bottom: 20px;
            }

            h4 {
                text-align: center;
                color: #003366;
                font-size: 20px;
            }

            table {
                width: 100%;
                margin: 10px 0;
                border-collapse: collapse;
            }

            table th {
                background-color: #003366;
                color: #fff;
                padding: 10px;
            }

            table th,
            table td {
                border: 1px solid #000;
                padding: 8px;
                text-align: center;
            }

            .signature-section {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-top: 20px;
                padding-top: 20px;
                page-break-before: auto;
                page-break-inside: avoid;
            }

            .table {
                page-break-inside: avoid;
            }

            .detail-line {
                page-break-inside: avoid;
            }

            .signature-section {
                page-break-before: always;
            }

            .table,
            .signature-section {
                page-break-before: avoid !important;
            }
        }
    </style>
@endsection --}}
  <!-- Signature Section -->
            <!-- <div class="mt-5 signature-section" style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="text-align: center; border-top: 1px solid #000; width: 200px;">
                                <span style="display: block;">Customer Signature</span>
                            </div>
                            <div style="text-align: center; border-top: 1px solid #000; width: 200px;">
                                <span style="display: block;">Authorized Signature</span>
                            </div>
                        </div> -->
