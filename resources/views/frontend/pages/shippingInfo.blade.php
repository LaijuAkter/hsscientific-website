@extends('frontend.master')
@section('content')
<div class="page-contain">
    <!-- Main content -->
    <div id="main-content" class="main-content">
        <div id="main-content" class="main-content">
            <div class="container sm-margin-top-37px" style="margin-top: 50px; margin-bottom: 50px;">
                <form method="post" action="{{route('place.order')}}" name="form1" role="form">
                    @csrf
                    <input type="hidden" name="customer_id" value="{{ auth('customerGuard')->user()->id }}">
                    <div class="row">
                        <!-- Shipping Info Box (Left) -->
                        <div class="col-md-6 col-sm-12">
                            <div class="card p-4 mb-4 shadow-sm" style="border: 1px solid #ddd; border-radius: 10px;">
                                <h3 style="margin-bottom: 20px;">Shipping Info</h3>

                                @csrf
                                <div class="form-group">
                                    <label for="receiver_name">*RECEIVER NAME</label>
                                    <input type="text" name="receiver_name" id="receiver_name" placeholder="Enter Name" required class="form-control">
                                    <span class="text-danger">{{ $errors->first('receiver_name') }}</span>
                                </div>

                                <div class="form-group">
                                    <label for="receiver_email">*RECEIVER EMAIL</label>
                                    <input type="text" name="receiver_email" id="receiver_email" placeholder="Enter Email" required class="form-control">
                                    <span class="text-danger">{{ $errors->first('receiver_email') }}</span>
                                </div>

                                <div class="form-group">
                                    <label for="receiver_phone">*RECEIVER PHONE</label>
                                    <input type="text" name="receiver_phone" id="receiver_phone" placeholder="Enter Phone Number" required class="form-control">
                                    <span class="text-danger">{{ $errors->first('receiver_phone') }}</span>
                                </div>

                                <div class="form-group">
                                    <label for="receiver_address">*RECEIVER ADDRESS</label>
                                    <input type="text" name="receiver_address" id="receiver_address" placeholder="Enter Address" required class="form-control">
                                    <span class="text-danger">{{ $errors->first('receiver_address') }}</span>
                                </div>

                                {{-- <div class="form-group">
                                    <p><b>Delivery Partner:</b></p>
                                    <img src="{{ asset('public/images/payments/pathao.png') }}" width="70px" alt="Delivery Partner">
                            </div> --}}

                            <div class="form-group">
                                <h4>CHOOSE PAYMENT METHOD</h4>
                                <label><input type="radio" name="payment_method" value="Cash on Delivery" checked> <img src="{{ asset('public/images/payments/cash.png') }}"></label>
                                <br>
                                <label><input type="radio" name="payment_method" value="BKash"> <img src="{{ asset('public/images/payments/bkash.png') }}"></label>
                                <br>
                                <label><input type="radio" name="payment_method" value="Rocket"> <img src="{{ asset('public/images/payments/rocket.png') }}"></label>
                                <br>
                                <label><input type="radio" name="payment_method" value="Nogod"> <img src="{{ asset('public/images/payments/nogod.png') }}"></label>
                                <br>
                                <label><input type="radio" name="payment_method" value="Bank"> <img src="{{ asset('public/frontend/img/payment/bank.png') }}"></label>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">PLACE ORDER</button>
                        </div>
                    </div>

                    <!-- Order Summary Box (Right) -->
                    <div class="col-md-6 col-sm-12">
                        <div class="card p-4 mb-4 shadow-sm" style="border: 1px solid #ddd; border-radius: 10px;">
                            <h3 style="margin-bottom: 20px;">Your Order Summary</h3>
                            <ul class="cart-list">
                                <!-- Example item -->
                                @php $total = 0; @endphp

                                @foreach ($cart as $item)
                                @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                                @endphp

                                <li class="cart-elem mb-3">
                                    <div class="cart-item d-flex justify-content-between align-items-center" style="gap: 15px;">
                                        <!-- Left: Image × Quantity -->
                                        <div class="d-flex align-items-center" style="gap: 10px;">
                                            <div class="product-thumb position-relative">
                                                <img src="{{ $item['image'] ?? asset('public/images/default.png') }}" width="60" height="60" alt="{{ $item['name'] }}">
                                                <span class="" style="font-size: 20px;">
                                                    ×{{ $item['quantity'] }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Middle: Product Name -->
                                        <div class="pr-name flex-fill text-center">
                                            {{ $item['name'] }}
                                        </div>

                                        <!-- Right: Price --> 
                                        <div class="text-end" style="min-width: 100px;">
                                            BDT {{ number_format($itemTotal, 2) }}
                                        </div>
                                    </div>
                                </li>
                                @endforeach

                            </ul>
                            <input type="hidden" value="{{ number_format($total, 2) }}" name="sub_total">

                            <ul class="subtotal mt-4">
                                <li class="d-flex justify-content-between">
                                    <strong>Total</strong>
                                    <div class="cart-item d-flex justify-content-between align-items-center" style="gap: 15px;">
                                        <div class="text-end" style="min-width: 100px;">
                                            BDT {{ number_format($total, 2) }}
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection