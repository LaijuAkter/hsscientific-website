@extends('frontend.master')
@section('content')

<style>
    /* --- CART PAGE DESIGN --- */
    .shop-cart {
        background: #fafafa;
        padding: 50px 0;
        min-height: 100vh;
    }

    .shop-cart .container {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    /* TABLE */
    .shop-cart .shop__cart__table {
        background: #fff;
        border-radius: 8px;
        overflow-x: auto;
        margin-bottom: 30px;
    }

    .shop-cart .shop__cart__table table {
        width: 100%;
        border-collapse: collapse;
    }

    .shop-cart .shop__cart__table thead {
        background: #f44336; /* light red */
    }

    .shop-cart .shop__cart__table th {
        color: white;
        padding: 15px;
        text-align: center;
        font-weight: 600;
        font-size: 15px;
        text-transform: uppercase;
    }

    .shop-cart .shop__cart__table tbody tr {
        border-bottom: 1px solid #eee;
        transition: background 0.2s ease;
    }

    .shop-cart .shop__cart__table tbody tr:hover {
        background: #f9f9f9;
    }

    .shop-cart .shop__cart__table td {
        padding: 15px;
        text-align: center;
        color: #333;
    }

    /* PRODUCT ITEM */
    .shop-cart .cart__product__item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .shop-cart .cart__product__item img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .shop-cart .cart__product__item__title h6 {
        color: #222;
        font-weight: 600;
        margin: 0;
    }

    /* PRICE & TOTAL */
    .shop-cart .cart__price, 
    .shop-cart .cart__total {
        color: #388e3c;
        font-weight: 600;
    }

    /* QUANTITY */
    .shop-cart .pro-qty input {
        width: 60px;
        height: 36px;
        border: 1px solid #f44336;
        border-radius: 4px;
        text-align: center;
        background: #fff;
        color: #333;
        font-weight: 500;
    }

    .shop-cart .pro-qty input:focus {
        outline: none;
        border-color: #388e3c;
        box-shadow: 0 0 6px rgba(56, 142, 60, 0.2);
    }

    /* REMOVE BUTTON */
    .shop-cart .cart__close a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #f44336;
        color: white;
        font-size: 16px;
        border-radius: 50%;
        text-decoration: none;
        transition: 0.2s;
    }

    .shop-cart .cart__close a:hover {
        background: #c62828;
    }

    /* BUTTONS */
    .shop-cart .cart__btn a, 
    .shop-cart .update__btn button {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        transition: 0.3s;
    }

    .shop-cart .cart__btn a {
        background: #388e3c;
        color: white;
    }

    .shop-cart .cart__btn a:hover {
        background: #2e7d32;
    }

    .shop-cart .update__btn button {
        background: #f44336;
        color: white;
        width: 100%;
    }

    .shop-cart .update__btn button:hover {
        background: #c62828;
    }

    /* CART TOTAL */
    .shop-cart .cart__total__procced {
        background: #fafafa;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 25px;
    }

    .shop-cart .cart__total__procced h6 {
        color: #222;
        font-size: 20px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 20px;
    }

    .shop-cart .cart__total__procced ul {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .shop-cart .cart__total__procced ul li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 16px;
        border-bottom: 1px solid #eee;
    }

    .shop-cart .cart__total__procced ul li span {
        color: #388e3c;
        font-weight: bold;
    }

    .shop-cart .primary-btn {
        display: block;
        width: 100%;
        padding: 14px;
        background: #f44336;
        color: white !important;
        border-radius: 6px;
        font-weight: 700;
        text-transform: uppercase;
        text-align: center;
        font-size: 16px;
        text-decoration: none;
        transition: 0.3s;
    }

    .shop-cart .primary-btn:hover {
        background: #c62828;
    }

    /* MOBILE RESPONSIVE */
    @media (max-width: 768px) {
        .shop-cart .cart__product__item {
            flex-direction: column;
            gap: 8px;
        }
        .shop-cart .cart__product__item img {
            width: 60px;
            height: 60px;
        }
        .shop-cart .cart__btn a, 
        .shop-cart .update__btn button {
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>

<section class="shop-cart">
    <div class="container">
        <form action="{{ route('update.cart') }}" method="POST">
            @csrf
            <div class="shop__cart__table">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @php
                        $total = 0;
                        $cart = session('cart', []);
                    @endphp
                    <tbody>
                        @foreach($cart as $slug => $item)
                            @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                            @endphp
                            <tr>
                                <td class="cart__product__item">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                    <div class="cart__product__item__title">
                                        <h6>{{ $item['name'] }}</h6>
                                    </div>
                                </td>
                                <td class="cart__price">BDT {{ number_format($item['price'], 2) }}</td>
                                <td class="cart__quantity">
                                    <div class="pro-qty">
                                        <input type="number" min="1" name="quantities[{{ $slug }}]" value="{{ $item['quantity'] }}">
                                    </div>
                                </td>
                                <td class="cart__total">BDT {{ number_format($itemTotal, 2) }}</td>
                                <td class="cart__close">
                                    <a href="{{ route('remove.from.cart', $slug) }}">×</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="cart__btn">
                        <a href="{{ url('/') }}">Continue Shopping</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cart__btn update__btn">
                        <button type="submit">Update Cart</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="row mt-4">
            <div class="col-lg-6 offset-lg-3">
                <div class="cart__total__procced">
                    <h6>Cart Total</h6>
                    <ul>
                        <li>Subtotal <span>BDT {{ number_format($total, 2) }}</span></li>
                        <li>Shipping <span>BDT 0.00</span></li>
                        <li><strong>Total</strong> <span style="color:#f44336;">BDT {{ number_format($total, 2) }}</span></li>
                    </ul>
                    <a href="{{ route('checkout') }}" class="primary-btn">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
