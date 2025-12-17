@extends('frontend.master')
@section('content')

<!-- Checkout Section Begin -->
<section class="checkout spad">
    <div class="container">
        <form action="#" class="checkout__form">
            <div class="row">
                <div class="col-lg-8">
                    <h5>Billing detail</h5>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="checkout__form__input">
                                <p>Your Name <span>*</span></p>
                                <input name="name" type="text" value="{{ auth('customerGuard')->user()->name }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="checkout__form__input">
                                <p>Country <span>*</span></p>
                                <input name="country" type="text" value="{{ auth('customerGuard')->user()->country }}">
                            </div>
                            <div class="checkout__form__input">
                                <p>Address <span>*</span></p>
                                <input name="address" type="text" placeholder="Address" value="{{ auth('customerGuard')->user()->address }}">
                            </div>
                            <div class="checkout__form__input">
                                <p>Town/City <span>*</span></p>
                                <input name="city" type="text" value="{{ auth('customerGuard')->user()->city }}">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="checkout__form__input">
                                <p>Phone <span>*</span></p>
                                <input name="phone" type="text" value="{{ auth('customerGuard')->user()->phone }}">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="checkout__form__input">
                                <p>Email <span>*</span></p>
                                <input name="email" type="text" value="{{ auth('customerGuard')->user()->email }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="checkout__order">
                        <h5>Your order</h5>
                        <div class="checkout__order__product">
                            <ul>
                                <li>
                                    <span class="top__text">Product(Qty)</span>
                                    <span class="top__text__right">Total</span>
                                </li>

                                @php $total = 0; @endphp

                                @foreach ($cart as $item)
                                @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                                @endphp
                                <li>
                                    {{ $item['name'] }} ({{ $item['quantity'] }})
                                    <span>BDT {{ number_format($itemTotal, 2) }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="checkout__order__total">
                            <ul>
                                <li>Total <span>BDT {{ number_format($total, 2) }}</span></li>
                            </ul>
                        </div>
                        <a style="color: white;" href="{{route('shipping.info')}}" class="site-btn text-center">Checkout</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- Checkout Section End -->

@endsection