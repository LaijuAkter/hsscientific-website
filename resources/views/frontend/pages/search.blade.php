@extends('frontend.master')
@section('content')
<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="{{ route('home') }}"><i class="fa fa-home"></i> Home</a>
                    <span>Search Results</span>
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
            <div class="col-lg-12">
                <div class="shop__header mb-4">
                    @if($products->isEmpty())
                        <div class="alert alert-warning text-center">
                            <h4 class="text-dark">No results found for "{{ $keyword }}"</h4>
                            <p class="text-dark mb-0">Please try another keyword.</p>
                        </div>
                    @else
                        <div class="search-results-info bg-light p-3 rounded">
                            <h5 class="text-success mb-0">Search Results for "{{ $keyword }}"</h5>
                            <small class="text-muted">{{ $products->count() }} product(s) found</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <div class="row property__gallery justify-content-center">
                    @foreach($products as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                            <div class="product-card text-center p-3" 
                                 style="border: 2px solid #dc3545; border-radius: 8px; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15); background: #fff; height: 100%; transition: all 0.3s ease;">
                                <a href="{{ route('product.details', $product->slug) }}" class="d-block mb-2">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                                         style="width: 100%; height: 160px; object-fit: contain; padding: 10px;">
                                </a>
                                <h6 class="mt-2 text-dark" style="min-height: 48px; font-weight: 600; line-height: 1.3;">
                                    {{ \Illuminate\Support\Str::limit($product->name, 50) }}
                                </h6>
                                <p class="text-success fw-bold mb-2" style="font-size: 1.1rem; color: #28a745 !important;">
                                    ৳ {{ number_format($product->price, 2) }}
                                </p>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="{{ route('add.to.cart', $product->slug) }}"
                                       class="btn-cart"
                                       style="color: white; background-color: #dc3545; padding: 6px 14px; font-size: 13px; border: 1px solid #c82333; border-radius: 4px; text-decoration: none; transition: all 0.3s ease;">
                                        Add to cart
                                    </a>
                                    <a href="{{ route('buynow.page', $product->slug) }}"
                                       class="btn-buy"
                                       style="color: white; background-color: #28a745; padding: 6px 14px; font-size: 13px; border: 1px solid #218838; border-radius: 4px; text-decoration: none; transition: all 0.3s ease;">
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

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.25) !important;
        border-color: #c82333 !important;
    }
    
    .btn-cart:hover {
        background-color: #c82333 !important;
        border-color: #bd2130 !important;
        transform: scale(1.05);
    }
    
    .btn-buy:hover {
        background-color: #218838 !important;
        border-color: #1e7e34 !important;
        transform: scale(1.05);
    }
    
    /* Mobile responsiveness */
    @media (max-width: 576px) {
        .col-6 {
            padding-left: 5px;
            padding-right: 5px;
        }
        
        .product-card {
            padding: 15px 8px !important;
            border-width: 1px !important;
        }
        
        .product-card h6 {
            font-size: 0.85rem !important;
            min-height: 40px !important;
        }
        
        .product-card img {
            height: 120px !important;
        }
        
        .btn-cart, .btn-buy {
            padding: 5px 10px !important;
            font-size: 12px !important;
            margin: 2px;
        }
        
        .search-results-info {
            padding: 15px !important;
            margin: 0 10px;
        }
    }
    
    @media (max-width: 400px) {
        .col-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
</style>
<!-- Shop Section End -->
@endsection