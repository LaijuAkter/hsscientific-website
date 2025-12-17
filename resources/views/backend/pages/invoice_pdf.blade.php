<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $detail->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
        }
        .container {
            max-width: 820px;
            margin: auto;
            padding: 20px;
        }
        h1, h2 {
            margin: 0;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 6px;
        }
        .no-border td {
            border: none;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .no-border-table {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header (inline) -->
    <table class="no-border-table">
        <tr>
            <td width="30%">
                {{-- <img src="{{ public_path('assets/images/logo.jpg') }}" height="50"> --}}
                <h1>H. S. Scientific & Chemical Co.</h1>
            </td>
            <td width="70%" style="text-align: right">
                <strong>H. S. Scientific & Chemical Co.</strong><br>
                33/2, Hatkhola Road, Tikatuli, Dhaka-1203<br>
                Cell:  +88-01911-580686<br>
                E-mail: ajalil788@gmail.com
            </td>
        </tr>
    </table>
    <hr style="height: 1px; margin-top: 10px; margin-bottom: 20px;">

    <h2>INVOICE</h2>

    <!-- Customer & Order Info -->
    <table class="no-border">
        <tr>
            <td width="55%">
                <strong>INVOICE TO:</strong><br>
                {{ $detail->customer->name ?? 'N/A' }}<br>
                {{ $detail->customer->address ?? 'N/A' }},
                {{ $detail->customer->city ?? '' }} - {{ $detail->customer->post_code ?? '' }}<br>
                {{ $detail->customer->country ?? '' }}<br>
                Phone: {{ $detail->customer->phone ?? '' }}<br><br>

                <strong>Payment Mode:</strong> {{ $detail->payment_method ?? 'N/A' }}<br><br>

                <strong>SHIPPING INFO:</strong><br>
                {{ $detail->receiver_name ?? 'N/A' }}<br>
                {{ $detail->receiver_address ?? 'N/A' }}<br>
                Phone: {{ $detail->receiver_phone ?? 'N/A' }}<br>
                Email: {{ $detail->receiver_email ?? 'N/A' }}
            </td>
            <td width="45%">
                <strong>INVOICE NO:</strong> {{ $detail->id ?? 'N/A' }}<br>
                <strong>Order No:</strong> {{ $detail->id ?? 'N/A' }}<br>
                <strong>Order Date:</strong>
                {{ \Carbon\Carbon::parse($detail->created_at)->format('d-M-Y h:i:s a') ?? 'N/A' }}<br>
                <strong>Payment Method:</strong> {{ $detail->payment_method ?? 'N/A' }}<br>
                <strong>Status:</strong> {{ $detail->status ?? 'N/A' }}
            </td>
        </tr>
    </table>

    <!-- Order Items -->
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $subTotal = 0; @endphp
            @foreach ($detail->orderDetails as $details)
                @php
                    $lineTotal = $details->product_price * $details->product_quantity;
                    $subTotal += $lineTotal;
                @endphp
                <tr>
                    <td>{{ $details->product_name ?? 'N/A' }}</td>
                    <td>BDT {{ number_format($details->product_price, 2) }}</td>
                    <td>{{ $details->product_quantity }}</td>
                    <td>BDT {{ number_format($lineTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        @php
            $deliveryCharge = floatval($detail->delivery_charge);
            $grandTotal = $subTotal + $deliveryCharge;
        @endphp
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Sub Total</strong></td>
                <td><strong>BDT {{ number_format($subTotal, 2) }}</strong></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Delivery Charge</strong></td>
                <td><strong>BDT {{ number_format($deliveryCharge, 2) }}</strong></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                <td><strong>BDT {{ number_format($grandTotal, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- Signatures -->
    <table class="no-border" style="margin-top: 50px;">
        <tr>
            <td width="25%" class="text-center" style="border-top: 1px solid #ccc;">
                Customer's Signature
            </td>
            <td width="50%"></td>
            <td width="25%" class="text-center" style="border-top: 1px solid #ccc;">
                Authorized Signature
            </td>
        </tr>
    </table>

</div>

</body>
</html>
