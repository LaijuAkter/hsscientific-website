@extends('frontend.master') 
@section('content')

<style>
    .breadcrumb-area {
        background: linear-gradient(135deg, #d32f2f, #b71c1c); /* Red gradient */
        padding: 35px 0;
        color: #ffffff;
        text-align: center;
    }

    .breadcrumb-area h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 15px;
        text-shadow: 1px 1px 3px #d7c5c5ff;
        color: #ffffff;
    }

    .breadcrumb-area a {
        color: #ffcdd2;
        font-size: 18px;
        font-weight: 500;
        text-decoration: none;
        transition: 0.3s;
    }

    .breadcrumb-area a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .breadcrumb-area .separator {
        color: #ffffff;
        margin: 0 10px;
    }

    .product {
        background-color: #d7c5c5ff; /* Black background */
        padding: 50px 0;
    }

    .text-center {
        background: linear-gradient(135deg, #2e7d32, #1b5e20); /* Green gradient */
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 4px 8px #d7c5c5ff;
        transition: transform 0.3s ease;
    }

    .text-center:hover {
        transform: translateY(-5px);
    }

    .text-center h6 {
        color: #ffffff;
        font-weight: 600;
    }

    .text-center p {
        color: #c8e6c9;
        font-weight: bold;
    }

    .property__gallery {
        background-color: #d7c5c5ff; /* Black background */
    }

    /* Button styles with red and green colors */
    .text-center .d-flex a:first-child {
        color: white;
        background-color: #d32f2f; /* Red */
        padding: 5px 12px;
        font-size: 14px;
        border: 1px solid #b71c1c;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .text-center .d-flex a:first-child:hover {
        background-color: #b71c1c;
    }

    .text-center .d-flex a:last-child {
        color: white;
        background-color: #2e7d32; /* Green */
        padding: 5px 12px;
        font-size: 14px;
        border: 1px solid #1b5e20;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .text-center .d-flex a:last-child:hover {
        background-color: #1b5e20;
    }

    .container-fluid {
        background-color: #d7c5c5ff; /* Black background */
    }
</style>

<div class="breadcrumb-area">
    <div class="container">
        <h1>Shop</h1>
        <a href="{{ route('home') }}">Home</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="#">Shop</a>
    </div>
</div>

<section class="product spad">
    <div class="container-fluid">
        <div class="row property__gallery">
            @foreach ($products as $data)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
                    <div class="text-center p-2" style="width: 220px;">
                        <a href="{{ route('product.details', $data->slug) }}">
                            <img src="{{ asset($data->image) }}" alt="{{ $data->name }}"
                                style="width: 100%; height: 180px; object-fit: contain;">
                        </a>
                        <h6 class="mt-1" style="min-height: 48px;">{{ $data->name }}</h6>
                        <p class="fw-bold">৳ {{ number_format($data->price, 2) }}</p>
                        <div class="d-flex justify-content-center gap-2 b">
                            <a href="{{ route('add.to.cart', $data->slug) }}">
                                Add to cart
                            </a>
                            <a href="{{ route('buynow.page', $data->slug) }}">
                                Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection