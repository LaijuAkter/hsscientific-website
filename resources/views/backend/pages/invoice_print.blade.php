<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>H. S. Scientific & Chemical Co. :: Invoice Print</title>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    </head>

    <body onload="window.print()">

       <div style="max-width: 820px; width: 100%; height: auto; padding: 5px 15px; margin: 10px auto 60px auto; box-sizing: border-box;">

            <!-- Header -->
            @include('backend.layouts.header_print')
            <!-- Header -->
            <h2 style="text-align: center">INVOICE</h2>

            <p class="info-item mb-2">
                <i class="biolife-icon icon-location"></i>
{{--                <b class="mt-3 text-center text-success">33/36 (2nd Floor) New Airport Road, Amtoli, Mohakhali, Dhaka-1213, Bangladesh.</b>--}}
            </p>

            <table border="0" width="100%" align="center" cellpadding="4" cellspacing="1" style="margin-top: 40px;">
                <tr>
                  <td width="55%" style="vertical-align: top;">
    INVOICE TO :<br/>
    <span style="font-size: 16px;"><strong>{{ $detail->customer->name ?? 'N/A' }}</strong></span><br/>
    {{ $detail->customer->address ?? 'N/A' }}, {{ $detail->customer->city ?? '' }} - {{ $detail->customer->post_code ?? '' }}<br/>
    {{ $detail->customer->country ?? '' }}<br/>
    {{ $detail->customer->phone ?? '' }}<br/>

    Payment Mode : <strong><em>{{ $detail->payment_method ?? 'N/A' }}</em></strong><br/>
    <br>
    SHIPPING INFO:<br/>
    <strong>{{ $detail->receiver_name ?? 'N/A' }}</strong><br/>
    {{ $detail->receiver_address ?? 'N/A' }}<br/>
    Phone: {{ $detail->receiver_phone ?? 'N/A' }}<br/>
    Email: {{ $detail->receiver_email ?? 'N/A' }}<br/>
    City: {{ $detail->receiver_address ?? 'N/A' }}
</td>

                    <td class="text-left" width="45%" style="vertical-align: top;">
    INVOICE NO. : {{ $detail->id?? 'N/A' }}<br/>
    Order No. : {{ $detail->id ?? 'N/A' }}<br/>
    Order Date : 
    @if(!empty($detail->created_at))
        {{ \Carbon\Carbon::parse($detail->created_at)->format('d-M-Y h:i:s a') }}
    @else
        N/A
    @endif
    <br/>
    @if(!empty($detail->payment_method))
        Payment Method : {{ $detail->payment_method }}<br/>
    @else
        Payment Method : N/A<br/>
    @endif
    @if(!empty($detail->status))
        status : {{ $detail->status}}
    @else
        Prepared By : N/A
    @endif
</td>

            </table>

<table border="1" width="100%" align="center" cellpadding="4" cellspacing="1"  style="margin-top: 40px;">
    <thead style= "color: #000000;">
        <tr>
            <th>Product</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>


    @php
    $subTotal = 0;
@endphp

<tbody>
    @if ($detail->orderDetails && $detail->orderDetails->count())
        @foreach ($detail->orderDetails as $details)
            @php
                $lineTotal = $details->product_price * $details->product_quantity;
                $subTotal += $lineTotal;
            @endphp
            <tr bgcolor="#ffffff">
                <td>{{ $details->product_name ?? 'N/A' }}</td>
                <td>BDT {{ number_format($details->product_price, 2) }}</td>
                <td>{{ $details->product_quantity }}</td>
                <td>BDT {{ number_format($lineTotal, 2) }}</td>
            </tr>
        @endforeach
    @else
        <tr bgcolor="#ffffff">
            <td colspan="4" class="text-center">No order details found.</td>
        </tr>
    @endif
</tbody>

@php
    $deliveryCharge = floatval($detail->delivery_charge);
    $grandTotal = $subTotal + $deliveryCharge;
@endphp

<tfoot>
    <tr bgcolor="#ffffff">
        <td colspan="3" align="right"><strong>Sub Total</strong></td>
        <td><strong>BDT {{ number_format($subTotal, 2) }}</strong></td>
    </tr>
    <tr bgcolor="#ffffff">
        <td colspan="3" align="right"><strong>Delivery Charge</strong></td>
        <td><strong>BDT {{ number_format($deliveryCharge, 2) }}</strong></td>
    </tr>
    <tr bgcolor="#ffffff">
        <td colspan="3" align="right"><strong>Grand Total</strong></td>
        <td><strong>BDT {{ number_format($grandTotal, 2) }}</strong></td>
    </tr>
</tfoot>

</table>


            <br><br><br><br><br><br>
            <table border="0" width="100%" align="center" cellpadding="4" cellspacing="1" style="margin-top: 40px;">
                <tr>
                    <td width="25%" style="vertical-align: top; text-align: center; border-top: 1px solid #cccccc">
                        Customer's Signature
                    </td>
                    <td width="50%" style="vertical-align: top;">

                    </td>
                    <td width="25%" style="vertical-align: top; text-align: center; border-top: 1px solid #cccccc">
                        Authorized Signature
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>
