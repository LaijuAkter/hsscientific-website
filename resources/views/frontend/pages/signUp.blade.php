@extends('frontend.master')
@section('content')

<div class="page-contain">
    <div id="main-content" class="main-content">
        <div class="page-contain shopping-cart">
            <div id="main-content" class="main-content">
                <div class="container">
                    <div class="shopping-cart-container xs-margin-top-60px" style="margin-top: 50px; margin-bottom:50px;">
                        <div class="row g-4">

                            <!-- Registration Box -->
                            <div class="col-lg-7 col-md-12">
                                <div class="card p-4 shadow-sm h-100">
                                    <div class="card-body">
                                        <h4 class="page-title">REGISTRATION</h4>

                                        <form action="{{route('do.sign.up')}}" method="post">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                                <input type="text" id="name" name="name" class="form-control" placeholder="Your Name" required>
                                                <span class="text-danger">{{ $errors->first('name') }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                                <input type="text" id="country" name="country" class="form-control" value="Bangladesh" readonly>
                                                <span class="text-danger">{{ $errors->first('country') }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                                <input type="text" id="address" name="address" class="form-control" placeholder="Your Address" required>
                                                <span class="text-danger">{{ $errors->first('address') }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                                <input type="text" id="city" name="city" class="form-control" placeholder="City" required>
                                                <span class="text-danger">{{ $errors->first('city') }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                                <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone" required>
                                                <span class="text-danger">{{ $errors->first('phone') }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                                <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" required>
                                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                            </div>

                                            <div class="mb-4">
                                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                            </div>

                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary">Register Now</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Summary Box -->
                            <div class="col-lg-5 col-md-12">
                                <div class="card p-4 shadow-sm h-100">
                                    <div class="card-body">
                                        <h4 class="card-title">Your Order</h4>
                                        <hr>

                                        <div class="mb-3">
                                            <strong>Product:</strong>
                                            <span class="float-end sub"></span>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Subtotal:</strong>
                                            <span class="float-end">৳ </span>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Delivery Charge:</strong>
                                            <span class="float-end text-danger">Will Be Added</span>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Total:</strong>
                                            <span class="float-end">৳ </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- /.row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection