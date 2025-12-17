@extends('frontend.master')

@section('content')
<div class="container-fluid py-5" style="min-height: 100vh; background-color: #ffffff; color: #000000;">
    <div class="row">
        <!-- Left Sidebar -->
        <div class="col-md-3 mb-4">
    <div class="shadow-sm rounded-4 p-4 h-100" style="background-color: #f8f9fa; border-left: 4px solid #0d6efd;">
        <h5 class="fw-bold text-primary mb-4">Account Menu</h5>
        <ul class="list-unstyled">
            <li class="mb-2">
                <a href="{{ route('customer.dashboard') }}" class="d-block py-2 px-3 rounded text-dark text-decoration-none"
                   style="transition: background-color 0.3s;">
                    Dashboard
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('customer.orders') }}" class="d-block py-2 px-3 rounded text-dark text-decoration-none"
                   style="transition: background-color 0.3s;">
                    Purchase History
                </a>
            </li>
            {{-- <li class="mb-2">
                <a href="{{ route('customer.orders') }}" class="d-block py-2 px-3 rounded text-dark text-decoration-none"
                   style="transition: background-color 0.3s;">
                    Edit Profile
                </a>
            </li> --}}
            <li class="mb-2">
                <a href="{{ route('sign.out') }}" class="d-block py-2 px-3 rounded text-danger text-decoration-none"
                   style="transition: background-color 0.3s;">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #000000;">Welcome, {{ auth('customerGuard')->user()->name }}!</h2>
                <p class="text-muted">Manage your account and view recent activity here.</p>
            </div>

            <!-- User Details -->
            <div>
                <h4 class="mb-3 fw-bold">Your Details</h4>
                <div class="card shadow-sm rounded-4 p-4 bg-white">
                    <div class="row mb-2">
                        <div class="col-md-3 fw-semibold text-muted">Name:</div>
                        <div class="col-md-9">{{ auth('customerGuard')->user()->name }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3 fw-semibold text-muted">Phone:</div>
                        <div class="col-md-9">{{ auth('customerGuard')->user()->phone ?? 'Not Provided' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3 fw-semibold text-muted">Email:</div>
                        <div class="col-md-9">{{ auth('customerGuard')->user()->email }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3 fw-semibold text-muted">Address:</div>
                        <div class="col-md-9">{{ auth('customerGuard')->user()->address ?? 'Not Provided' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3 fw-semibold text-muted">City:</div>
                        <div class="col-md-9">{{ auth('customerGuard')->user()->city ?? 'Not Provided' }}</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Cards -->
            {{-- <div class="row g-4 mt-5">
                <!-- Orders Card -->
                <div class="col-md-6">
                    <a href="{{ route('customer.orders') }}" class="text-decoration-none">
                        <div class="card border-0 shadow rounded-4 text-center bg-white" style="cursor: pointer;">
                            <div class="card-body">
                                <h5 class="card-title text-dark">Your Orders</h5>
                                <p class="display-6 fw-semibold" style="color: #000000;"></p>
                            </div>
                        </div>
                    </a>
                </div>

                Optional: Add more cards
                <div class="col-md-6">
                    <div class="card border-0 shadow rounded-4 text-center bg-white">
                        <div class="card-body">
                            <h5 class="card-title text-dark">Your Wishlist</h5>
                            <p class="display-6 fw-semibold text-dark"></p>
                        </div>
                    </div>
                </div>
               
            </div> --}}
        </div>
    </div>
</div>
@endsection
