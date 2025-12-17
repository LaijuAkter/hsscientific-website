@extends('frontend.master')
@section('content')



<div class="page-contain shopping-cart">
    <div id="main-content" class="main-content">
        <div class="container">
            <div class="shopping-cart-container xs-margin-top-60px">

                <div class="row g-4 mb-5 mt-2">

                    <!-- Login Box -->
                    <div class="col-lg-4 col-md-12">
                        <div class="card p-4 shadow-sm h-100">
                            <div class="card-body">
                                <h4 class="text-primary">Log In</h4>

                                <form action="{{route('do.sign.in')}}" method="post">
                                    @csrf

                                    <div class="mb-3 mt-3">
                                        <label for="email" class="form-label">Your Email Address:<span class="text-danger">*</span></label>
                                        <input type="email" id="email" name="email" placeholder="Email Address" class="form-control" required>
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <button type="submit" class="btn btn-primary">Login</button>
                                        <a href="" class="text-decoration-none">Forgot your password?</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Customer Box -->
                    <div class="col-lg-4 col-md-12">
                        <div class="card p-4 shadow-sm h-100">
                            <div class="card-body">
                                <h4 class="text-success">New Customer?</h4>
                                <p style="color: #2d3436; margin: 20px 0;">Create an account with us and you'll be able to:</p>
                                <ul class="list-unstyled">
                                    <li>Check out faster</li>
                                    <li>Save multiple shipping addresses</li>
                                    <li>Access your order history</li>
                                    <li>Track new orders</li>
                                    <li>Save items to your Wishlist</li>
                                </ul>
                                <a href="{{route('sign.up')}}" class="btn btn-success mt-3">Create an account</a>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary Box -->
                    <div class="col-lg-4 col-md-12">
                        <div class="card p-4 shadow-sm h-100">
                            <div class="card-body">
                                <h4 class="text-info">Your Order</h4>
                                <div class="mb-3 mt-4 border-bottom">
                                    <strong>Subtotal:</strong>
                                    <span class="float-end">৳</span>
                                </div>
                                <div class="mb-3 border-bottom">
                                    <strong>Delivery Charge:</strong>
                                    <span class="text-danger">Will Be Added</span>
                                </div>
                                <div class="mb-3 border-bottom">
                                    <strong>Total:</strong>
                                    <span class="float-end">৳</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- /.row -->
            </div>
        </div>
    </div>
</div>
@endsection