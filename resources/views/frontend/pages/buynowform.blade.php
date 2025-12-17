@extends('frontend.master')
@section('content')
<div class="page-contain">
    <!-- Main content -->
    <div id="main-content" class="main-content">
        <div id="main-content" class="main-content">
            <div class="container sm-margin-top-37px" style="margin-top: 50px; margin-bottom: 50px;">
                <form method="post" action="{{route('buynow.store')}}" name="form1" role="form">
                    @csrf
                  {{-- <input type="hidden" name="customer_id" value="{{ $customerId ?? 'guest_' . uniqid() }}"> --}}
 <input type="hidden" name="product_id" value="{{ $products->id}}">

                    <div class="row">
                        <!-- Shipping Info Box (Left) -->
                        <div class="col-md-6 col-sm-12">
                            <div class="card p-4 mb-4 shadow-sm" style="border: 1px solid #ddd; border-radius: 10px;">
                                <h3 style="margin-bottom: 20px;">Shipping Info</h3>
                                <div class="form-group">
                                    <label for="receiver_name">*RECEIVER NAME</label>
                                    <input type="text" name="receiver_name" id="receiver_name" placeholder="Enter Name" required class="form-control">
                                    <span class="text-danger">{{ $errors->first('receiver_name') }}</span>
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
                                <p class="cart-elem mb-3">
                                    <div class="cart-item d-flex justify-content-between align-items-center" style="gap: 15px;">
                                        <div class="d-flex align-items-center" style="gap: 10px;">
                                            <div class="position-relative">
                                                <img src="{{ $products->image ?? asset('public/images/default.png') }}" width="60" height="60" alt="">
                                            </div>
                                        </div>

                                        <!-- Middle: Product Name -->
                                        <div class="pr-name flex-fill text-center">
                                            {{ $products->name }}
                                        </div>

                                        <!-- Right: Price --> 
                                        <div class="text-end" style="min-width: 100px;">
                                            BDT {{ $products->offer_price }}
                                        </div>
                                    </div>
                                </p>
                                {{-- @endforeach --}}

                            </ul>
                            <input type="hidden" value="" name="sub_total">

                            <ul class="subtotal mt-4">
                            
                            </ul>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection