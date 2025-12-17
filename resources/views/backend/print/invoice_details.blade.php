@php

$pn='Invoice List';

$title='Products View' ;

@endphp

@extends('layouts.backend.master')
@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h3 class="page-title">{{ $pn }}</h3>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{URL::to('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $pn }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">

    <!-- View Product Start-->

    <div class="row">
        <div class="col-12">
            <div class="card">
                @if(Session::has('userOrderConfirmMail'))
                <div class="alert alert-success">
                    <strong><{{Session::get('userOrderConfirmMail')}}</strong>
                </div>
                @endif

                @if(Session::has('userOrderCancelMail'))
                <div class="alert alert-success">
                    <strong><{{Session::get('userOrderCancelMail')}}</strong>
                </div>
                @endif
                <div class="card-body">
                    <div>
                        <div class="text-center">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <td class="text-left" width="60%">
                                                INVOICE TO :<br/>
                                                <span style="font-size: 16px;"><strong>{{$customer->fname}}</strong></span><br/>

                                                {{$customer->address}},
                                                @if($customer->city!='')
                                                {{$customer->city}}
                                                <br/>
                                                @endif
                                                {{$customer->country}}<br/>
                                                {{$customer->telephone}}<br/>
                                                Payment Mode : <strong><em>{{$invoiceInfo->pay_method}}</em></strong><br/> --}}
{{--                                                Transaction Status : <strong><em>{{$invoiceInfo->transaction_status}}</em></strong><br/><br/>--}}
                                                {{-- <br>

                                                SHIPPING INFO:<br/>
                                                <strong>{{$shipInfo->name}}<br/></strong>
                                                {{$shipInfo->address}}<br/>
                                                Phone: {{$shipInfo->phone}}<br/>

                                                @if($customer->email!='')
                                                Email: {{$shipInfo->email}}<br/>
                                                @endif

                                                @if($shipInfo->city!='')
                                                City: {{$shipInfo->city}}
                                                @endif
                                            </td>
                                            <td></td>
                                            <td class="text-left" width="40%">
                                                INVOICE NO. : {{$invoiceInfo->invoice_code}}<br/>
                                                Order No. : {{$invoiceInfo->order_no}}<br/>
                                                Invoice Date : 
                                                @if($invoiceInfo->order_at != '')
                                                {{ Carbon\Carbon::parse($invoiceInfo->order_at)->format('d-M-Y h:i:s a') }}
                                                @endif
                                                <br/>
                                               @if($invoiceInfo->pay_method != '')
                                                    Payment Method : {{$invoiceInfo->pay_method}}<br/>
                                                @endif
                                                @if($invoiceInfo->status_by != '')
                                                    Prepared By : {{$invoiceInfo->status_by}}
                                                @endif
                                                <br/>
                                                @php
                                                  $orderStatus = DB::table('order_status')
                                                        ->where('status_id', $invoiceInfo->status_id)
                                                        ->first();
                                                @endphp --}}
{{--                                                <h5 class="text-danger">Status : <strong><em>{{$orderStatus->status_name}}</em></strong></h5>--}}
                                            {{-- </td>
                                            <td></td>
                                        </tr>
                                    </thead>
                                </table>
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Size</th>
                                            <th class="text-center">Color</th>
                                            <th class="text-center">Unit Price (Tk.)</th>
                                            <th class="text-center">Total Price (Tk.)</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                        @php $ii=0; @endphp

                                        @foreach($invoiceDetail as $detail)

                                        @php $ii=$ii+1; @endphp
                                        <tr>

                                            <td class="text-center">{{$ii}}</td>
                                            @php
                                              $productList = DB::table('products')
                                                    ->where('pid', $detail->pid)
                                                    ->first();
                                            @endphp
                                            <td class="text-left">
                                                <a href="#" onclick='goto1("{{URL::to('product-pop-view/'.$productList->pid)}}")'>
                                                {{$productList->pname}}
                                                </a>
                                            </td>
                                            <td class="text-center">{{$detail->qty}}</td>
                                            <td class="text-center">{{$detail->size}}</td>
                                            <td class="text-center">{{$detail->color}}</td>
                                            @if($detail->offer_price=='')
                                            <td class="text-center">{{$detail->price}}</td>
                                            @else
                                            <td class="text-center">{{$detail->offer_price}}</td>
                                            @endif
                                            <td class="text-right">
                                                @if($detail->offer_price=='')
                                                {{ $promulti = ($detail->price) * ($detail->qty) }}
                                                @else
                                                {{ $promulti = ($detail->offer_price) * ($detail->qty) }}
                                                @endif
                                            </td> --}}
                                            <!-- <td class="text-center">
                                                <a href="{{URL::to('invoice-detail')}}" class="btn btn-secondary" style="margin-bottom: 10px;">
                                                    Edit
                                                </a>
                                            </td> -->
                                            {{-- <td></td>

                                        </tr>
                                         @endforeach

                                        <tr>
                                            <td colspan="6" class="text-right"><strong>Sub Total: </strong></td>
                                            <td class="text-right"><strong>{{$PriceSumm}}</strong></td>
                                            <td><strong></strong></td>
                                        </tr> --}}
{{--                                        <tr>--}}
{{--                                            <td colspan="6" class="text-right">VAT:</td>--}}
{{--                                            @php--}}
{{--                                            $vat = $invoiceInfo->vat;--}}
{{--                                            $vatAmt = $PriceSumm * $vat/100;--}}
{{--                                            @endphp--}}
{{--                                            <td>{{$vatAmt}}</td>--}}
{{--                                        </tr>--}}


                                        <form class="form-horizontal" method="post" action="{{url('delivery-charge-add',$invoiceInfo->invoice_no)}}" enctype="multipart/form-data">
                                            {{csrf_field()}}
                                            <tr>
                                                <td colspan="6" class="text-right"><strong>Delivery Charge</strong></td>

                                                <td class="text-right">
                                                    @php $shipping_charge= $invoiceInfo->shipping_charge; @endphp

                                                    @if($shipping_charge==0)
                                                        <input type="text" name="shipping_charge" id="shipping_charge" class="form-control" value="@php if(Session::has('shipping_charge')){ echo Session::get('shipping_charge');}elseif($errors->any()){@endphp {{ old('shipping_charge') }}@php }@endphp">
                                                    @else
                                                        <strong>{{$shipping_charge}}</strong>
                                                    @endif
                                                </td>

                                                <td colspan="3" class="text-center">
                                                    @if($shipping_charge!=0)
                                                        <a href="#" class="btn btn-success" onclick='goto1("{{URL::to('delivery-charge-edit/'.$invoiceInfo->invoice_no)}}")'>Edit</a>
                                                    @elseif($shipping_charge==0)
                                                        <button class="btn btn-light" type="submit" name="Add" id="Add">
                                                            <img src="{{ asset('public/assets/images/tick.png')}}" title="Edit">
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        </form>

                                        <tr>
                                            <td colspan="6" class="text-right"><strong>Net Total: </strong></td>
                                            @php
                                            $netAmt = $shipping_charge+ $PriceSumm;
                                            @endphp
                                            <td class="text-right"><strong>{{$netAmt}}</strong></td>
                                            <td><strong></strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="8">
                                                <a href="#" class="btn btn-success" style="margin-bottom: 10px;" onclick='goto("{{URL::to('invoice-print/'.$invoiceInfo->invoice_no.'/'.$invoiceInfo->customer_id)}}")'>
                                                    Print
                                                </a>

                                                @if($invoiceInfo->status_id==2 || $invoiceInfo->status_id==6 || $invoiceInfo->status_id==7)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/1')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Mark as Pending
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==1 || $invoiceInfo->status_id==3 || $invoiceInfo->status_id==4)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/2')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Confirm to Process
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==2)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/3')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Mark as Shipped
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==3)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/4')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Mark as In Transit
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==4)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/5')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Mark as Delivered
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==1 || $invoiceInfo->status_id==2)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/6')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Cancel Order
                                                    </a>
                                                @endif
                                                @if($invoiceInfo->status_id==5)
                                                    <a href="{{URL::to('invoice-status-change/'.$invoiceInfo->invoice_no.'/7')}}" class="btn btn-info" style="margin-bottom: 10px;">
                                                        Mark as Returned
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View product End-->

</div>

@stop

@php
session()->forget('userOrderConfirmMail');
session()->forget('userOrderCancelMail');
@endphp
