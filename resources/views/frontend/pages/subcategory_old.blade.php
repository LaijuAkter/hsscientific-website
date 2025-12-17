@extends('frontend.master')
@section('content')

<style>
    /* Red Elements */
    .breadcrumb-option {
        background: linear-gradient(135deg, #d32f2f, #b71c1c);
        padding: 20px 0;
    }

    .breadcrumb__links a {
        color: #ffcdd2;
        text-decoration: none;
        transition: color 0.3s;
    }

    .breadcrumb__links a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .breadcrumb__links span {
        color: #ffffff;
        font-weight: 600;
    }

    .breadcrumb__links i {
        color: #ffcdd2;
    }

    /* Black Elements */
    .shop {
        background-color: #d7c5c5ff;
        padding: 50px 0;
    }

    .container-fluid {
        background-color: #d7c5c5ff;
    }

    .property__gallery {
        background-color: #d7c5c5ff;
    }

    /* Green Elements */
    .text-center {
        background: linear-gradient(135deg, #2e7d32, #1b5e20);
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #388e3c;
    }

    .text-center:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    .text-center h6 {
        color: #ffffff;
        font-weight: 600;
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 10px 0;
    }

    .text-center p {
        color: #c8e6c9;
        font-weight: bold;
        font-size: 18px;
        margin: 10px 0;
    }

    /* Button Styles */
    .text-center .d-flex a:first-child {
        color: white;
        background-color: #d32f2f;
        padding: 8px 16px;
        font-size: 14px;
        border: 1px solid #b71c1c;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.3s ease;
        flex: 1;
        text-align: center;
    }

    .text-center .d-flex a:first-child:hover {
        background-color: #b71c1c;
        transform: scale(1.05);
    }

    .text-center .d-flex a:last-child {
        color: white;
        background-color: #388e3c;
        padding: 8px 16px;
        font-size: 14px;
        border: 1px solid #2e7d32;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.3s ease;
        flex: 1;
        text-align: center;
    }

    .text-center .d-flex a:last-child:hover {
        background-color: #2e7d32;
        transform: scale(1.05);
    }

    .text-center .d-flex {
        gap: 8px;
        margin-top: 10px;
    }

    /* Image Styling */
    .text-center img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background-color: #ffffff;
        border-radius: 4px;
        padding: 5px;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .col-lg-3 {
            width: 25%;
        }
    }

    @media (max-width: 992px) {
        .col-lg-3 {
            width: 33.33%;
        }
        
        .col-lg-2 {
            width: 100%;
            margin-bottom: 20px;
        }
        
        .col-lg-10 {
            width: 100%;
        }
        
        .text-center {
            width: 200px !important;
        }
    }

    @media (max-width: 768px) {
        .col-lg-3 {
            width: 50%;
        }
        
        .text-center {
            width: 180px !important;
            padding: 12px;
        }
        
        .text-center h6 {
            font-size: 14px;
            min-height: 42px;
        }
        
        .text-center .d-flex a {
            padding: 6px 12px;
            font-size: 12px;
        }
    }

    @media (max-width: 576px) {
        .col-lg-3 {
            width: 100%;
        }
        
        .text-center {
            width: 220px !important;
            margin: 0 auto;
        }
        
        .property__gallery {
            justify-content: center;
        }
        
        .shop {
            padding: 30px 0;
        }
        
        .breadcrumb-option {
            padding: 15px 0;
        }
    }

    @media (max-width: 400px) {
        .text-center {
            width: 100% !important;
            max-width: 280px;
        }
        
        .text-center .d-flex {
            flex-direction: column;
        }
        
        .text-center .d-flex a {
            width: 100%;
            margin-bottom: 5px;
        }
    }

    /* Grid Layout Fix */
    .property__gallery {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }

    .col-lg-3 {
        padding: 10px;
        display: flex;
        justify-content: center;
    }

    /* Sidebar Styling */
    .col-lg-2.col-md-3 {
        background-color: #2d2d2d;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
</style>

<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="{{route('home')}}"><i class="fa fa-home"></i> Home</a>
                    <span>{{ $subcategory->name }}</span>
                </div>
            </div>
        </div>
    </div>
</div> 
<!-- Breadcrumb End -->

<!-- Shop Section Begin -->
<section class="shop spad">
    <div class="container-fluid">
        <div class="row">
           

            <!-- Product grid -->
            <div class="col-lg-10 col-md-9">
                <div class="row property__gallery">
                    @foreach($products as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="text-center p-2" style="width: 220px;">
                                <a href="{{ route('product.details', $product->slug) }}">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                </a>
                                <h6 class="mt-1">{{ $product->name }}</h6>
                                <p class="fw-bold">৳ {{ number_format($product->price, 2) }}</p>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('add.to.cart', $product->slug) }}">
                                        Add to cart
                                    </a>
                                    <a href="{{ route('buynow.page', $product->slug) }}">
                                        Buy Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shop Section End -->

@endsection