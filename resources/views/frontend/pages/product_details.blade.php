@extends('frontend.master')
@section('content')
    <style>
        .product__details__slider__content {
            max-width: 600px;
            margin: 0 auto;
        }

        .product__details__pic__slider {
            position: relative;
            overflow: hidden;
        }

        .product__big__img {
            width: 400px;
            height: 400px;
            object-fit: cover;
            display: block;
            margin: 0 auto;
            border: 2px solid #2387c2;
            border-radius: 8px;
        }

        /* Custom Color Scheme */
        .product__details__text h3 {
            color: #000000;
            font-weight: 700;
            border-bottom: 2px solid #2387c2;
            padding-bottom: 10px;
        }

        .rating i {
            color: #2387c2;
        }

        .rating span {
            color: #000000;
        }

        .product__details__price {
            color: #28a745;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .product__details__price span {
            color: #000000;
            text-decoration: line-through;
            font-size: 1rem;
        }

        .cart-btn {
            background-color: #2387c2;
            color: white;
            border: 2px solid #2387c2;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }

        .buy-now-btn {
            background-color: #28a745;
            color: white;
            border: 2px solid #218838;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.6s ease;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }

        .cart-btn:hover {
            background-color: #2387c2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
            color: white;
        }

        .buy-now-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
            color: white;
        }

        .product__details__button .ul-li {
            background-color: #000000;
            color: white;
            border: 2px solid #000000;
        }

        .product__details__button .ul-li:hover {
            background-color: #333333;
            transform: translateY(-2px);
        }

        .text-success {
            color: #28a745 !important;
            font-weight: 600;
        }

        .text-danger {
            color: #2387c2 !important;
            font-weight: 600;
        }

        .product__details__tab {
            border-top: 2px solid #2387c2;
            margin-top: 20px;
            padding-top: 20px;
        }

        .product__details__tab h6 {
            color: #000000;
            font-weight: 700;
            border-bottom: 1px solid #28a745;
            padding-bottom: 8px;
            display: inline-block;
        }

        /* WhatsApp Button Styling */
        .whatsapp-btn {
            background-color: #25D366;
            color: white;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-weight: 500;
            font-size: 14px;
            line-height: 1.4;
            transition: all 0.3s ease;
            max-width: 320px;
            text-decoration: none;
            border: 2px solid #128C7E;
        }

        .whatsapp-btn:hover {
            background-color: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
            color: white;
        }

        .whatsapp-icon {
            font-size: 30px;
            margin-top: 2px;
        }

        /* Button Container */
        .button-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 15px 0;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .product__big__img {
                width: 300px;
                height: 300px;
                margin: 0 auto;
            }

            .product__details__text {
                text-align: center;
                margin-top: 20px;
            }

            .product__details__text h3 {
                font-size: 1.5rem;
            }

            .product__details__price {
                font-size: 1.3rem;
            }

            .cart-btn,
            .buy-now-btn {
                padding: 10px 25px;
                font-size: 14px;
                margin: 5px;
                flex: 1;
                min-width: 140px;
            }

            .button-container {
                justify-content: center;
            }

            .whatsapp-btn {
                margin: 0 auto;
                max-width: 280px;
            }

            .product__details__tab {
                margin-top: 15px;
                padding-top: 15px;
            }
        }

        @media (max-width: 576px) {
            .product__big__img {
                width: 250px;
                height: 250px;
            }

            .product__details__text h3 {
                font-size: 1.3rem;
            }

            .product__details__price {
                font-size: 1.2rem;
            }

            .rating {
                font-size: 0.9rem;
            }

            .cart-btn,
            .buy-now-btn {
                padding: 10px 20px;
                font-size: 13px;
                min-width: 120px;
            }

            .whatsapp-btn {
                max-width: 100%;
                padding: 10px;
                font-size: 13px;
            }

            .whatsapp-icon {
                font-size: 25px;
            }

            .product__details__tab h6 {
                font-size: 1.1rem;
            }

            .product__details__tab p {
                font-size: 0.9rem;
                text-align: justify;
            }
        }

        @media (max-width: 400px) {
            .product__big__img {
                width: 220px;
                height: 220px;
            }

            .product__details__text h3 {
                font-size: 1.2rem;
            }

            .button-container {
                flex-direction: column;
                align-items: center;
            }

            .cart-btn,
            .buy-now-btn {
                width: 200px;
                margin: 3px 0;
            }
        }

        /* Hover Effects */
        .product__details__pic__slider .item:hover img {
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }

        .product-details {
            padding-top: 10px;
            padding-bottom: 20px;
        }
    </style>

    <!-- Product Details Section Begin -->
    <section class="product-details mt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="product__details__pic">
                        <div class="product__details__pic__left product__thumb nice-scroll">
                            <a class="pt active" href="#product-1"></a>
                            <a class="pt" href="#product-2"></a>
                            <a class="pt" href="#product-3"></a>
                        </div>
                        <!-- Product Details Slider -->
                        <div class="product__details__slider__content">
                            <div class="product__details__pic__slider owl-carousel">

                                @if ($product->image)
                                    <div class="item">
                                        <img data-hash="product-1" class="product__big__img"
                                            src="{{ asset($product->image) }}" alt="Image 1">
                                    </div>
                                @endif

                                @if ($product->img2)
                                    <div class="item">
                                        <img data-hash="product-2" class="product__big__img"
                                            src="{{ asset($product->img2) }}" alt="Image 2">
                                    </div>
                                @endif

                                @if ($product->img3)
                                    <div class="item">
                                        <img data-hash="product-3" class="product__big__img"
                                            src="{{ asset($product->img3) }}" alt="Image 3">
                                    </div>
                                @endif

                                @if ($product->img4)
                                    <div class="item">
                                        <img data-hash="product-4" class="product__big__img"
                                            src="{{ asset($product->img4) }}" alt="Image 4">
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="product__details__text">
                        <h2>{{ $product->name }} </h2>
                        {{-- <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <span>( 138 reviews )</span>
                        </div> --}}
                        <div class="product__details__price">BDT. {{ $product->offer_price }} <span>BDT.
                                {{ $product->price }}</span></div>


                        <!-- Product Extra Information -->
                        <div style="font-size: 14px; line-height: 1.8; font-weight:500;">

                            @if ($product->model)
                                <div><strong style="color:#2387c2;">Model:</strong> {{ $product->model }}</div>
                            @endif

                            @if ($product->brand)
                                <div><strong style="color:#2387c2;">Brand:</strong> {{ $product->brand }}</div>
                            @endif

                            @if ($product->warranty)
                                <div><strong style="color:#2387c2;">Warranty:</strong> {{ $product->warranty }}</div>
                            @endif

                        </div>


                        <div class="product__details__button">
                            <div class="button-container">
                                <a href="{{ route('add.to.cart', $product->slug) }}" class="cart-btn">
                                    <span class="icon_bag_alt"></span> Add to cart
                                </a>
                                <a href="{{ route('buynow.page', $product->slug) }}" class="buy-now-btn">
                                    <span class="fa fa-bolt"></span> Buy Now
                                </a>
                            </div>
                        </div>

                        <div class="mt-3">
                            <span style="color: #000000; font-weight: 600;">Category:</span>
                            <span class="text-success">{{ $subcategory ? $subcategory->name : $category->name }}</span>
                        </div>
                        <div class="mt-3">
                            <span style="color: #000000; font-weight: 600;">Availability:</span>
                            @if ($product->stock == 1)
                                <span class="text-success">In Stock</span>
                            @else
                                <span class="text-danger">Out of Stock</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="product__details__text">
                        <h4 class="mt-5">Description</h4>
                        <p>{!! $product->description !!}</p>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <!-- Product Details Section End -->
    <!-- Similar Products Section Start -->
    <section class="related-products">
        <div class="container-fluid">
            <h4 class="text-center" style="font-weight:500; border-bottom:2px solid #28a745; display:inline-block;">Similar
                Products</h4>

            <div class="row mt-4">
                @forelse($related_products as $item)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card shadow-sm border-0" style="border-radius:10px;">
                            <a href="{{ route('product.details', $item->slug) }}">
                                <img src="{{ asset($item->image) }}" class="card-img-top"
                                    style="height:200px; object-fit:cover; border-radius:10px 10px 0 0;">
                            </a>

                            <div class="card-body text-center">
                                <span style="font-size:12px;">{{ $item->name }}</span>

                                <p class="m-0" style="color:#28a745; font-weight:700;">
                                    BDT. {{ $item->offer_price }}
                                    <span style="color:#777; text-decoration:line-through; font-size:13px;">
                                        BDT. {{ $item->price }}
                                    </span>
                                </p>

                                <a href="{{ route('product.details', $item->slug) }}" class="btn btn-sm"
                                    style="background:#2387c2; color:white; border-radius:20px; margin-top:8px;">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center w-100 text-muted">No similar products found.</p>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Similar Products Section End -->
@endsection
