@extends('frontend.master')
@section('content')
    <div class="breadcrumb-area">
        <div class="container">
            <h1>{{ $subcategory->name }}</h1>
            <a href="{{ route('home') }}">Home</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="/">{{ $subcategory->name }}</a>
        </div>
    </div>

    <section class="product">
        <div class="card">
            <div class="container-fluid">

                {{-- Category Title --}}
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="section-title">
                            <h4>{{ $subcategory->name }}</h4>
                        </div>
                    </div>
                </div>

                {{-- Product Rows --}}

                <div class="row property__gallery mt-0 mb-3">

                    @foreach ($products as $data)
                        <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-2 d-flex justify-content-center">
                            <div class="text-center bg-light p-1">

                                {{-- Product Image --}}
                                <a href="{{ route('product.details', $data->slug) }}" style="text-decoration:none;">
                                    <img src="{{ asset($data->image) }}" alt="{{ $data->name }}"
                                        style="width: 100%; object-fit: contain;">
                                </a>

                                {{-- Name --}}
                                <a href="{{ route('product.details', $data->slug) }}" style="text-decoration:none;">
                                    <div class="mt-2" style="font-size: 12px">{{ $data->name }}</div>
                                </a>
                                {{-- Price --}}
                                <a href="{{ route('product.details', $data->slug) }}" style="text-decoration:none;">
                                    <p class="text-primary fw-bold text-success">৳
                                        {{ number_format($data->price, 2) }}</p>
                                </a>

                                {{-- Buttons --}}
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('add.to.cart', $data->slug) }}"
                                        style="color: white; background-color: #2387c2; padding: 5px 4px; font-size: 12px; border: 1px solid #0371b1; border-radius: 4px; text-decoration: none;">
                                        Add to cart
                                    </a>

                                    <a href="{{ route('buynow.page', $data->slug) }}"
                                        style="color: white; background-color: #27ae60; padding: 5px 4px; font-size: 12px; border: 1px solid #1e8449; border-radius: 4px; text-decoration: none;">
                                        Buy Now
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>


                <hr>


            </div>
        </div>
    </section>
@endsection
