@extends('frontend.master') 
@section('content')



<div class="breadcrumb-area">
    <div class="container">
        <h1>All Categories</h1>
        <a href="{{ route('home') }}">Home</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="#">All Categories</a>
    </div>
</div>

<div class="smart-category-section container-fluid py-5">
    <div class="container">
        <div class="row">
            @foreach ($category as $data)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4 d-flex justify-content-center">
                    <div class="card">
                        <a href="{{ route('shop', $data->slug) }}">
                            <img src="{{ $data->image }}" alt="{{ $data->name }}" class="img-fluid">
                        </a>
                        <div class="card-body">
                            <a href="{{ route('shop', $data->slug) }}" title="{{ $data->name }}">
                                {{ $data->name }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection