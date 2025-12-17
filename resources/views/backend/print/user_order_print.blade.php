{{-- <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Water Plus BD Limited :: Print Page</title>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    </head>

    <body>

        <div style="float:left; width:820px; height:auto; padding:5px 15px 5px 15px; margin:10px 0px 60px 15px;">

            <!-- Header -->
            @include('layouts.header_print')
            <!-- Header -->
            <h2 style="text-align: center">INVOICE</h2>

            <table border="0" width="100%" align="center" cellpadding="4" cellspacing="1" style="margin-top: 40px;">
                <tr>
                    <td width="55%" style="vertical-align: top;">
                        INVOICE NO. : {{$invoicePrint->invoice_code}}<br/>
                        Invoice Date : {{ Carbon\Carbon::parse($invoicePrint->created_at)->format('d M Y') }}
                        <br><br>
                        INVOICE TO :<br/>
                        <span style="font-size: 18px;"><strong>{{$customerShippingInfo->name}}</strong></span><br/>
                        {{$customerShippingInfo->address}}, {{$customer->city}}<br/>
                        {{$customer->country}}<br/>
                        {{$customerShippingInfo->phone}}

                    </td>
                    <td width="45%" style="vertical-align: top;">
                        SHIPPING INFO:<br/>
                        <strong>{{$customerShippingInfo->name}}</strong><br/>
                        {{$customerShippingInfo->address}}<br/>
                        Phone: {{$customerShippingInfo->phone}}<br/>
                        Email: {{$customerShippingInfo->email}}<br/>
                        @if($customerShippingInfo->city != '')
                        City: {{$customerShippingInfo->city}}
                        @endif
                    </td>
                </tr>
            </table>

            <table border="0" width="100%" align="center" cellpadding="4" cellspacing="1" bgcolor="#666666" style="margin-top: 40px;">
                <tr bgcolor="#E2E2E2">
                    <th class="text-center">SL</th>
                    <th class="text-center">Product</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Unit Price (Tk.)</th>
                    <th class="text-center">Total Price (Tk.)</th>
                </tr>



                @php $ii=0; @endphp

                @foreach($invDetail as $detail)

                @php $ii=$ii+1; @endphp
                <tr bgcolor="#ffffff">

                    <td align="center">{{$ii}}</td>
                    @php
                        $productList = DB::table('products')
                            ->where('pid', $detail->pid)
                            ->first();
                    @endphp
                    <td align="left">{{$productList->pname}}</td>
                    <td align="center">{{$detail->qty}}</td>
                    <td align="center">
                        @if($detail->offer_price=='')
                            @php
                            $price=$detail->price;
                            $showPrice = number_format($price, 2, '.', ',');
                            @endphp

                            {{$showPrice}}
                        @else
                            @php
                            $price=$detail->offer_price;
                            $showPrice = number_format($price, 2, '.', ',');
                            @endphp

                            {{$showPrice}}
                        @endif
                    </td>
                    <td align="right">
                        @php
                        $promulti = ($price) * ($detail->qty);
                        $showPromulti = number_format($promulti, 2, '.', ',');
                        @endphp

                        {{$showPromulti}}
                    </td>
                </tr>
                 @endforeach


                <tr bgcolor="#ffffff">
                    <td colspan="4" align="right"><strong>Sub Total: </strong></td>
                    <td align="right"><strong>
                        @php
                        $showPriceSumm = number_format($PriceSumm, 2, '.', ',');
                        @endphp
                          {{$showPriceSumm}}
                    </strong></td>
                </tr>
                @php $discount = $invoicePrint->discount; @endphp
                @if($discount!=0)
                <tr bgcolor="#ffffff">
                    <td colspan="4" align="right"><strong>VAT: </strong></td>
                    <td align="right"><strong>{{$discount}}</strong></td>
                </tr>
                @endif

                <tr bgcolor="#ffffff">
                    <td colspan="4" align="right"><strong>Delivery Charge: </strong></td>

                    <td align="right">
                        @php
                            $shippingCharge = $invoicePrint->shipping_charge;
                            $showShippingAmt = number_format($shippingCharge, 2, '.', ',');
                        @endphp

                        @if($invoicePrint->shipping_charge !=0)
                            {{$showShippingAmt}}
                        @else
                            <span class="stt-price"><strong class="text-danger">Will Be Added</strong></span>
                        @endif
                    </td>
                </tr>

                <tr bgcolor="#ffffff">
                    <td colspan="4" align="right"><strong>Net Total: </strong></td>
                    <td align="right">
                        @php
                            $grandTotal = $PriceSumm + $discount + $shippingCharge;

                            $showgGrandTotal = number_format($grandTotal, 2, '.', ',');
                        @endphp

                        <strong>{{$showgGrandTotal}}</strong>
                    </td>
                </tr>
            </table>

            <br><br><br><br><br><br>
            <table border="0" width="100%" align="center" cellpadding="4" cellspacing="1" style="margin-top: 40px;">
                <tr>
                    <td width="25%" style="vertical-align: top; text-align: center; border-top: 1px solid #cccccc">
                        Customer's Signature
                    </td>
                    <td width="50%" style="vertical-align: top;">
                        &nbsp;
                    </td>
                    <td width="25%" style="vertical-align: top; text-align: center; border-top: 1px solid #cccccc">
                        Authorized Signature
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html> --}}
